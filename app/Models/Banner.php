<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
       
        'banner_name',
        'short_name',
        'section',
    ];
    public function category()
     {
        return $this->belongsTo(Category::class)->withDefault([
        'name' => 'Unknown category']);
     }
}
