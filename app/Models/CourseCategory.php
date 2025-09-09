<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Tags\HasTags;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\File;

class CourseCategory extends Model implements HasMedia
{
   use HasTags, InteractsWithMedia;
 
protected $fillable = [
        
        'promovedio',
        'course_name',
        'thumbnail',
        'allowdrip',
        'sessionno',
        'price',
        'discount',
        'tax',
        'freetrial',
        'enablereview',
        'tags',
        'diflevel',
        'created_id',
        'updated_id',
        'category_id',
        'subcat_id',
    ];
  protected $casts = [
    'tags' => 'array',
];

    public function coursecategorydetailes()
{
    return $this->hasMany(Course_categoryDetailes::class,'course_id');
}

public function customers()
{
    return $this->belongsToMany(Customer::class,'course_enrolls','course_id',
        'customer_id'
        );
}
 public function courseenrolls()
{
    return $this->hasMany(CourseEnroll::class, 'course_id');
}
  public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}

public function subcategory()
{
    return $this->belongsTo(Category::class, 'subcat_id');
}
}
