<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class Country extends Model
{
    use HasFactory , Translatable;

    public $table                   = 'countries';
    public $fillable                = [ 'code' , 'title' ];
    public $translatedAttributes    = ['title' ];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string|min:3';
        }

        $rules['code'] = 'required|string|min:3';
        return $rules;
    }

    public function cities()
    {
        return $this->hasMany(City::class , 'country_id' , 'id');
    }
}
