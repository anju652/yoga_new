<?php

namespace App\Filament\Resources\CourseEnrollResource\Pages;

use App\Filament\Resources\CourseEnrollResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\CourseEnroll;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Concerns\WireNotifications;
use Illuminate\Support\Facades\Log;
class CreateCourseEnroll extends CreateRecord
{
 
    protected static string $resource = CourseEnrollResource::class;
  
  protected function handleRecordCreation(array $data): CourseEnroll
{
    $courseIds = $data['course_ids'] ?? [];
    $customerId = $data['customer_id'];
    $paidDate = $data['paymentDetail']['paymentdate'] ?? null;

    foreach ($courseIds as $courseId) {
        $paymentDetailId = null;

        // Create payment if paid
        if ($data['free_or_paid'] === 'paid') {
            $payment = \App\Models\PaymentDetail::create([
                'paymentdate'   => $paidDate,
                'payment_type'  => $data['payment_type'],
                'transactionno' => $data['transactionno'],
                'amount'        => $data['amount'],
                'customer_id'   => $customerId,
                'course_id'     => $courseId, 
            ]);

            $paymentDetailId = $payment->id;
        }

        // Create course enrollment
        \App\Models\CourseEnroll::create([
            'customer_id'   => $customerId,
            'course_id'     => $courseId,
            'start_date'    => $data['start_date'],
            'end_date'      => $data['end_date'],
            'paid_date'     => $data['free_or_paid'] === 'paid' ? $paidDate : null,
            'free_or_paid'  => $data['free_or_paid'],
            'payment_id'    => $paymentDetailId, // 👈 correct match
        ]);
    }

    return \App\Models\CourseEnroll::where('customer_id', $customerId)->latest()->first();
}



  /*  protected function handleRecordCreation(array $data): CourseEnroll
{
    $formState = $this->form->getState();
    $customerId = $data['customer_id'];
    $courseIds = $formState['course_ids'] ?? [];

    foreach ($courseIds as $courseId) {
        CourseEnroll::firstOrCreate([
            'customer_id' => $customerId,
            'course_id' => $courseId,
        ],
         [
                'start_date'   => $data['start_date'],
                'end_date'     => $data['end_date'],
                'free_or_paid' => $data['free_or_paid'],
                'paid_date'    => $data['free_or_paid'] === 'paid' ? $data['paid_date'] : null,
            ]
    );
}

    return CourseEnroll::where('customer_id', $customerId)->latest()->first();
}*/

   /* $formState = $this->form->getState();
    Log::info('Form submission data:', ['data' => $data, 'formState' => $formState]); // 👈 Access full form state directly
    $courseIds = $formState['course_ids'] ?? [];

    foreach ($courseIds as $courseId) {
    Log::info('Trying to save CourseEnroll');

    $enroll = new CourseEnroll();
    $enroll->customer_id = $data['customer_id'];
    $enroll->course_id = $courseId;
    $saved = $enroll->save();

    Log::info('Save result', ['saved' => $saved]);
}
    return CourseEnroll::latest()->first(); 
    Log::info('Handle record creation', ['data' => $data, 'formState' => $this->form->getState()]);
// satisfy Filament
}*/


 
}
