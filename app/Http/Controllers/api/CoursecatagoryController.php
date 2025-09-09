<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Course_categoryDetailes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\CourseCategory;
use App\Models\CourseEnroll;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Illuminate\Support\Str;
class CoursecatagoryController extends Controller
{
 
public function course_enroll(Request $request)
{
  
           $customer = $request->user();

    if (! $customer) {
        return response()->json([
            'status' => false,
            'message' => 'You must be logged in to view enrolled courses.',
        ], 401);
    }

    $enrollments = \App\Models\CourseEnroll::with('course.coursecategorydetailes')
        ->where('customer_id', $customer->id)
        ->get()
        ->map(function ($enroll) use ($customer) {
            $course = $enroll->course;

           
            $payment = DB::table('payment_details')
                ->where('customer_id', $customer->id)->where('course_id', $course->id) 
             // ->orderByDesc('id') 
              ->first();

            return [
                'course_id'        => $course?->id,
                'course_name'      => $course?->course_name,
                'description'      => trim(strip_tags(html_entity_decode($course?->course_description))),
                'thumbnail'        => $course?->thumbnail ? asset('storage/' . $course->thumbnail) : null,
                'different_level'  => $course?->diflevel,
                'start_date'       => $enroll->start_date,
                'end_date'         => $enroll->end_date,
                'free_or_paid'     => $enroll->free_or_paid,
                'paid_date'        => $enroll->paid_date,
                'payment_type'     => $payment->payment_type ?? null,
                'transactionno'    => $payment->transactionno ?? null,
                'amount'           => $course->price ?? null,
                'payment_status'   => $payment->status ?? 'pending',
            ];
        })
        ->unique('course_id')  
        ->values();

    if ($enrollments->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'You have not enrolled in any courses yet.',
        ]);
    }

    return response()->json([
        'status' => true,
        'customer_name' => $customer->first_name,
        'enrolments' => $enrollments,
    ]);
}
    /*$customer = $request->user();

    if (! $customer) {
        return response()->json([
            'status' => false,
            'message' => 'You must be logged in to view enrolled courses.',
        ], 401);
    }

   $enrollments = \App\Models\CourseEnroll::with(['course.coursecategorydetailes', 'payment'])
        ->where('customer_id', $customer->id)
        ->get()
        ->map(function ($enroll) {
            $course = $enroll->course;

            $mediaFiles = $course?->coursecategorydetailes
                ? $course->coursecategorydetailes->flatMap(function ($detail) {
                    return array_filter(explode(',', $detail->mediafile));
                })->map(function ($mediaFile) {
                    return asset('storage/' . trim($mediaFile));
                })->values()->toArray()
                : [];

            return [
                'course_id'        => $course?->id,
                'course_name'      => $course?->course_name,
                'description'      => trim(strip_tags(html_entity_decode($course?->course_description))),
                'thumbnail'        => $course?->thumbnail ? asset('storage/' . $course->thumbnail) : null,
                'different_level'  => $course?->diflevel,
                'start_date'       => $enroll->start_date,
                'end_date'         => $enroll->end_date,
                'free_or_paid'     => $enroll->free_or_paid,
                'paid_date'        => $enroll->paid_date,
                'payment_type'     => $enroll->payment?->payment_type,
                'transactionno'    => $enroll->payment?->transactionno,
                'amount'           => $enroll->payment?->amount,
                'payment_status'   => $enroll->payment?->status,
            ];
        })
        ->unique('course_id')  // ✅ Ensure distinct courses
        ->values();            // ✅ Reset array keys

    if ($enrollments->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'You have not enrolled in any courses yet.',
        ]);
    }

    return response()->json([
        'status' => true,
        'customer_name' => $customer->first_name,
        'enrolments' => $enrollments,
    ]);*/


   /* $customer = $request->user();

    if (! $customer) {
        return response()->json([
            'status' => false,
            'message' => 'You must be logged in to view enrolled courses.',
        ], 401);
    }*/

  /*  $enrollments = \App\Models\CourseEnroll::with(['course.coursecategorydetailes', 'payment'])
        ->where('customer_id', $customer->id)
        ->get()
        ->map(function ($enroll) {
            $course = $enroll->course;
      
            // Extract media files
            $mediaFiles = $course?->coursecategorydetailes
                ? $course->coursecategorydetailes->flatMap(function ($detail) {
                    return array_filter(explode(',', $detail->mediafile));
                })->map(function ($mediaFile) {
                    return asset('storage/' . trim($mediaFile));
                })->values()->toArray()
                : [];

            $data = [
                'course_id'       => $course?->id,
                'course_name'     => $course?->course_name,
               'description' => trim(strip_tags(html_entity_decode($course?->course_description))),


                'thumbnail' =>   $course?->thumbnail
    ? asset('storage/' . $course->thumbnail)
    : null,
                'different_level' => $course?->diflevel,
                'start_date'      => $enroll->start_date,
                'end_date'        => $enroll->end_date,
                'free_or_paid'    => $enroll->free_or_paid,
                 //'mediafiles'      => $mediaFiles,
            ];

           if ($enroll->free_or_paid === 'paid') {
                $data['paid_date']     = $enroll->paid_date;
                $data['payment_type']  = $enroll->payment?->payment_type;
                $data['transactionno'] = $enroll->payment?->transactionno;
                $data['amount']        = $enroll->payment?->amount;
                $data['payment_status']      = $enroll->payment?->status;
           }
            

            return $data;
        });
     if ($enrollments->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'You have not enrolled in any courses yet.',
        ]);
    }
    return response()->json([
        'status' => true,
        'customer_name' => $customer->first_name,
        'enrolments' => $enrollments,
       
    ]);*/







