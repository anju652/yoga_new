<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserWatchSummary extends Model
{
    protected $fillable = [
    'customer_id', 'total_watch_time',
    'last_watched_session_id', 'last_watched_at'
];
public function customer()
{
    return $this->belongsTo(User::class, 'customer_id');
}

public function lastWatchedSession()
{
    return $this->belongsTo(Course_categoryDetailes::class, 'last_watched_session_id');
}
}
