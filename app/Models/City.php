<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


class City extends Model
{
    use HasFactory, Translatable;

    public $translatedAttributes = ['title'];
    public $table = 'cities';

    protected $fillable = [
        'title',
        'country_id',
    ];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
        }
        $rules['country_id'] = 'required|exists:countries,id';

        return $rules;
    }



    public function country()
    {
        return $this->belongsTo(Country::class , 'country_id' ,'id');
    }


}
