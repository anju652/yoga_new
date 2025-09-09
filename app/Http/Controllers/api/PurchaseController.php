<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseEnroll;
use App\Models\CourseCategory;
use App\Models\PaymentDetail;

class PurchaseController extends Controller
{
   public function purchase(Request $request)
{
    /* $request->validate([
        'course_id' => 'required|exists:course_categories,id',
    ]);

    $user = $request->user();
    $courseId = $request->course_id;
    //$amount = $request->amount ?? 0;
    $paymentStatus = $request->payment_status ?? 'pending';
    $orderDate = now();
    $course = CourseCategory::find($courseId);

    // ✅ Get the latest order_id that matches "ORD###"
    $lastEnroll = CourseEnroll::where('order_id', 'LIKE', 'ORD%')
        ->orderByDesc('id')
        ->first();

    if ($lastEnroll && preg_match('/ORD(\d+)/', $lastEnroll->order_id, $matches)) {
        $lastNumber = (int) $matches[1];
        $nextNumber = $lastNumber + 1;
    } else {
        $nextNumber = 1;
    }

    $orderId = 'ORD' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

    // ✅ Always insert new enrollment
    CourseEnroll::create([
        'customer_id' => $user->id,
        'course_id' => $courseId,
        'order_id' => $orderId,
        'order_date' => $orderDate,
        //'amount' => $amount,
        //'payment_status' => $paymentStatus,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Course purchased successfully.',
        'data' => [
            'customer_name' => $user->first_name,
            'course_id' => $courseId,
            'course_name' => $course?->course_name,
            'order_id' => $orderId,
            'amount' => $amount,
            'order_date' => $orderDate,
        ]
    ]);*/
       $request->validate([
        'course_id' => 'required|exists:course_categories,id',
    ]);

    $user = $request->user();
  
    $courseId = $request->course_id;
    $amount = $request->amount ?? 0;
    $orderDate = now();

    // ✅ Get last saved order_id (e.g. ORD-0034) and increment
    $lastOrder = CourseEnroll::where('order_id', 'LIKE', 'ORD-%')
        ->orderByDesc('id')
        ->first();

    if ($lastOrder && preg_match('/ORD-(\d+)/', $lastOrder->order_id, $matches)) {
        $nextNumber = (int)$matches[1] + 1;
    } else {
        $nextNumber = 1;
    }

    $orderId = 'ORD-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT); // ORD-0001, ORD-0002...

    // Optional: Random invoice ID (or remove if not needed)
    $invoiceId = rand(100000, 999999);

    $course = CourseCategory::find($courseId);

    $enrollment = CourseEnroll::create([
        'customer_id' => $user->id,
        'course_id' => $courseId,
        'order_id' => $orderId,
        'order_date' => $orderDate,
        // Add if needed:
        // 'amount' => $amount,
        // 'invoice_id' => $invoiceId,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Course purchased.',
        'data' => [
            'customer_name' => $user->first_name,
            'course_id'     => $courseId,
            'course_name'   => $course->course_name,
            'order_id'      => $orderId,
            //'amount'        => $amount,
            'order_date'    => $orderDate,
        ]
    ], 200);
}

   
   public function handlePayment(Request $request)
{
   /* $request->validate([
        'payment_id'       => 'required', // Razorpay payment ID (string)
        'status'           => 'required|in:success,fail,pending',
        'paid_date'        => 'nullable|date',
        'payment_type'     => 'required|string',
        'order_id'         => 'required|string',
        'amount'           => 'required',
        'payment_response' => 'required|array',
         'course_id'        => 'required|exists:course_categories,id',
      // 'start_date'  => 'required|date|after_or_equal:today',
      //'end_date'   => 'required|date|after_or_equal:start_date',
    ]);

    $user = $request->user();
    $courseId = $request->course_id;
    $orderId = $request->order_id;
   // $startdate = \Carbon\Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
  // $enddate = \Carbon\Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d');

    // Prevent duplicate payment
   /* $existingPayment = PaymentDetail::where('customer_id', $user->id)
        ->where('course_id', $courseId)
        ->first();

    if ($existingPayment) {
        return response()->json([
            'message' => 'Payment already recorded for this course and customer.'
        ], 409);
    }

    // Save payment first
    $payment = PaymentDetail::create([
        'status'           => $request->status,
        'amount'          => $request->amount,
        'paymentdate'        => $request->status === 'success' ? ($request->paid_date ?? now()) : null,
        'payment_type'     => $request->payment_type,
        'customer_id'      => $user->id,
        'course_id'        => $courseId,
        'payment_response' => array_merge(
        ['payment_id' => $request->payment_id],
        $request->payment_response
        )
    ]);

    // Find or create enrollment (if successful)
    $enroll = CourseEnroll::where('order_id', $orderId)->first();

  /*  if (!$enroll && $request->status === 'success') {
        $lastEnroll = CourseEnroll::latest('id')->first();
        $nextId = $lastEnroll ? $lastEnroll->id + 1 : 1;
        $generatedOrderId = 'ORD-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
$enroll = CourseEnroll::where('order_id', $orderId)->first();

// Create new enroll ONLY if not exists and status is success
if (!$enroll && $request->status === 'success') {
    $enroll = CourseEnroll::create([
        'customer_id' => $user->id,
        'course_id'   => $courseId,
        'order_id'    => $orderId,
        'order_date'  => now(),
        'paid_date'   => $payment->paymentdate,
        'payment_id'  => $payment->id,
    ]);
}
   

    // Success message based on status
    $message = match ($request->status) {
        'success' => 'Payment successful. Course enrolled.',
        'pending' => 'Payment is pending. Please wait for confirmation.',
        'fail'    => 'Payment failed. Please try again.',
        default   => 'Unknown payment status.'
    };
 if (!$enroll && $request->status !== 'success') {
    return response()->json([
        'message' => $message, // ✅ Now this message will be shown
    ], 200);
}
    return response()->json([
        'status'=>true,
        'message' => $message,
        'data' => [
            'payment_id'     => $payment->id,
            'status'         => $message,
            'paid_date'      => $payment->paymentdate,
            'payment_type'   => $payment->payment_type,
            'order_id'       => $orderId,
            'order_date'     => $enroll->order_date,
            'customer_id'    => $enroll->customer_id,
             'customer_name'    => $enroll->customer->first_name,
            'course_id'      => $enroll->course_id,
            'course_name'      => $enroll->course->course_name,
            'payment_response'  => $payment->payment_response,
        ]
    ], 200);*/
    
    $request->validate([
        'payment_id'       => 'required', // Razorpay payment ID (string)
        'status'           => 'required|in:success,fail,pending',
        'paid_date'        => 'nullable|date',
        'payment_type'     => 'required|string',
        'order_id'         => 'required|string',
        'amount'           => 'required',
        'payment_response' => 'required|array',
        'course_id'        => 'required|exists:course_categories,id',
       // 'start_date'  => 'required|date|after_or_equal:today',
        //'end_date'   => 'required|date|after_or_equal:start_date',
    ]);

    $user = $request->user();
    $courseId = $request->course_id;
    $orderId = $request->order_id;
    //$startdate = \Carbon\Carbon::createFromFormat('d-m-Y', $request->start_date)->format('Y-m-d');
  // $enddate = \Carbon\Carbon::createFromFormat('d-m-Y', $request->end_date)->format('Y-m-d');

    // Prevent duplicate payment
   /* $existingPayment = PaymentDetail::where('customer_id', $user->id)
        ->where('course_id', $courseId)
        ->first();

    if ($existingPayment) {
        return response()->json([
            'message' => 'Payment already recorded for this course and customer.'
        ], 409);
    }*/

    // Save payment first
    $payment = PaymentDetail::create([
        'status'           => $request->status,
        'amount'          => $request->amount,
        'paymentdate'        => $request->status === 'success' ? ($request->paid_date ?? now()) : null,
        'payment_type'     => $request->payment_type,
        'customer_id'      => $user->id,
        'course_id'        => $courseId,
        'payment_response' => array_merge(
        ['payment_id' => $request->payment_id],
        $request->payment_response
        )
    ]);

    // Find or create enrollment (if successful)
    $enroll = CourseEnroll::where('order_id', $orderId)->first();

    if (!$enroll && $request->status === 'success') {
        $lastEnroll = CourseEnroll::latest('id')->first();
        $nextId = $lastEnroll ? $lastEnroll->id + 1 : 1;
        $generatedOrderId = 'ORD-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $enroll = CourseEnroll::create([
            'customer_id' => $user->id,
            'course_id'   => $courseId,
            'order_id'    => $generatedOrderId,
            'order_date'  => now(),
            'paid_date'   => $payment->paymentdate,
            'start_date'  => $startdate,
             'end_date'    => $enddate,
            'status'      => $request->status,
            'payment_id'  => $payment->id, 
        ]);
    }

   

    // Success message based on status
    $message = match ($request->status) {
        'success' => 'Payment successful. Course enrolled.',
        'pending' => 'Payment is pending. Please wait for confirmation.',
        'fail'    => 'Payment failed. Please try again.',
        default   => 'Unknown payment status.'
    };
 if (!$enroll && $request->status !== 'success') {
    return response()->json([
        'message' => $message, // ✅ Now this message will be shown
    ], 200);
}
    return response()->json([
        'status' =>true,
        'message' => $message,
        'data' => [
            'payment_id'     => $payment->id,
            'status'         => $payment->status,
            'paid_date'      => $payment->paymentdate,
            'payment_type'   => $payment->payment_type,
            'order_id'       => $enroll->order_id,
            'order_date'     => $enroll->order_date,
            'customer_id'    => $enroll->customer_id,
             'customer_name'    => $enroll->customer->first_name,
            'course_id'      => $enroll->course_id,
            'course_name'      => $enroll->course->course_name,
            'payment_response'  => $payment->payment_response,
        ]
    ], 200);
}

}

