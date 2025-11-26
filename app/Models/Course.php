<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\CourseApplication;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'thumbnail_path',
        'lecturer_id',
    ];

    // Course belongs to a Lecturer (User)
    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    // Course has many linked applications (via course_applications)
    public function linkedApplications()
    {
        return $this->hasMany(CourseApplication::class);
    }
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments', 'course_id', 'student_id');
    }
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    public function contents()
    {
        return $this->hasMany(Content::class);
    }
    public function applications()
    {
        return $this->belongsToMany(Application::class, 'course_applications', 'course_id', 'application_id');
    }
}
