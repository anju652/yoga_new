<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Models\SessionWatchLog;
use App\Models\UserWatchSummary;
use App\Models\Course_categoryDetailes;
use App\Models\CourseCategory;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\api\Illuminate\Support\Str;


class CustomerController extends Controller
{

   
    public function getcustomers()
     {
       $customer = Customer::where('is_active', true)->get()->map(function ($cust) {
         return [
          
          'id' => $cust->id,
          'name'=> $cust->first_name,
        'email'=> $cust->email,
        'address'=> $cust->address,
        'city'=> $cust->city,
        'contact number'=> $cust->mobile
         ];
        });
    return response()->json([
        'success' => true,
        'data' => $customer,
        
    ],200);
    }  
  public function register(Request $request)
    {
        $validated = $request->validate([
    'first_name' => 'required|string',
     'email' => 'required|email|unique:customers,email',
    'password' => 'required|string',
          'phone' =>'required'
]);
            $otp = rand(100000, 999999);
        $customer = Customer::create([
            'first_name'     => $request->first_name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'otp' => $otp,
           'phone' => $request->phone,
        ]);
     Mail::to($customer->email)->send(new WelcomeEmail($otp));
        return response()->json([
            'status'  => true,
            'message' => 'Customer registered successfully. Please verify your email.',
            
        ],200);
    }
public function resendOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    $customer = Customer::where('email', $request->email)->first();

    if (!$customer) {
        return response()->json([
            'status'  => false,
            'message' => 'Customer not found.',
        ], 404);
    }

   /* if ($customer->email_verified_at) {
        return response()->json([
            'status'  => false,
            'message' => 'Email is already verified.',
        ], 400);
    }*/

    // Generate new OTP
    $otp = rand(100000, 999999);
    $customer->otp = $otp;
    $customer->save();

    // Send OTP email
    Mail::to($customer->email)->send(new WelcomeEmail($otp));

    return response()->json([
        'status'  => true,
        'message' => 'OTP resent successfully.',
    ]);
}
  public function verifyemail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $user = Customer::where('email', $request->email)
                ->where('otp', $request->otp)
                ->first();

    if (!$user) {
        return response()->json(['status'  => false,'message' => 'Invalid OTP or email'], 200);
    }

    
    $user->email_verified_at = now();
   // $user->otp = null; 
    $user->save();
 Log::info('Verified:', ['email_verified_at' => $user->email_verified_at]);
 $token = $user->createToken('auth_token')->plainTextToken;
    return response()->json(['sucess' => true,'message' => 'Email verified successfully.','token' =>$token]);
    }

    //login

 public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $customer = \App\Models\Customer::where('email', $credentials['email'])->first();

    // Customer not found
    if (! $customer) {
        return response()->json([
            'success' => false,
            'message' => 'Customer not found.',
            'is_email_verified' => false
        ], 200);
    }

    // Email not verified
    if (is_null($customer->email_verified_at) || !$customer->is_email_verified) {
        return response()->json([
            'success' => true,
            'message' => 'Please verify your email before logging in.',
            'is_email_verified' => false
        ], 200);
    }

    // Password check
    if (Auth::guard('customer')->attempt([
        'email' => $credentials['email'],
        'password' => $credentials['password']
    ])) {
        $token = $customer->createToken('customer-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'is_email_verified' => true
        ]);
    }

    // Invalid credentials
    return response()->json([
        'success' => false,
        'message' => 'Invalid credentials',
        'is_email_verified' => true // Email is verified, but password is wrong
    ], 200);
}

    // Successful login
  
   


public function forgotPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:customers,email',
    ]);

    $customer = \App\Models\Customer::where('email', $request->email)->first();
    $customer->refresh();
