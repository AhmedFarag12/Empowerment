<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseReview extends Model
{
    use HasFactory;
    protected $table        = 'course_reviews';
    protected $fillable     = ['course_id', 'client_id', 'rating', 'review'];
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    // public function client()
    // {
    //     return $this->belongsTo(client::class);
    // }

    public function client()
{
    return $this->belongsTo(Client::class, 'client_id');
}
}
