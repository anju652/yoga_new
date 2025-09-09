<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Banner;
use App\Models\CourseCategory;
use App\Models\Category;
use App\Models\Course_categoryDetailes;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\UserController;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
Route::get('/', function () {
    return view('welcome');
});



Route::get('private/{filename}', function ($filename) {
   
 /*  if (!Auth::guard('customer')->check()) {

     abort(403, 'Unauthorized access. Please log in.') ;
    }*/


    // ✅ Path to private file
  /*  $path = storage_path('app/private/' .$filename);

    if (!file_exists($path)) {
        abort(404, 'File not found.');
    }
  $size = File::size($path);
    $mime = File::mimeType($path);
    $start = 0;
    $end = $size - 1;
    $status = 200;
    $headers = [
        'Content-Type' => $mime,
        'Accept-Ranges' => 'bytes',
        'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
    ];

    if ($request->headers->has('Range')) {
        preg_match('/bytes=(\d+)-(\d*)/', $request->header('Range'), $matches);
        $start = intval($matches[1]);
        $end = isset($matches[2]) && $matches[2] !== '' ? intval($matches[2]) : $end;
        $end = min($end, $size - 1);
        $length = $end - $start + 1;
        $status = 206;

        $headers['Content-Range'] = "bytes $start-$end/$size";
        $headers['Content-Length'] = $length;
    } else {
        $length = $size;
        $headers['Content-Length'] = $length;
    }

    return response()->stream(function () use ($path, $start, $length) {
        $handle = fopen($path, 'rb');
        fseek($handle, $start);
        $bytesSent = 0;
        $buffer = 8192;

        while (!feof($handle) && $bytesSent < $length) {
            $read = fread($handle, min($buffer, $length - $bytesSent));
            echo $read;
            flush();
            $bytesSent += strlen($read);
        }

        fclose($handle);
    }, $status, $headers);*/
  return Response::file($path, [
        'Content-Type' => File::mimeType($path),
        'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
    ]);
})->where('filename', '.*')->name('private.files');

