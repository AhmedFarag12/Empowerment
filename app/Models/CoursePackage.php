<?php

namespace App\Models;

use App\Models\Course;
use App\Models\Package;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CoursePackage extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $table = 'course_package';
    protected $fillable = [
        'course_id',
        'package_id',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

}