if (! $customer) {
        return response()->json([
            'success' => false,
            'message' => 'Customer not found.',
        ], 404);
    }
    $token = rand(100000, 999999); // You can also use Str::random(60) for link-based reset

    // Save token into password_reset_tokens table
    DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $customer->email],
        [
            'token' => bcrypt($token),
            'created_at' => now(),
        ]
    );

    // Send the token via email
    Mail::to($customer->email)->send(new \App\Mail\CustomerResetPassword($token));

    return response()->json([
        'success' => true,
        'message' => 'Reset token sent to your email.',
    ]);
}


public function resetPassword(Request $request)
{
    $request->validate([
        'email'    => 'required|email|exists:customers,email',
        'token'    => 'required',
        'password' => 'required', // Use `password_confirmation` input field for confirmation
    ]);

    $reset = DB::table('password_reset_tokens')->where('email', $request->email)->first();

    if (!$reset) {
        return response()->json([
            'success' => false,
            'message' => 'Reset request not found.',
        ], 200);
    }

    // Verify token
    if (!Hash::check($request->token, $reset->token)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired token.',
        ], 200);
    }

    // Update customer's password
    $customer = Customer::where('email', $request->email)->first();
    $customer->password = Hash::make($request->password);
    $customer->save();

    Log::info('✅ Password updated for: ' . $customer->email);
  Log::info("🔐 New hashed password: " . $customer->password);

    // Delete used token
    DB::table('password_reset_tokens')->where('email', $request->email)->delete();
 
    return response()->json([
        'success' => true,
        'message' => 'Password has been reset successfully.',
    ]);
}

public function profile(Request $request)
    {
        $customer = $request->user(); // Automatically resolved from token

        return response()->json([
            'success' => true,
            'customer' => [
                'id'       => $customer->id,
                'name'     => $customer->first_name,
                'email'    => $customer->email,
                'mobile'   => $customer->mobile,
                'address'  => $customer->address,
                'city'     => $customer->city,
                'height'     => $customer->height,
                'weight'     => $customer->weight,

                // Add other fields as needed
            ]
        ],200);
    }


    public function logout(Request $request)
{

    $token = $request->bearerToken();

    if (! $token) {
        return response()->json(['success' => false,'message' => 'Token is missing'], 200);
    }

    $accessToken = PersonalAccessToken::findToken($token);

    if (! $accessToken || ! $accessToken->tokenable) {
        return response()->json(['success' => false,'message' => 'Invalid or expired token'], 200);
    }

    $accessToken->delete();

    return response()->json([ 
    'success' => true,
    'message' => 'Logged out successfully'
   ]);
   /* $token = $request->user()?->currentAccessToken();

    if ($token) {
        $token->delete();
    }

    return response()->json(['message' => 'Logged out']);
}*/
}

public function updatetoken(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'fcm_token'   => 'required|string',
        ]);

        $customer = Customer::find($request->customer_id);
        $customer->cm_firebase_token = $request->fcm_token;
        $customer->save();

        return response()->json([
            'status' => true,
            'message' => 'FCM token updated successfully.',
        ]);
    }



