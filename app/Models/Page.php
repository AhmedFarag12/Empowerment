<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Traits\FileUpload;


class Page extends Model
{
    use HasFactory, FileUpload, Translatable;

    protected $fillable = [
        'title',
        'content',
        'alt_image',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public $translatedAttributes = [
        'title',
        'content',
    ];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.content'] = 'required|string';
            $rules[$locale . '.meta_title'] = 'sometimes|';
            $rules[$locale . '.meta_description'] = 'sometimes|';
            $rules[$locale . '.meta_keywords'] = 'sometimes|';
        }

        // Change 'image' validation to 'alt_image'
        $rules['alt_image'] = 'sometimes|image|mimes:jpg,jpeg,png|max:2048';

        return $rules;
    }

    // Update image setter to handle 'alt_image'
    public function setAltImageAttribute($alt_image)
    {
        if (!empty($alt_image)) {
            if (isset($this->attributes['alt_image'])) {
                $this->removeImage($this->attributes['alt_image'], 'uploads/pages/');
            }
            $fileName = time() . '.' . $alt_image->getClientOriginalExtension();
            $this->attributes['alt_image'] = $this->uploadImage($alt_image, $fileName, 'uploads/pages/');
        }
    }

    public function getAltImageAttribute()
    {
        if (!empty($this->attributes['alt_image'])) {
            return asset('uploads/pages/' . $this->attributes['alt_image']);
        } else {
            return asset('assets/media/avatars/blank.png');
        }
    }

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($model) {
            if (!empty($model->alt_image)) {
                $file = explode('/', $model->alt_image);
                $fileName = end($file);
                $model->removeImage($fileName, 'uploads/pages/');
            }
        });
    }
}
