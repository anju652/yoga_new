<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail; 

class Customer extends Authenticatable implements MustVerifyEmail
{
   
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'image',
        'email',
        'address',
        'height',
        'weight',
        'country',
        'city',
        'zip',
        'house_no',
        'apartment_no',
        'app_language',
        'email_verified_at',
        'otp',
        'password',
        'remember_token',
        'cm_firebase_token',
        'is_active',
        'login_medium',
        'social_id',
        'is_phone_verified',
        'temporary_token',
        'is_email_verified',
        'login_hit_count',
        'is_temp_blocked',
        'temp_block_time',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
   protected $guard = 'customer';

    

public function courses()
  {
      return $this->belongsToMany(CourseCategory::class,'course_enrolls',
        'customer_id',
        'course_id');
  }
  protected $hidden = ['password'];
}
