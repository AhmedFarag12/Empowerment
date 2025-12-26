<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Traits\FileUpload;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Astrotomic\Translatable\Translatable;



class Fact extends Model
{
    use HasFactory , FileUpload , Translatable;

    public $translatedAttributes = ['title'];

    protected $fillable = [
        'title',
        'number',
        'image',
    ];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
        }

        $rules['image'] = 'image|mimes:jpg,jpeg,png|';
        $rules['number'] = 'required|numeric|min:0';

        return $rules;
    }

    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/facts/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/facts/');
        }
    }
    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/facts/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/facts/');
            }
        });
    }

}