public function watch_session(Request $request)
{
    $validator = Validator::make($request->all(), [
        'session_id'   => 'required|exists:course_category_detailes,id',
        'watch_time'   => 'required|integer|min:1',
        'is_completed' => 'required|boolean',
        'watched_at'   => 'nullable|date',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation error.',
            'errors'  => $validator->errors()
        ], 200);
    }

    try {
        $validated = $validator->validated();
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: user not authenticated.'
            ], 200);
        }

      
        $session = Course_categoryDetailes::findOrFail($validated['session_id']);
        $courseId = $session->course_id;

        $watchedAt = $validated['watched_at'] ?? now();

        // ⬇️ Save Session Watch Log
        $log = SessionWatchLog::create([
            'customer_id'  => $user->id,
            'course_id'    => $courseId,
            'session_id'   => $validated['session_id'],
            'watch_time'   => $validated['watch_time'],
            'watched_at'   => $watchedAt,
            'is_completed' => $validated['is_completed'],
        ]);

        // ⬇️ Update or create User Watch Summary
        $summary = UserWatchSummary::firstOrNew(['customer_id' => $user->id]);
        $summary->total_watch_time = ($summary->total_watch_time ?? 0) + $validated['watch_time'];
        $summary->last_watched_session_id = $validated['session_id'];
        $summary->last_watched_at = $watchedAt;
        $summary->save();

        return response()->json([
            'success' => true,
            'message' => 'Session watch recorded successfully.',
            'data'    => [
                'log_id'            => $user->id,
                'course_id'         => $courseId,
                'session_id'        => $session->id,
                'media_file'        => $session->mediafile ? asset('storage/' . $session->mediafile) : null,
                'total_watch_time'  => $summary->total_watch_time,
                'last_session_id'   => $summary->last_watched_session_id,
                'last_watched_at'   => $summary->last_watched_at,
                'is_completed'      => $log->is_completed,
            ]
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error in session watch store:', ['error' => $e->getMessage()]);

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while saving session watch.',
            'error'   => $e->getMessage()
        ], 200);
    }
}
/* public function watch_session(Request $request)
{
    $user = $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated user.',
        ], 401);
    }

    $validated = $request->validate([
        'watch_time'   => 'required|integer|min:1',
        'watched_at'   => 'required|date',
        'is_completed' => 'required|boolean',
    ]);

    // Automatically get last played session (if needed)
    $lastSession = SessionWatchLog::where('customer_id', $user->id)
        ->latest()
        ->first();

    if (!$lastSession) {
        return response()->json([
            'success' => false,
            'message' => 'No session context found for user.',
        ], 404);
    }

    $session = Course_categoryDetailes::find($lastSession->session_id);

    if (!$session) {
        return response()->json([
            'success' => false,
            'message' => 'Session data missing.',
        ], 404);
    }

    // Log new watch session (again, this can be to log another watch of the same session)
    SessionWatchLog::create([
        'customer_id'  => $user->id,
        'course_id'    => $session->course_id,
        'session_id'   => $session->id,
        'watch_time'   => $validated['watch_time'],
        'watched_at'   => $validated['watched_at'],
        'is_completed' => $validated['is_completed'],
    ]);

    // Retrieve all watched sessions for this user
    $logs = SessionWatchLog::with(['sessionDetail', 'course'])
        ->where('customer_id', $user->id)
        ->orderByDesc('watched_at')
        ->get()
        ->map(function ($log) {
            return [
                'log_id'       => $log->id,
                'course_id'    => $log->course_id,
                'session_id'   => $log->session_id,
                'watch_time'   => $log->watch_time,
                'watched_at'   => $log->watched_at,
                'is_completed' => (bool) $log->is_completed,
                'media_file'   => $log->sessionDetail?->mediafile 
                                ? url('storage/' . $log->sessionDetail->mediafile)
                                : null,
                //'course_name'  => $log->course?->name,
            ];
        });

    return response()->json([
        'success' => true,
        'message' => 'Watch session logged and all sessions retrieved.',
        'data'    => $logs,
    ]);
}*/



   
  public function lastWatcheddetailes(Request $request)
{
    $user = $request->user();
    $userId = $user?->id;

    if (!$userId) {
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated.',
        ], 401);
    }

    $watchLogs = SessionWatchLog::where('customer_id', $userId)
        ->orderByDesc('watched_at')
        ->get();

    if ($watchLogs->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No session watch logs found.',
        ], 200);
    }

    $results = [];
    $coursesProcessed = [];

    foreach ($watchLogs->groupBy('course_id') as $courseId => $logs) {
        $course = CourseCategory::find($courseId);
        if (!$course) continue;

        $allMediaFiles = [];

        foreach ($logs as $log) {
            $session = Course_categoryDetailes::find($log->session_id);
            if ($session && !empty($session->mediafile)) {
                $mediaArray = explode(',', $session->mediafile);
                foreach ($mediaArray as $file) {
                    $allMediaFiles[] = asset('storage/' . trim($file));
                }
            }
        }

        // Remove duplicates from media files
        $allMediaFiles = array_values(array_unique($allMediaFiles));

        // Take the most recent log for metadata
        $latestLog = $logs->sortByDesc('watched_at')->first();
        $lastSummary = UserWatchSummary::where('customer_id', $userId)->first();
           
       $enroll = \App\Models\CourseEnroll::with('payment')->where('customer_id', $userId)
            ->where('course_id', $courseId)
            ->first();
      $enroll = \App\Models\CourseEnroll::where('customer_id', $userId)
            ->where('course_id', $courseId)
            ->first();

        $payment = null;
        if ($enroll) {
            $payment = DB::table('payment_details')
                ->where('customer_id', $userId)
               // ->where('enroll_id', $enroll->id)
                ->first();
        }
        $results[] = [
            'cust_id'            => $userId,
            'course_name'        => $course->course_name ?? 'N/A',
            'course_description' => trim(strip_tags(html_entity_decode($course->course_description))) ?? 'N/A',

            'course_level'       => $course->diflevel ?? 'N/A',
            'course_id'          => $course->id,
            'thumbnail'          => $course->thumbnail ? asset('storage/' . $course->thumbnail) : null,
            'media_file'         => $allMediaFiles,
            'last_position'      => $latestLog->watch_time ?? 0,
            'is_completed'       => (bool) ($latestLog->is_completed ?? false),
            'Toal Watch Time'    => $lastSummary?->total_watch_time ?? 0,
            'watched_at'         => $latestLog->watched_at,
           'free_or_paid'       => $enroll?->free_or_paid ?? 'free',
           'payment_status'     => $payment->status ?? null,
        ];
    }

    return response()->json([
        'success' => true,
        'data'    => $results,
    ]);



 /*$user = $request->user();  // or auth()->user();
    $userId = $user?->id;

    if (!$userId) {
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated.',
        ], 401);
    }

    // Fetch all watch logs by this user
    $watchLogs = SessionWatchLog::where('customer_id', $userId)->get();

    if ($watchLogs->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No session watch logs found.',
        ], 200);
    }

    $results = [];
    $seenSessions = [];

    foreach ($watchLogs as $log) {
        // Skip if this session was already processed
        if (in_array($log->session_id, $seenSessions)) {
            continue;
        }

        $seenSessions[] = $log->session_id;

        $session = Course_categoryDetailes::find($log->session_id);
        if (!$session) {
            continue;
        }

        $course = CourseCategory::find($session->course_id);
        if (!$course) {
            continue;
        }

        $mediaFiles = [];
        if (!empty($session->mediafile)) {
            $mediaFiles = collect(explode(',', $session->mediafile))
                ->map(fn($file) => asset('storage/' . trim($file)))
                ->toArray();
        }

        $lastSummary = UserWatchSummary::where('customer_id', $user->id)->first();

        $results[] = [
            'cust_id'            => $user->id,
            'course_name'        => $course->course_name ?? 'N/A',
            'course_description' => $course->course_description ?? 'N/A',
            'course_level'       => $course->diflevel ?? 'N/A',
            'course_id'          => $course->id,
            'thumbnail'          => $course->thumbnail ? asset('storage/' . $course->thumbnail) : null,
            'media_file'         => $mediaFiles,
            'last_position'      => $log->watch_time ?? 0,
            'is_completed'       => (bool) ($log->is_completed ?? false),
            'Toal Watch Time'    => $lastSummary?->total_watch_time ?? 0,
            'watched_at'         => $log->watched_at,
        ];
    }

    return response()->json([
        'success' => true,
        'data'    => $results,
    ]);*/
  
      
  

    /*$customer = $request->user();

    if (! $customer) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized',
        ], 200);
    }

    $summary = UserWatchSummary::all();

    if (! $summary || ! $summary->last_watched_session_id) {
        return response()->json([
            'success' => false,
            'message' => 'No last watched session found.',
        ]);
    }

    $session = Course_categoryDetailes::find($summary->last_watched_session_id);

    if (! $session) {
        return response()->json([
            'success' => false,
            'message' => 'Session not found.',
        ]);
    }

    // Handle media file(s)
    $mediaFiles = [];
    if (!empty($session->mediafile)) {
        $mediaFiles = collect(explode(',', $session->mediafile))
            ->map(fn($file) => route('private.files', ['filename' => trim($file)]))
            ->toArray();
    }

    $course = CourseCategory::find($session->course_id);

    $watchLog = SessionWatchLog::where('customer_id', $customer->id)
        ->where('session_id', $session->id)
        ->orderByDesc('watched_at')
        ->first();

    return response()->json([
        'success' => true,
        'data' => [
            'cust_id' => $customer->id,
            'customer_name' => $customer->first_name,
            'course_name' => $course?->course_name ?? 'N/A',
            'course_description' => $course?->course_description ?? 'N/A',
            'course_level' => $course?->diflevel ?? 'N/A',
            'course_id' => $course?->id ?? null,
            
            'last_position' => $watchLog?->watch_time ?? 0,
            'is_completed' => (bool) ($watchLog?->is_completed ?? false),
            'watched_at' => $summary->last_watched_at,
        ],
    ],200);

   /* $customer = $request->user();

    if (! $customer) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized',
        ], 200);
    }

    $summary = UserWatchSummary::where('customer_id', $customer->id)->first();

    if (! $summary || ! $summary->last_watched_session_id) {
        return response()->json([
            'success' => false,
            'message' => 'No last watched session found.',
        ]);
    }

    $session = Course_categoryDetailes::find($summary->last_watched_session_id);

    if (! $session) {
        return response()->json([
            'success' => false,
            'message' => 'Session not found.',
        ]);
    }

    // Handle media file(s)
    $mediaFiles = [];
    if (!empty($session->mediafile)) {
        $mediaFiles = collect(explode(',', $session->mediafile))
            ->map(fn($file) => route('private.files', ['filename' => trim($file)]))
            ->toArray();
    }

    $course = CourseCategory::find($session->course_id);

    $watchLog = SessionWatchLog::where('customer_id', $customer->id)
        ->where('session_id', $session->id)
        ->orderByDesc('watched_at')
        ->first();

    return response()->json([
        'success' => true,
        'data' => [
            'cust_id' => $customer->id,
            'customer_name' => $customer->first_name,
            'course_name' => $course?->course_name ?? 'N/A',
            'course_description' => $course?->course_description ?? 'N/A',
            'course_level' => $course?->diflevel ?? 'N/A',
            'course_id' => $course?->id ?? null,
            
            'last_position' => $watchLog?->watch_time ?? 0,
            'is_completed' => (bool) ($watchLog?->is_completed ?? false),
            'watched_at' => $summary->last_watched_at,
        ],
    ],200);*/
}

public function updateProfile(Request $request)
{
    $customer = $request->user(); // Ensure this route uses auth middleware

    // Validate only allowed fields
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'address' => 'required|string|max:255',
        'height' => 'numeric',
        'weight' => 'numeric',
        'country' => 'string|max:255',
        'city' => 'string|max:255',
        'zip' => 'string|max:20',
       // 'image' => 'image|max:2048', // Optional image
    ]);

    // Handle image upload
   /* if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('customers', 'private');
    }*/

    // Update the customer model only with validated fields
    $customer->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully.',
        'data' => $customer->fresh(), // Return fresh data from DB
    ],200);
}
// Example API endpoint to save FCM token
public function saveFirebaseToken(Request $request)
{
    $request->validate([
        'token' => 'required|string',
    ]);

    $user = Auth::guard('customer')->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated user.',
        ], 200);
    }

    $user->cm_firebase_token = $request->token;

    try {
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Firebase token saved successfully.',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to save token',
            'error'   => $e->getMessage(),
        ], 200);
    }
}




}


