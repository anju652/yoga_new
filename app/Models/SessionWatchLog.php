<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionWatchLog extends Model
{
   protected $fillable = [
    'customer_id', 'course_id', 'session_id',
    'watch_time', 'watched_at', 'is_completed'
];
   public function sessionDetail()
    {
        return $this->belongsTo(Course_categoryDetailes::class, 'session_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function course()
    {
        return $this->belongsTo(CourseCategory::class, 'course_id');
    }
}