/*public function course_enroll(Request $request)
{
    $customer = $request->user();

    if (!$customer) {
        return response()->json([
            'status' => false,
            'message' => 'You must be logged in to view enrolled courses.',
        ], 401);
    }

    // Eager load nested relationships
    $enrollments = CourseEnroll::with([
        'course.category.coursecategorydetailes', // Course's category and its details
        'payment'
    ])
    ->where('customer_id', $customer->id)
    ->get();

    // Format enrollment data
    $formatted = $enrollments->map(function ($enroll) {
        $course = $enroll->course;
        $category = $course?->category;

        // Handle media files from category details
        $mediaFiles = [];

        if ($category && $category->coursecategorydetailes) {
            $mediaFiles = $category->coursecategorydetailes->flatMap(function ($detail) {
                return array_filter(explode(',', $detail->mediafile));
            })->map(function ($mediaFile) {
                return asset('storage/' . trim($mediaFile));
            })->toArray();
        }

        $data = [
            'course_id'       => $course?->id,
            'course_name'     => $course?->course_name,
            'description'     => strip_tags($course?->course_description, '<br><ul><li>'),
            'thumbnail'       => $course?->thumbnail ? asset('storage/' . $course->thumbnail) : null,
            'different_level' => $course?->diflevel,
            'start_date'      => $enroll->start_date,
            'end_date'        => $enroll->end_date,
            'free_or_paid'    => $enroll->free_or_paid,
            'mediafiles'      => $mediaFiles,
        ];

        // Add payment details if course is paid
        if ($enroll->free_or_paid === 'paid') {
            $data['paid_date']     = $enroll->paid_date;
            $data['payment_type']  = $enroll->payment?->payment_type;
            $data['transactionno'] = $enroll->payment?->transactionno;
            $data['amount']        = $enroll->payment?->amount;
        }

        return $data;
    });
}*/



