<?php

namespace App\Models;


use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class Section extends Model
{
    use HasFactory, FileUpload, Translatable;
    public $table   = 'sections';

    protected $fillable = [
        'title',
        'description',
        'image',
    ];

    public $translatedAttributes = ['title', 'description'];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
            $rules[$locale . '.description'] = 'required|string|min:5';
        }
        $rules['image'] = 'image|mimes:jpg,jpeg,png|';
        return $rules;
    }

    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/sections/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/sections/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/sections/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/sections/');
            }
        });
    }
}
