<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function getBanners()
    { 

         $banners = Banner::where('active', true)->get()->map(function ($banner) {
         return [
          'id' => $banner->id,
          'name' => $banner->banner_name,
          'image' => $banner->image ? asset("storage/{$banner->image}") : null,
          'short name' => $banner->short_name,
          'category name' => $banner->category->name,
          
       ];
      
      });
    return response()->json([
        'success' => true,
        'data' => $banners,
        
    ]);
        
    }


}
