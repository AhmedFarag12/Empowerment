<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\FileUpload;
use Astrotomic\Translatable\Translatable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Lecture extends Model
{
    use Translatable , FileUpload;
    public $table                   = 'lectures';
    public $fillable                = [ 'course_id' , 'lesson_id','video' , 'title',
                                        'duration', 'password',  'meeting_id',
                                        'admin_link' , 'student_link' , 'start_time','type' , 'file' ];
    public $translatedAttributes    = ['title' ];
    public $appends                 = ['completed'];

    protected $casts = [
        'id'        => 'integer',
        'course_id' => 'integer',
        'video'     => 'string',
        'duration' => 'integer',
    ];
    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title'] = 'required|string|min:5';
            }
                // $rules['video']         = 'required|image|mimes:mp4';
                $rules['video']         = 'nullable|mimetypes:video/mp4,video/x-msvideo,video/quicktime|max:20480';
                $rules['course_id']     = 'required';
                $rules['lesson_id']     = 'required';
                $rules['type']          = 'required|in:video,zoom,offline';
                $rules['password']      = 'nullable|string|min:8';
                $rules['meeting_id']    = 'nullable|string|min:8';
                $rules['duration']      = 'nullable|numeric';
                $rules['admin_link']    = 'nullable|url';
                $rules['student_link']  = 'nullable|url';
                $rules['start_time']    = 'nullable';
                $rules['file'] = 'nullable|mimes:pdf,doc,docx|';

        return $rules;
    }

    public function setVideoAttribute($video)
    {
        $fileName = time() . '.' . $video->getClientOriginalExtension();
        $this->attributes['video'] = $this->uploadImage($video, $fileName, 'uploads/lectures/');
    }

    public function getVideoAttribute()
    {
        return  isset($this->attributes['video']) ? asset('uploads/lectures/' . $this->attributes['video']) : NULL;
    }
    public function setFileAttribute($file)
    {
        if (is_string($file)) {
            $this->attributes['file'] = $file;
        } else {
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $this->attributes['file'] = $this->uploadImage($file, $fileName, 'uploads/lectures/files/');
        }
    }

    public function getFileAttribute()
    {
        return isset($this->attributes['file']) ? asset('uploads/lectures/files/' .
                $this->attributes['file']) : null;
    }

    public static  function boot()
    {
        parent::boot();
        static::deleted(function ($model) {
            if (!empty($model->image)) {
                $file = explode('/', $model->image);
                $fileName = end($file);
                $model->removeImage($fileName, 'uploads/lectures/');
            }


        });
    }


    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function documents()
    {
        return $this->hasMany( LectureDocument::class );
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_lectures', 'lecture_id', 'client_id')
                    ->withTimestamps();
    }


    public function getCompletedAttribute()
    {
        if (auth()->guard('client')->check()) {
            // التحقق من اكتمال المحاضرة من جدول `client_lectures`
            return $this->clients()->where('client_lectures.client_id',
             auth()->guard('client')->user()->id)->exists();
        }
        return false;
    }
}
