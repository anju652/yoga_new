<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseEnroll extends Model
{
   protected $fillable=[
    'course_id',
    'customer_id',
    'start_date',
    'end_date',
    'free_or_paid',
    'paid_date',
    'payment_id',
     'order_id',
        'invoice_id',
        'order_date',
        'remarks',

   ];
   public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function course()
    {
        return $this->belongsTo(CourseCategory::class);
    }
    public function payment()
{
    return $this->belongsTo(PaymentDetail::class, 'payment_id');
}
}
