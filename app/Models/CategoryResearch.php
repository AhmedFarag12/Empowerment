<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Http\Traits\FileUpload;


class CategoryResearch extends Model
{
    use Translatable , FileUpload , HasFactory ;
    public $table                   = 'category_researches';
    public $fillable                = [ 'title' , 'description' , 'image' ];
    public $translatedAttributes    = [ 'title' , 'description'  ];

    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title']         = 'required|string|min:5';
                $rules[$lang . '.description']   = 'nullable|string|min:5';
            }
            $rules['image'] = 'required|image|mimes:jpg,jpeg,png';
        return $rules;
    }


    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/researches-categories/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/researches-categories/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/researches-categories/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/researches-categories/');
            }


        });
    }
    public function researches()
    {
        return $this->hasMany(Research::class);
    }

}
