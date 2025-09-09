<?php
namespace App\Exports;

use App\Models\CourseEnroll;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PurchaseReportExport implements FromView
{
    public $fromDate;
    public $toDate;
    public $courseId;
    public $customerId;

    public function __construct($fromDate, $toDate, $courseId, $customerId)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->courseId = $courseId;
        $this->customerId = $customerId;
    }

   public function view(): View
    {
        $query = CourseEnroll::with(['customer', 'course', 'payment'])
        ->when($this->fromDate, fn ($q) =>
            $q->whereHas('payment', fn ($subQ) =>
                $subQ->whereDate('paymentdate', '>=', $this->fromDate)
            )
        )
        ->when($this->toDate, fn ($q) =>
            $q->whereHas('payment', fn ($subQ) =>
                $subQ->whereDate('paymentdate', '<=', $this->toDate)
            )
        )
        ->when($this->courseId, fn ($q) => $q->where('course_id', $this->courseId))
        ->when($this->customerId, fn ($q) => $q->where('customer_id', $this->customerId));

    $purchases = $query->get()->values(); // re-index to start from 0

        // Add serial numbers
        foreach ($purchases as $index => $purchase) {
            $purchase->sl_no = $index + 1;
        }


        return view('exports.purchase-excel', [
            'purchases' => $purchases,
        ]);

        
    }
}
