<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use Translatable , HasFactory;
    public $table                   = 'lessons';
    public $fillable                = ['course_id' , 'title' , 'short_description'];
    public $translatedAttributes    = ['title', 'short_description'];

    protected $casts = [
        'id'            => 'integer',
        'course_id'     => 'string'
    ];


    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title']                 = 'required|string|min:5';
                $rules[$lang . '.short_description']    = 'required|string|min:5';
            }
                $rules['course_id']   = 'required';
        return $rules;
    }

    public function course()
    {
        return $this->belongsTo( Course::class );
    }

    public function lectures()
    {
        return $this->hasMany( Lecture::class );
    }
    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_lessons', 'lesson_id', 'client_id');
    }




}