/*public function course_enroll(Request $request)
  {
    
    $customer = $request->user();

    // Step 1: Check if customer is logged in
    if (!$customer) {
        return response()->json([
            'status' => false,
            'message' => 'You must be logged in to access your courses.',
        ], 200); // Use 401 for unauthorized
    }

    // Step 2: Get enrolled courses with their details
    $courses = $customer->courses()
        ->with('coursecategorydetailes') // Eager load details
        ->select(
            'course_categories.id',
            'course_categories.course_name',
            'course_categories.course_description',
            'course_categories.price',
            'course_categories.thumbnail',
            'course_categories.diflevel'
        )
        ->get();

    // Step 3: Map into desired format
    $formatted = $courses->map(function ($course) {
        return [
            'course_name' => $course->course_name,
            'description' => strip_tags($course->course_description, '<br><ul><li>'),
            'price' => $course->price,
            'thumbnail' => $course->thumbnail ? asset('storage/' . $course->thumbnail) : null,
            'different level' => $course->diflevel,
            'mediafiles' => $course->coursecategorydetailes->map(function ($detail) {
                return $detail->mediafile ? asset('storage/' . $detail->mediafile) : null;
            })->filter()->values(),
        ];

       
       /* return $course->coursecategorydetailes->map(function ($detail) use ($base) {
            return array_merge($base, [
                'mediafile' => $detail->mediafile ? asset('storage/' . $detail->mediafile) : null,
                
            ]);
        });
    });

    // Step 4: Return response
    return response()->json([
        'status' => true,
        'courses' => $formatted,
    ]);
}*/
public function index(Request $request)
{
  
  $customer = $request->user();

  /*  if (! $customer) {
        return response()->json([
            'status' => false,
            'message' => 'You must be logged in to view enrolled courses.',
        ], 401);
    }

   $enrollments = \App\Models\CourseEnroll::with('course.coursecategorydetailes')
        ->where('customer_id', $customer->id)
        ->get()
        ->map(function ($enroll) use ($customer) {
            $course = $enroll->course;

            // Manually fetch payment details (not via relationship)
            $payment = DB::table('payment_details')
                ->where('customer_id', $customer->id)
                //->where('enroll_id', $enroll->id)
                ->first();
           $totalSeconds = $course->coursecategorydetailes->reduce(function ($carry, $detail) {
            if (!$detail->total_time) return $carry;
            [$h, $m, $s] = array_pad(explode(':', $detail->total_time), 3, 0);
            return $carry + ($h * 3600) + ($m * 60) + $s;
        }, 0);

        // Format to HH:MM:SS
        $formattedTotalTime = gmdate('H:i:s', $totalSeconds);

        // Count of videos
        $totalVideos = $course->coursecategorydetailes->count();

        // Tags
        $tags = DB::table('taggables')
            ->join('tags', 'tags.id', '=', 'taggables.tag_id')
            ->where('taggables.taggable_type', 'App\\Models\\CourseCategory')
            ->where('taggables.taggable_id', $course->id)
            ->get()
            ->map(function ($tag) {
                $name = json_decode($tag->name, true);
                return is_array($name) ? ($name['en'] ?? reset($name)) : $tag->name;
            })
            ->toArray();
           $mediaFiles = $course->coursecategorydetailes
            ? $course->coursecategorydetailes->flatMap(function ($detail) {
                return collect(explode(',', $detail->mediafile))
                    ->map(fn($file) => route('private.files', ['filename' => trim($file)]));
            })->toArray()
            : [];


            return [
                'course_id'        => $course?->id,
                'course_name'      => $course?->course_name,
                'description'      => trim(strip_tags(html_entity_decode($course?->course_description))),
                'thumbnail'        => $course?->thumbnail ? asset('storage/' . $course->thumbnail) : null,
                'different_level'  => $course?->diflevel,
                'start_date'       => $enroll->start_date,
                'end_date'         => $enroll->end_date,
                'free_or_paid'     => $enroll->free_or_paid,
                'paid_date'        => $enroll->paid_date,
                'payment_type'     => $payment->payment_type ?? null,
                'transactionno'    => $payment->transactionno ?? null,
                'amount'           => $payment->amount ?? null,
                'payment_status'   => $payment->status ?? null,
                'tags'             => $tags,
            'mediafiles'       => $mediaFiles,
            'total_videos'     => $totalVideos,
            'total_duration'   => $formattedTotalTime,
            ];
        })
        ->unique('course_id')  // Optional: ensure distinct course records
        ->values();

    if ($enrollments->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'You have not enrolled in any courses yet.',
        ]);
    }

    return response()->json([
        'status' => true,
        'customer_name' => $customer->first_name,
        'enrolments' => $enrollments,
    ]);
}*/
    $freetrial = $request->query('freetrial');
      $user = $request->user();

    $courses = CourseCategory::with('coursecategorydetailes');

    if ($freetrial == 'true') {
        $courses = $courses->where('freetrial', true);
    } elseif ($freetrial == 'false') {
        $courses = $courses->where('freetrial', false);
    }

   $courses = $courses->get()->map(function ($course) use ($user) {
        $mediaFiles = $course->coursecategorydetailes
    ? $course->coursecategorydetailes->flatMap(function ($detail) {
        return collect(explode(',', $detail->mediafile))
            ->map(function ($file) {
                $filename = trim($file);
                return route('private.files', ['filename' => $filename]);
            });
    })->toArray()
    : [];
      
      $enroll = \App\Models\CourseEnroll::
        where('customer_id', $user->id)
       ->where('course_id', $course->id)
        ->first();
     
   //  $paymentStatus = null;
       
            $payment = DB::table('payment_details')
                ->where('customer_id', $user->id)
                ->where('course_id', $course->id)
                ->where('status', 'success')
                ->first();
           // $paymentStatus = $payment->status ?? null;
        


$totalSeconds = $course->coursecategorydetailes->reduce(function ($carry, $detail) {
        if (!$detail->total_time) return $carry;

        // Expecting HH:MM:SS format
        list($h, $m, $s) = array_pad(explode(':', $detail->total_time), 3, 0);
        return $carry + ($h * 3600) + ($m * 60) + $s;
    }, 0);

    // Format total time as HH:MM:SS
    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);
    $seconds = $totalSeconds % 60;
    $formattedTotalTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

    $totalVideos = $course->coursecategorydetailes->count();
      

        $tags = DB::table('taggables')
            ->join('tags', 'tags.id', '=', 'taggables.tag_id')
            ->where('taggables.taggable_type', 'App\\Models\\CourseCategory')
            ->where('taggables.taggable_id', $course->id)
            ->get()
            ->map(function ($tag) {
                $name = json_decode($tag->name, true);
                return is_array($name) ? ($name['en'] ?? reset($name)) : $tag->name;
            })
            ->toArray();

        return [
            'id' => $course->id,
            'course_name' => $course->course_name,
            'description' => strip_tags($course->course_description, '<br><br/>'),
          // 'description'     => strip_tags($course?->course_description, '<br><ul><li>'),
                'thumbnail' =>   $course->thumbnail
    ? asset('storage/' . $course->thumbnail)
    : null,
           'promovideo' => $course->promovideo
    ? asset('storage/' . $course->promovideo)
    : null,
            'sessionno' => $course->sessionno,
            'price' => $course->price,
            'discount' => $course->discount,
            'tax' => $course->tax,
            'allowdrip' => $course->allowdrip,
            'freetrial' => $course->freetrial,
            'enablereview' => $course->enablereview,
            'diflevel' => $course->diflevel,
            'freeOrPaid' => $enroll?->free_or_paid ?? 'paid',
            'paymentStatus' =>$payment->status ?? 'pending',
            'tags' => $tags,
            'mediafiles' => $mediaFiles,
          'total_videos' => $totalVideos,
        'total_duration' => $formattedTotalTime,
          
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $courses,
    ]);

}
    
