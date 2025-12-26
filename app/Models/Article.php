<?php

namespace App\Models;
use App\Models\Keyword;
use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Article extends Model
{
    use Translatable , FileUpload;

    public $table                   = 'articles';
    public $fillable                = [ 'category_article_id' , 'title' , 'description' ,'image'];
    public $translatedAttributes    = [ 'title' , 'description'  ];

    protected $casts = [
        'id'                => 'integer',
        'category_article'  => 'integer'
    ];
    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title']         = 'required|string|min:5';
                $rules[$lang . '.description']   = 'nullable|string|min:5';
            }
            $rules['category_article_id']        = 'required|exists:category_articles,id';
            $rules['image']                      = 'nullable|image|mimes:jpg,jpeg,png';
        return $rules;
    }

    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/articles/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/articles/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/articles/' . $this->attributes['image']);
        } else {
            return asset('assets/media/avatars/blank.png');
        }
    }
    public function categoryArticle()
    {
        return $this->belongsTo(CategoryArticle::class, 'category_article_id', 'id');
    }

    public function keywords()
    {
        return $this->hasMany(Keyword::class, 'article_id');
    }
}
