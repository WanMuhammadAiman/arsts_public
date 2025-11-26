<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Application;

class ApplicationVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'version',
        'changelog',
        'webgl_path',
        'video360_path',
        'type',
        'thumbnail_path',
        'additional_zip_path',
        'programmer_name',
        'programmer_email',
        'is_latest',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
    public function linkedCourses()
    {
        return $this->hasMany(\App\Models\CourseApplication::class, 'version_id')->with('course');
    }
}
