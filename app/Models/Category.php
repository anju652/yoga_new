<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Banner;


class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'imageurl',
        'code',
     ];

     public function banner()
     {
        return $this->hasOne(Banner::class);
     }
     public function category()
    {
        return $this->belongsTo(Category::class,'subcat_id')->withDefault([
        'name' => 'Unknown category']);
    }
     public function user()
    {
        return $this->belongsTo(User::class,'created_id');
    }
  
    protected static function booted()
    {
        static::creating(function ($voucher) {
            $voucher->code = bin2hex(random_bytes(8)); // 16-character random hex code
        });
    }
}
