<?php

namespace App\Filament\Resources\CourseEnrollResource\Pages;

use App\Filament\Resources\CourseEnrollResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\CourseEnroll;
use Illuminate\Database\Eloquent\Model;
use App\Models\PaymentDetail;
class EditCourseEnroll extends EditRecord
{
    protected static string $resource = CourseEnrollResource::class;
 protected function mutateFormDataBeforeFill(array $data): array
{
   $record = $this->record;
    $customerId = $this->record->customer_id ?? null;

    if ($customerId) {
        $data['course_ids'] = \App\Models\CourseEnroll::where('customer_id', $customerId)
            ->pluck('course_id')
            ->toArray();
    }
    if ($record->free_or_paid === 'paid') {
        // First, try to get from main table if exists
       $data['paymentDetail']['paymentdate'] = $record->paid_date; 
    }
    // Populate payment fields if paid
    if ($this->record->free_or_paid === 'paid' && $this->record->payment) {
        $data['payment_type']   = $this->record->payment->payment_type;
        $data['transactionno']  = $this->record->payment->transactionno;
        $data['amount']         = $this->record->payment->amount;
        
         
    }

    // Always populate paid_date if available
    
    return $data;
}

  protected function handleRecordUpdate(Model $record, array $data): Model
{
    $selectedCourseIds = $data['course_ids'] ?? [];

    // Step 1: Delete old enrollments for this customer that are NOT in selected list
    CourseEnroll::where('customer_id', $record->customer_id)
        ->whereNotIn('course_id', $selectedCourseIds)
        ->delete();

    // Step 2: Create shared payment record (if paid)
    $payment = null;
    if ($data['free_or_paid'] === 'paid') {
        $payment = \App\Models\PaymentDetail::create([
            'payment_type'   => $data['payment_type'] ?? null,
            'transactionno'  => $data['transactionno'] ?? null,
            'amount'         => $data['amount'] ?? 0,
            'paymentdate'    => data_get($data, 'paymentDetail.paymentdate') ?? now(),
            'customer_id'    => $record->customer_id,
        ]);
    }

    // Step 3: Create or update enrollments for selected courses
    foreach ($selectedCourseIds as $courseId) {
        CourseEnroll::updateOrCreate(
            [
                'customer_id' => $record->customer_id,
                'course_id'   => $courseId,
            ],
            [
                'start_date'   => $data['start_date'],
                'end_date'     => $data['end_date'],
                'free_or_paid' => $data['free_or_paid'],
                'paid_date'    => $data['free_or_paid'] === 'paid' ? data_get($data, 'paymentDetail.paymentdate') : null,
                'payment_id'   => $payment?->id,
            ]
        );
    }

    return $record;
}






    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
