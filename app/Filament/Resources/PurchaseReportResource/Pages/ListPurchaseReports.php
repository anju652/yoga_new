<?php

namespace App\Filament\Resources\PurchaseReportResource\Pages;
use App\Models\CourseEnroll;
use App\Models\Customer;
use App\Models\CourseCategory;
use Filament\Tables\Columns\RowIndexColumn;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms;
use App\Exports\PurchaseReportExport;
	use Filament\Actions\Action;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Concerns\InteractsWithTable;
use Filament\Forms\Concerns\InteractsWithForms;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Filament\Resources\PurchaseReportResource;
//use Filament\Resources\Pages\Actions\Action;

use Filament\Resources\Pages\ListRecords;

class ListPurchaseReports extends ListRecords implements Tables\Contracts\HasTable, Forms\Contracts\HasForms
{
    
    use InteractsWithForms;
    protected static string $resource = PurchaseReportResource::class;
    protected static string $view = 'filament.purchase-report-resource';

     public $fromDate;
public $toDate;
public $courseId;
public $customerId;
  public bool $filtersSubmitted = false;
protected function getFormSchema(): array
{
    return [
        Grid::make(4)->schema([
                DatePicker::make('fromDate')
                    ->label('From Date')
                    ->required(),
                DatePicker::make('toDate')
                    ->label('To Date')
                    ->required(),
                Select::make('courseId')
                    ->label('Course')
                    ->options( CourseCategory::whereNotNull('course_name')->pluck('course_name', 'id'))
                    ->searchable(),
                Select::make('customerId')
                    ->label('Customer')
                    ->options(Customer::whereNotNull('first_name')->pluck('first_name', 'id')
)
                    ->searchable(),
                    // ✅ Add this below all filters in the same Grid
            \Filament\Forms\Components\Actions::make([
                \Filament\Forms\Components\Actions\Action::make('submitFilters')
                    ->label('Show Report')
                    ->color('primary')
                    ->action(function () {
                        $this->filtersSubmitted = true;
                    }),
            ])->columnSpan(4),
        ]),
    ];
}
 public function mount(): void
    {
        $this->form->fill();
    }
 
    
 protected function validateFilters(): void
    {
        $today = now()->toDateString();

    if ($this->fromDate && $this->fromDate > $today) {
        $this->addError('fromDate', 'invalid From Date .');
    }
        if ($this->fromDate && $this->toDate && $this->fromDate > $this->toDate) {
            $this->addError('toDate', 'To Date must be after or equal to From Date.');
        }
    }
   protected function getFilteredQuery()
{
    if (! $this->filtersSubmitted) {
        return CourseEnroll::query()->whereRaw('1 = 0'); // Prevent loading data initially
    }

    return CourseEnroll::with(['customer', 'course', 'payment'])
        ->when($this->fromDate, fn ($q) =>
            $q->where(function ($inner) {
                $inner->whereHas('payment', fn ($subQ) =>
                    $subQ->whereNotNull('paymentdate')
                         ->whereDate('paymentdate', '>=', $this->fromDate)
                )
                ->orWhereDoesntHave('payment') 
                ->orWhereHas('payment', fn ($subQ) =>
                    $subQ->whereNull('paymentdate') // include if paymentdate is null
                );
            })
        )
        ->when($this->toDate, fn ($q) =>
            $q->where(function ($inner) {
                $inner->whereHas('payment', fn ($subQ) =>
                    $subQ->whereNotNull('paymentdate')
                         ->whereDate('paymentdate', '<=', $this->toDate)
                )
                ->orWhereDoesntHave('payment')
                ->orWhereHas('payment', fn ($subQ) =>
                    $subQ->whereNull('paymentdate')
                );
            })
        )
        ->when($this->courseId, fn ($q) => $q->where('course_id', $this->courseId))
        ->when($this->customerId, fn ($q) => $q->where('customer_id', $this->customerId));
}

     public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->getFilteredQuery())
            ->columns([
                 Tables\Columns\TextColumn::make('sl_no')
                    ->label('Sl.No')
                    ->getStateUsing(function ($record, $livewire) {
                        return $livewire->getTableRecords()->search(fn ($r) => $r->id === $record->id) + 1;
                    }),

                Tables\Columns\TextColumn::make('customer.first_name')->label('Customer'),
                Tables\Columns\TextColumn::make('course.course_name')->label('Course'),
                 Tables\Columns\TextColumn::make('free_or_paid')
    ->label('Paid or Free')
    ->formatStateUsing(function ($state, $record) {
        return $record->payment && $record->payment->amount > 0 ? 'Paid' : 'Free';
    })->color(function ($state, $record) {
        return $record->payment && $record->payment->amount > 0 ? 'danger' : 'success';
    }),

                
                Tables\Columns\TextColumn::make('payment.amount')->label('Amount'),
                Tables\Columns\TextColumn::make('payment.paymentdate')->label('Paid Date')
                 ->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->format('d-m-Y')),
                
                //Tables\Columns\TextColumn::make('created_at')->label('Date')->dateTime(),
            ])
            
            ->filters([]) // Disable filters
            ->actions([])
            ->bulkActions([]);
          /*  ->headerActions([
                Action::make('Export Excel')
                    ->action('exportExcel')
                    ->color('success'),
                Action::make('Export PDF')
                    ->action('exportPdf')
                    ->color('danger'),
            ]);*/
    }

    public function exportExcel()
    {
        return Excel::download(new PurchaseReportExport(
            $this->fromDate,
            $this->toDate,
            $this->courseId,
            $this->customerId
        ), 'purchase_report.xlsx');
    }

    public function exportPdf()
{
    $purchases = $this->getFilteredQuery()->get()->values();

    foreach ($purchases as $index => $purchase) {
        $purchase->sl_no = $index + 1;
    }

    $pdf = Pdf::loadView('exports.purchase-pdf', ['purchases' => $purchases]);
    return response()->streamDownload(fn () => print($pdf->output()), 'purchase_report.pdf');
}

    protected function getHeaderActions(): array
    {
        return [
           
           
        ];
    

}

 
          

}