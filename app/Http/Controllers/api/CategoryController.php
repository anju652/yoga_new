<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{  
       
    public function getcategories()
    {
        
       $categories = Category::where('active', true)->with(['category', 'user'])->get()->map(function ($category) {
        
         return [
          'id' => $category->id,
          'code' => $category->code,
          'name' => $category->name,
          'description' => $category->description,
          'imageurl' => $category->imageurl
           ? asset('storage/' . $category->imageurl)
           : null,
         'Sub-category name' => optional($category->category)->name ?? 'Unknown category',
               // 'created by' => optional($category->user)->name ?? 'Unknown user',
          
       ];
      
      });
    return response()->json([
        'status' => true,
        'data' => $categories,
        
    ]);
    }
  
/*public function getcategories()
{
    $categories = Category::where('active', true)
        ->with(['category', 'user']) // 'category' is the parent category relation
        ->get()
        ->map(function ($category) {
            // Get subcategories of this category (if any)
            $subcategories = Category::where('active', true)
                ->where('id', $category->subcat_id)
                ->get()
                ->map(function ($subcat) {
                    return [
                        'subcategory-id' => $subcat->id,
                        'subcategory Name' => $subcat->name,
                        'description' => $subcat->description,
                        'image' => $subcat->imageurl
                            ? asset('storage/' . $subcat->imageurl)
                            : null,
                        //'parent_category' => optional($subcat->category)->name ?? 'Unknown',
                    ];
                });

            return [
                'id' => $category->id,
                'code' => $category->code,
                'name' => $category->name,
                'description' => $category->description,
                'image' => $category->imageurl
                    ? asset('storage/' . $category->imageurl)
                    : null,
               // 'sub_category_name' => optional($category->category)->name ?? null, // If this is a subcategory
                'subcategories' => $subcategories, // List of subcategories if this is a parent
            ];
        });
     if ($categories->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No active categories found.'
        ]);
    }
    return response()->json([
        'status' => true,
        'data' => $categories,
    ]);
}*/



public function getSubCategories($catid)
{
    // Find all categories where subcat_id = $catid and active = true (i.e. subcategories of $catid)
    $subcategories = Category::where('active', true)
        ->where('subcat_id', $catid)
        ->with('category') // eager load parent category (the category with id = $catid)
        ->get();

    if ($subcategories->isEmpty()) {
        return response()->json([
            'success' => false,
            'error' => 'No active subcategories found for category id ' . $catid,
        ], 200);
    }

    $data = $subcategories->map(function ($cat) {
        return [
            'id' => $cat->id,
            'category_name' => $cat->name,
             'description' => $cat->description,
            'sub_category_name' => $cat->category->name ?? 'Unknown category',
                'description' => $category->description,
       'imageurl' => $category->imageurl
    ? asset('storage/' . $category->imageurl)
    : null,
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $data,
    ],200);
}

/* public function getDetails(Request $request)
{
     $categoryId = $request->input('id'); 
    $category = Category::find($categoryId);

    if (!$category) {
        return response()->json(['status' => false,'message' => 'Category not found'], 404);
    }

    if ($category->subcat_id === null) {
        // Main category – get subcategories
        $subcategories = Category::where('id', $category->subcat_id)
            ->get(['id', 'name']);

        $courses = CourseCategory::where('category_id', $category->id)
            ->get()
            ->map(function ($course) {
               $mediaFiles = $course->coursecategorydetailes ? $course->coursecategorydetailes->flatMap(function ($detail) {
            return explode(',', $detail->mediafile);
        })->map(function ($mediaFile) {
            return asset('storage/' . trim($mediaFile));
        })->toArray() : [];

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
                    'course id' => $course->id,
                    'course Name' => $course->course_name,
                    'category id' => $course->category_id,
                    'category Name' => optional($course->category)->name,
                     'subcategory id' => $course->subcat_id,
                    'subcategory Name' => optional($course->subcategory)->name,
                    'description' => strip_tags($course->course_description, '<br><br/>'),
                    'thumbnail' => $course->thumbnail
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
             'tags' => $tags,
             'mediafiles' => $mediaFiles,
                ];
            });

        return response()->json([
            'id' => $category->id,
            'category Name' => $category->name,
            'subcategories' => $subcategories,
            'courses' => $courses,
        ]);
    } else {
        $parentCategory = Category::find($category->subcat_id);

        $courses = CourseCategory::where('category_id', $category->id)
            ->get()
            ->map(function ($course) {
               $mediaFiles = $course->coursecategorydetailes ? $course->coursecategorydetailes->flatMap(function ($detail) {
            return explode(',', $detail->mediafile);
        })->map(function ($mediaFile) {
            return asset('storage/' . trim($mediaFile));
        })->toArray() : [];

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
                    'course id' => $course->id,
                    'course Name' => $course->course_name,
                    'category id' => $course->category_id,
                    'category Name' => optional($course->category)->name,
                    'subcategory id' => $course->subcat_id,
                    'subcategory Name' => optional($course->subcategory)->name,
                    'description' => strip_tags($course->course_description, '<br><br/>'),
                    'thumbnail' => $course->thumbnail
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
             'tags' => $tags,
               'mediafiles' => $mediaFiles,
                  
                ];
            });

        return response()->json([
          'status' =>true,
            'id' => $category->id,
            'categoryName' => $category->name,
            'subcategories' => $parentCategory ? [
                [
                    'sub-category id' => $parentCategory->id,
                    'sub-category name' => $parentCategory->name,
                ]
            ] : [],
            'courses' => $courses,
        ]);
    }
}*/
 /*public function getDetails(Request $request)
{
   
   $request->validate([
    'id' => 'required|integer'
], [
    'id.required' => 'The category_id field is required.',
    'id.integer' => 'The category_id must be an integer.',
]);
  
   $categoryId = $request->input('id');
$customerId = $request->user(); 
  
   $category = Category::find($categoryId);

    if (!$category) {
        return response()->json([
            'status' => false,
            'message' => 'Category not found'
        ], 404);
    }

    // Subcategories
    if ($category->subcat_id === null) {
        $subcategories = Category::where('active', true)
            ->where('subcat_id', $category->id)
            ->get()
            ->map(function ($subcat) {
                return [
                    'sub-category id' => $subcat->id,
                    'sub-category name' => $subcat->name,
                    'sub-category description' => $subcat->description,
                    'sub-category image' => $subcat->imageurl
                        ? asset('storage/' . $subcat->imageurl)
                        : null,
                ];
            });
    } else {
        $subcategories = [];
        $parentCategory = Category::find($category->subcat_id);
        if ($parentCategory) {
            $subcategories[] = [
                'sub-category id' => $parentCategory->id,
                'sub-category name' => $parentCategory->name,
                'sub-category description' => $parentCategory->description,
                'sub-category image' => $parentCategory->imageurl
                    ? asset('storage/' . $parentCategory->imageurl)
                    : null,
            ];
        }
    }
      
    // Courses under this category
    $courses = CourseCategory::where('category_id', $category->id)
        ->get()
        ->map(function ($course) use ($customerId) {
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

            // Course details
            $courseDetails = $course->coursecategorydetailes
                ? $course->coursecategorydetailes->map(function ($detail) {
                    return [
                        'mediafile' => $detail->mediafile
                            ? asset('storage/' . $detail->mediafile)
                            : null,
                        'description' => strip_tags($detail->description),
                        'image' => $detail->cd_thumbnail
                            ? asset('storage/' . $detail->cd_thumbnail)
                            : null,
                    ];
                })->toArray()
                : [];
          //payment status
          
              $enroll = \App\Models\CourseEnroll::where('course_id', $course->id)
    ->where('customer_id', $customerId)
    ->first();
         $freeOrPaid = $enroll->free_or_paid ?? null;
     
       // $isPurchased = $paymentStatus === 'paid' ? 1 : 0;
            // Total video duration
            $totalSeconds = $course->coursecategorydetailes
                ? $course->coursecategorydetailes->reduce(function ($carry, $detail) {
                    if (!$detail->total_time) return $carry;
                    [$h, $m, $s] = array_pad(explode(':', $detail->total_time), 3, 0);
                    return $carry + ($h * 3600) + ($m * 60) + $s;
                }, 0)
                : 0;

            $hours = floor($totalSeconds / 3600);
            $minutes = floor(($totalSeconds % 3600) / 60);
            $seconds = $totalSeconds % 60;
            $formattedTotalTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

            // Enrolled customers for this course
          /*  $enrolledCustomers = \App\Models\CourseEnroll::where('course_id', $course->id)
                ->with('customer')
                ->get()
                ->map(function ($enroll) {
                    return [
                        'customer_id' => $enroll->customer_id,
                        'customer_name' => optional($enroll->customer)->first_name,
                        'free_or_paid' => $enroll->free_or_paid,
                        'paid_date' => $enroll->paid_date,
                    ];
                });
          $isPurchased = \App\Models\CourseEnroll::where('course_id', $course->id)
    ->where('free_or_paid', 'paid')
    ->exists();

            return [
                'course id' => $course->id,
                'course Name' => $course->course_name,
                'category id' => $course->category_id,
                'category Name' => optional($course->category)->name,
                'subcategory id' => $course->subcat_id,
                'subcategory Name' => optional($course->subcategory)->name,
                'description' => strip_tags($course->course_description, '<br><br/>'),
                'thumbnail' => $course->thumbnail ? asset('storage/' . $course->thumbnail) : null,
                'promovideo' => $course->promovideo ? asset('storage/' . $course->promovideo) : null,
                'sessionno' => $course->sessionno,
                'price' => $course->price,
                'discount' => $course->discount,
                'tax' => $course->tax,
                'allowdrip' => $course->allowdrip,
                'freetrial' => $course->freetrial,
                'enablereview' => $course->enablereview,
                'diflevel' => $course->diflevel,
                'free_Or_Paid' => $freeOrPaid,
              // 'payment_status' = $isPurchased, 
                'tags' => $tags,
                'total_videos' => $course->coursecategorydetailes?->count() ?? 0,
                'total_duration' => $formattedTotalTime,
                
                'course_details' => $courseDetails,
              
                //'enrolled_customers' => $enrolledCustomers,
            ];
        });

    return response()->json([
        'status' => true,
        'id' => $category->id,
        'category Name' => $category->name,
        'category Description' => $category->description,
        'category Image' => $category->imageurl
            ? asset('storage/' . $category->imageurl)
            : null,
        'subcategories' => $subcategories,
        'courses' => $courses,
    ]);
}*/
  public function getDetails(Request $request)
{
    $request->validate([
        'id' => 'required|integer'
    ], [
        'id.required' => 'The category_id field is required.',
        'id.integer' => 'The category_id must be an integer.',
    ]);

    $categoryId = $request->input('id');
    $customerId = $request->user()?->id; 

    $category = Category::find($categoryId);

    if (!$category) {
        return response()->json([
            'status' => false,
            'message' => 'Category not found'
        ], 404);
    }

    // Subcategories
    if ($category->subcat_id === null) {
        $subcategories = Category::where('active', true)
            ->where('subcat_id', $category->id)
            ->get()
            ->map(function ($subcat) {
                return [
                    'sub-category id' => $subcat->id,
                    'sub-category name' => $subcat->name,
                    'sub-category description' => $subcat->description,
                    'sub-category image' => $subcat->imageurl ? asset('storage/' . $subcat->imageurl) : null,
                ];
            });
    } else {
        $subcategories = [];
        $parentCategory = Category::find($category->subcat_id);
        if ($parentCategory) {
            $subcategories[] = [
                'sub-category id' => $parentCategory->id,
                'sub-category name' => $parentCategory->name,
                'sub-category description' => $parentCategory->description,
                'sub-category image' => $parentCategory->imageurl ? asset('storage/' . $parentCategory->imageurl) : null,
            ];
        }
    }

    // Courses under this category
    $courses = CourseCategory::where('category_id', $category->id)
        ->get()
        ->map(function ($course) use ($customerId) {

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

            // Course details
            $courseDetails = $course->coursecategorydetailes
                ? $course->coursecategorydetailes->map(function ($detail) {
                    return [
                        'mediafile' => $detail->mediafile ? asset('storage/' . $detail->mediafile) : null,
                        'description' => strip_tags($detail->description),
                        'image' => $detail->cd_thumbnail ? asset('storage/' . $detail->cd_thumbnail) : null,
                    ];
                })->toArray()
                : [];

            // CourseEnroll check
            $enroll = \App\Models\CourseEnroll::where('course_id', $course->id)
                ->where('customer_id', $customerId)
                ->first();

            $freeOrPaid = $enroll?->free_or_paid ?? null;

            // Payment status check
            $paymentDetail = \App\Models\PaymentDetail::where('course_id', $course->id)
                ->where('customer_id', $customerId)
                ->latest()
                ->first();

            $paymentStatus = $paymentDetail?->status ?? null;

            // Total video duration
            $totalSeconds = $course->coursecategorydetailes
                ? $course->coursecategorydetailes->reduce(function ($carry, $detail) {
                    if (!$detail->total_time) return $carry;
                    [$h, $m, $s] = array_pad(explode(':', $detail->total_time), 3, 0);
                    return $carry + ($h * 3600) + ($m * 60) + $s;
                }, 0)
                : 0;

            $hours = floor($totalSeconds / 3600);
            $minutes = floor(($totalSeconds % 3600) / 60);
            $seconds = $totalSeconds % 60;
            $formattedTotalTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

            return [
                'course id' => $course->id,
                'course Name' => $course->course_name,
                'category id' => $course->category_id,
                'category Name' => optional($course->category)->name,
                'subcategory id' => $course->subcat_id,
                'subcategory Name' => optional($course->subcategory)->name,
                'description' => strip_tags($course->course_description, '<br><br/>'),
                'thumbnail' => $course->thumbnail ? asset('storage/' . $course->thumbnail) : null,
                'promovideo' => $course->promovideo ? asset('storage/' . $course->promovideo) : null,
                'sessionno' => $course->sessionno,
                'price' => $course->price,
                'discount' => $course->discount,
                'tax' => $course->tax,
                'allowdrip' => $course->allowdrip,
                'freetrial' => $course->freetrial,
                'enablereview' => $course->enablereview,
                'diflevel' => $course->diflevel,
                'free_or_paid' => $freeOrPaid,
                'payment_status' => $paymentStatus,
                'tags' => $tags,
                'total_videos' => $course->coursecategorydetailes?->count() ?? 0,
                'total_duration' => $formattedTotalTime,
                'course_details' => $courseDetails,
            ];
        });

    return response()->json([
        'status' => true,
        'id' => $category->id,
        'category Name' => $category->name,
        'category Description' => $category->description,
        'category Image' => $category->imageurl ? asset('storage/' . $category->imageurl) : null,
        'subcategories' => $subcategories,
        'courses' => $courses,
    ]);
}


   }