public function vedio_download(Request $request, $course_id)
{
   $user = $request->user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthorized access. Please log in.'
        ], 200);
    }

    $mediaItems = Course_categoryDetailes::where('course_id', $course_id)
        ->where('allowdownload', 1)
        ->get();

    if ($mediaItems->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No  media found for this course.'
        ], 200);
    }
if($mediaItems->isEmpty()) {
    return response()->json([
        'status' => false,
        'message' => 'Download not allowed.'
    ], 403);
}
    $zipFileName = 'media_download_' . Str::random(8) . '.zip';
    $zipFilePath = storage_path('app/private/' . $zipFileName);

    $zip = new ZipArchive;
    if ($zip->open($zipFilePath, ZipArchive::CREATE) === TRUE) {
        foreach ($mediaItems as $media) {
            $mediaFiles = explode(',', $media->mediafile);
            foreach ($mediaFiles as $file) {
                $file = trim($file);
                $fullPath = Storage::disk('private')->path($file);
                if (file_exists($fullPath)) {
                    $zip->addFile($fullPath, basename($file));
                }
            }
        }
        $zip->close();

        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Could not create ZIP archive.'
        ]);
    }
}

 

public function coursecatdetailes(Request $request)
{
    // Validate course_id is required and an integer
    $request->validate([
        'course_id' => 'required|integer'
    ]);

    $courseId = $request->input('course_id');

    $details = Course_categoryDetailes::where('course_id', $courseId)->get();

    if ($details->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No course details found for the given course_id'
        ]);
    }

   $totalSeconds = 0;
    foreach ($details as $detail) {
        $time = $detail->total_time;

        if ($time) {
            [$h, $m, $s] = explode(':', $time);
            $totalSeconds += ($h * 3600) + ($m * 60) + $s;
        }
    }
  
    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);
    $seconds = $totalSeconds % 60;
    $totalDuration = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    $courseDetails = $details->map(function ($detail) {
        return [
            'id' => $detail->id,
            /*'mediafile' => $detail->mediafile
    ? route('private.files', ['filename' => $detail->mediafile])
    : null,*/
          'mediafile' => $detail->mediafile
    ? asset('storage/' . $detail->mediafile)
                : null,

            'description' => $detail->description
                ? strip_tags($detail->description)
                : null,
            'image' => $detail->cd_thumbnail
                ? asset('storage/' . $detail->cd_thumbnail)
                : null,
          'total_time' => $detail->total_time,
        ];
    })->values()->toArray();

    return response()->json([
    'status' => true,
        'total_videos' => $details->count(),
        'total_duration' => $totalDuration,
    'course_details' => $courseDetails,
]);

}
}

