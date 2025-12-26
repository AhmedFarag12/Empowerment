<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;


class Keyword extends Model
{
    use HasFactory , Translatable;
    protected $table                = 'keywords';
    protected $fillable             = ['course_id', 'keyword'];
    public $translatedAttributes    = [ 'keyword' ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function research()
    {
        return $this->belongsTo(Research::class);
    }
}
