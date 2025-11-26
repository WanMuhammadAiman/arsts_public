<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\ApplicationVersion;

class Application extends Model
{
    use HasFactory;

    // Field yang boleh diisi (mass assignable)
    protected $fillable = [
        'name',
        'description',
        'thumbnail_path',
        'webgl_path',
        'created_by',
    ];

    // Relationship: siapa cipta app ni
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relationship: satu aplikasi ada banyak version
    public function versions()
    {
        return $this->hasMany(ApplicationVersion::class);
    }
}
