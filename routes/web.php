<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Auth\ForgotPassword;
use App\Http\Livewire\Auth\ResetPassword;
use App\Http\Livewire\Auth\SignUp;
use App\Http\Livewire\Auth\Login;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\LaravelExamples\UserProfile;
use App\Http\Livewire\LaravelExamples\UserManagement;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApplicationVersionController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BrowseApplicationController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Mail;
Route::get('/', fn() => redirect('/login'));


// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/sign-up', SignUp::class)->name('sign-up');
    Route::get('/login', Login::class)->name('login');
    // Reset Password Routes
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

// Debug route for storage access (temporary)
Route::get('/debug-storage', function () {
    $exists = Storage::disk('public')->exists('debug.txt');

    if (!$exists) {
        Storage::disk('public')->put('debug.txt', 'Symlink works!');
    }

    return [
        'exists' => Storage::disk('public')->exists('debug.txt'),
        'storage_path' => storage_path('app/public/debug.txt'),
        'public_url' => url(Storage::url('debug.txt')),
        'symlink_target' => readlink(public_path('storage')),
        'is_link' => is_link(public_path('storage')),
    ];
});
Route::get('/php-upload-limits', function () {
    return [
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
        'memory_limit' => ini_get('memory_limit'),
    ];
});
Route::get('/debug-webgl', function (Request $request) {
    $relativePath = $request->get('path', 'application-webgl/unzipped/test/index.html');
    $fullPath = storage_path('app/public/' . $relativePath);
    $publicUrl = url('storage/' . $relativePath);

    return [
        'input_path' => $relativePath,
        'exists' => File::exists($fullPath),
        'full_path' => $fullPath,
        'public_url' => $publicUrl,
        'symlink_target' => readlink(public_path('storage')),
        'is_symlink' => is_link(public_path('storage')),
    ];
});
Route::get('/debug-zip-upload', function () {
    $testPath = storage_path('app/public/application-webgl/unzipped/debug-manual');
    $testFile = $testPath . '/index.html';

    if (!file_exists($testPath)) {
        mkdir($testPath, 0775, true);
        file_put_contents($testFile, '<h1>WebGL Debug Success</h1>');
    }

    return [
        'created' => file_exists($testFile),
        'path' => $testFile,
        'url' => url('storage/application-webgl/unzipped/debug-manual/index.html'),
        'can_write' => is_writable($testPath),
    ];
});

Route::get('/upload-form', function () {
    $csrf = csrf_field(); // Add CSRF token

    return <<<HTML
    <form method="POST" action="/upload-test-zip" enctype="multipart/form-data">
        {$csrf}
        <input type="file" name="zip" accept=".zip" required />
        <button type="submit">Upload ZIP</button>
    </form>
HTML;
});

Route::post('/upload-test-zip', function (Request $request) {
    if ($request->hasFile('zip')) {
        $request->file('zip')->move(public_path(), 'test.zip'); // ⬅️ CHANGE TO public/
        return "✅ Uploaded to: public/test.zip";
    }

    return "❌ No file uploaded";
});
Route::get('/debug-test-unzip', function () {
    $zip = new ZipArchive;
    $zipPath = public_path('test.zip');
    $extractPath = public_path('unzip-test');

    if (!file_exists($zipPath)) {
        return '❌ No test.zip found at ' . $zipPath;
    }

    $res = $zip->open($zipPath);
    if ($res === TRUE) {
        $zip->extractTo($extractPath);
        $zip->close();
        return '✅ Extracted successfully to: ' . $extractPath;
    } else {
        return "❌ Failed to open zip. Code: $res";
    }
});

Route::get('/debug-log-test', function () {
    logger("✅ Extracted: YES");
    return ['logged' => true];
});
Route::get('/debug-laravel-log', function () {
    $logPath = storage_path('logs/laravel.log');

    if (!file_exists($logPath)) {
        return ['log' => 'No log file found.'];
    }

    return response()->file($logPath);
});
Route::get('/debug-log-clear', function () {
    file_put_contents(storage_path('logs/laravel.log'), '');
    return ['status' => 'Laravel log cleared.'];
});

Route::get('/test-email', function () {
    Mail::raw('This is a test email from ARSTS using Brevo SMTP.', function ($message) {
        $message->to('aiman.eduprogram@gmail.com')
                ->subject('🚀 Brevo Test Email from ARSTS');
    });

    return 'Email sent (if no error appeared)';
});


// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::resource('user', UserController::class);
    Route::resource('application', ApplicationController::class);
    Route::get('/application/{application}/versions', [ApplicationVersionController::class, 'index'])
        ->name('application.versions');
    Route::resource('course', CourseController::class)->only(['index']);
    Route::get('/applications/browse', [BrowseApplicationController::class, 'index'])
        ->name('applications.browse');
    Route::get('/application/{application}/versions/view', \App\Http\Livewire\Application\ViewVersions::class)
        ->name('application.versions.view');
    Route::get('/courses/{course}/apps', \App\Http\Livewire\Course\ViewCourseApps::class)->name('course.apps');
    Route::get('/my-course-apps', \App\Http\Livewire\Application\MyCourseApps::class)
        ->name('my-course-apps');
    Route::get('/applications/{application}/preview', [\App\Http\Controllers\ApplicationController::class, 'preview'])->name('applications.preview');
    Route::get('/version/{version}/preview360', [ApplicationController::class, 'preview360Version'])
        ->name('versions.preview360');
    Route::get('/courses/{course}/contents', \App\Http\Livewire\Course\ContentList::class)
        ->name('course.contents');
    Route::get('/notifications', \App\Http\Livewire\Notification\NotificationList::class)
        ->name('notifications');
});

