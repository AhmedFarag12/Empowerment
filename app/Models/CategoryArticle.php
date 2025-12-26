<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryArticle extends Model
{
    use Translatable , HasFactory;
    public $table                   = 'category_articles';
    public $fillable                = [ 'title' , 'description'  ];
    public $translatedAttributes    = [ 'title' , 'description'  ];

    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title']         = 'required|string|min:5';
                $rules[$lang . '.description']   = 'nullable|string|min:5';
            }
        return $rules;
    }


    public function articles()
    {
        return $this->hasMany(Article::class, 'category_article_id', 'id');
    }


}
