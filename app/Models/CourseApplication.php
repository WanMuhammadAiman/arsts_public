<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Application;
use App\Models\ApplicationVersion;
use App\Models\User;
use App\Models\Course;

class CourseApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'application_id',
        'version_id',
        'linked_by',
        'linked_at',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function version()
    {
        return $this->belongsTo(ApplicationVersion::class, 'version_id');
    }

    public function linker()
    {
        return $this->belongsTo(User::class, 'linked_by');
    }
    public function applicationVersion()
    {
        return $this->belongsTo(ApplicationVersion::class, 'version_id');
    }
}
