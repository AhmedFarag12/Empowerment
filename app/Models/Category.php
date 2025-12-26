<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\FileUploadTrait;
use App\Http\Traits\FileUpload;
use Astrotomic\Translatable\Translatable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Category extends Model
{
    use Translatable , FileUpload , HasFactory;
    public $table                   = 'categories';
    public $fillable                = [ 'image'  , 'title'];
    public $translatedAttributes    = ['title'];


    protected $casts = [
        'id'        => 'integer',
        'image'     => 'string'
    ];

    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title'] = 'required|string|min:5';
            }
        $rules['image'] = 'required|image|mimes:jpg,jpeg,png';
        return $rules;
    }

    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/categories/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/categories/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/categories/' . $this->attributes['image']);
        } else {
            return asset('assets/media/avatars/blank.png');
        }
    }


    public static  function boot()
    {
        parent::boot();
        static::deleted(function ($model) {
            if (!empty($model->image)) {
                $file = explode('/', $model->image);
                $fileName = end($file);
                $model->removeImage($fileName, 'uploads/categories/');
            }


        });
    }
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
    public function researches()
    {
        return $this->hasMany(Research::class);
    }

}
