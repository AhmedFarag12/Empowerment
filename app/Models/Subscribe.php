<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscribe extends Model
{
    use HasFactory;
    protected $table        = 'subscribes';
    protected $fillable     = ['client_id' , 'course_id' ,'package_id'];
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }
    public function research()
    {
        return $this->belongsTo(Research::class, 'research_id');
    }
}
