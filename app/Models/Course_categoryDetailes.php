<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course_categoryDetailes extends Model
{
    protected $fillable = [
    'course_id',
    'mediafile',
    'cd_thumbnail',
    'sorting_order',
    'allowdownload',
      'description',
];
    public function coursecategory()
{
    return $this->belongsTo(CourseCategory::class);
}
public function user()
{
    return $this->belongsTo(User::class,'created_id');
}

public function updater()
{
    return $this->belongsTo(User::class,'updated_id');
}
protected $table = 'course_category_detailes';
}
