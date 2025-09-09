<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    protected $fillable=[
    'customer_id',
    'course_id',
    'payment_type',
    'payment_response',
    'transactionno',
    'paymentdate',
    'status	',
    'amount'
      ];
public function courseEnroll()
{
    return $this->hasOne(CourseEnroll::class);
}
protected $casts = [
    'payment_response' => 'array',
];

}
