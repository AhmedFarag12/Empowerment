<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;



class Contact extends Model
{
    use HasFactory , Translatable;
    public $table                   = 'contacts';
    public $fillable                = ['phone', 'email', 'facebook',  'linkedin', 'x', 'instgram', 'address'];
    public $translatedAttributes    = ['address'];

    protected $casts = [
        'id'        => 'integer',
        'phone'     => 'string',
        'facebook'  => 'string',
        'linkedin'  => 'string',
        'x'         => 'string',
        'email'     =>'string',
        'instgram'  => 'string',
    ];

    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang) {
            $rules[$lang . '.address']         = 'required|string|min:5';
        }
        $rules['phone']                        = 'required|string';
        $rules['email']                        = 'required|string';
        $rules['facebook']                     = 'required|string';
        $rules['linkedin']                     = 'required|string';
        $rules['x']                            = 'required|string';
        $rules['instgram']                     = 'required|string';

        return $rules;
    }
}
