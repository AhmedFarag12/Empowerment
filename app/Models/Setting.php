<?php

namespace App\Models;

use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Astrotomic\Translatable\Translatable;
use Illuminate\Http\UploadedFile;




class Setting extends Model
{
    use HasFactory, FileUpload, Translatable;

    public $table = 'settings';
    public $translatedAttributes =  ['footer_description'];

    public $fillable = [
        'app_name',
        'logo',
        'footer_logo',
        'location',
        'footer_description'
    ];

    protected $casts = [
        'id' => 'integer',
        'app_name' => 'string',
        'logo' => 'string',
        'footer_logo' => 'string',
        'location' => 'string',
        'footer_description' => 'string',
    ];
    // protected $appends  = ['logo_public'];

    static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang) {
            $rules[$lang . '.footer_description'] = 'required|string|min:5';
        }
        $rules['app_name']      = 'required|string';
        $rules['logo']          = 'sometimes|image|mimes:jpg,jpeg,png';
        $rules['footer_logo']   = 'sometimes|image|mimes:jpg,jpeg,png';
        $rules['location']      = 'required|string|min:5';
        return $rules;
    }

    public function setLogoAttribute($file)
    {
        if ($file instanceof UploadedFile) {
            if (isset($this->attributes['logo'])) {
                $this->removeImage($this->attributes['logo'], 'uploads/settings/');
            }
            $fileName = time() . '.1.' . $file->getClientOriginalExtension();
            $this->attributes['logo'] = $this->uploadImage($file, $fileName, 'uploads/settings');
        } elseif (is_string($file)) {
            $this->attributes['logo'] = $file; // Assume it's already a file path
        }
    }
    public function getLogoAttribute()
    {
        return asset('uploads/settings/' . $this->attributes['logo']);
    }



    public function setFooterLogoAttribute($file)
    {
        if ($file instanceof UploadedFile) {
            if (isset($this->attributes['footer_logo'])) {
                $this->removeImage($this->attributes['footer_logo'], 'uploads/settings/');
            }
            $fileName = time() . '.2.' . $file->getClientOriginalExtension();
            $this->attributes['footer_logo'] = $this->uploadImage($file, $fileName, 'uploads/settings');
        } elseif (is_string($file)) {
            $this->attributes['footer_logo'] = $file; // Assume it's already a file path
        }
    }
    public function getFooterLogoAttribute()
    {
        return asset('uploads/settings/' . $this->attributes['footer_logo']);
    }

    public function getManagerImageAttribute()
    {
        return asset('uploads/settings/' . $this->attributes['manager_image']);
    }




     // public function getLogoPublicAttribute()
    // {
    //     return asset('uploads/settings/' . $this->attributes['logo']);
    // }





}
