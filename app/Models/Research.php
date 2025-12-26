<?php

namespace App\Models;

use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Research extends Model
{
    use HasFactory, FileUpload, Translatable;

    public $table   = 'researches';
    protected $fillable = [
        'title',
        'description',
        'image',
        'file',
        'rate',
        'count_rating',
        'category_research_id',
        'is_downloaded',
        'before_price',
        'after_price',
        'is_free',
    ];

    public $translatedAttributes = ['title', 'description'];

    protected $casts = [
        'rate' => 'double',
        'count_rating' => 'integer',
        'before_price' => 'double',
        'after_price' => 'double',
        'is_downloaded' => 'boolean',
        'is_free' => 'boolean',
    ];

    protected $appends = ['new_price', 'is_free'];
    protected $hidden  =  ['count'];


    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
            $rules[$locale . '.description'] = 'required|string|min:5';
        }

        $rules['image'] = 'image|mimes:jpg,jpeg,png|';
        $rules['file'] = 'mimes:pdf,doc,docx|file|';
        $rules['category_research_id'] = 'required|exists:category_researches,id';
        // Conditional validation for pricing
        $rules['before_price'] = [
            'nullable',
            'numeric',
            function ($attribute, $value, $fail) {
                if (!request()->has('is_free') && empty($value)) {
                    $fail(__('lang.before_price_required'));
                }
            }
        ];

        $rules['after_price'] = [
            'nullable',
            'numeric',
            function ($attribute, $value, $fail) {
                if (!request()->has('is_free') && empty($value)) {
                    $fail(__('lang.after_price_required'));
                }
            }
        ];



        $rules['rate'] = '';
        $rules['count_rating'] = '';
        return $rules;
    }


    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/reaserches/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/reaserches/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/reaserches/' . $this->attributes['image']);
        } else {
            return asset('assets/media/avatars/blank.png');
        }
    }



    public function setFileAttribute($file)
    {
        if (is_string($file)) {
            $this->attributes['file'] = $file;
        } else {
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $this->attributes['file'] = $this->uploadImage($file, $fileName, 'uploads/reaserches/files/');
        }
    }

    public function getFileAttribute()
    {
        return isset($this->attributes['file']) ? asset('uploads/reaserches/files/' .
            $this->attributes['file']) : null;
    }


    public static  function boot()
    {
        parent::boot();
        static::deleted(function ($model) {
            if (!empty($model->image)) {
                $file = explode('/', $model->image);
                $fileName = end($file);
                $model->removeImage($fileName, 'uploads/reaserches/');
            }
        });
    }
    public function getIsFreeAttribute()
    {
        return empty($this->before_price) && empty($this->after_price);
    }

    public function getNewPriceAttribute()
    {
        $offer = $this->offers()->where('expire_date', '>=', now())->first();
        return $offer ? $offer->new_price : null;
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ResearchReview::class, 'research_id');
    }


    public function getAverageRateAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getCountAttribute()
    {
        return $this->reviews()->count();
    }

    public function getCountReviewsAttribute()
    {
        return $this->reviews()->count();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function categoryResearch()
    {
        return $this->belongsTo(CategoryResearch::class, 'category_research_id');
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'subscribes', 'research_id', 'client_id')
            ->withTimestamps();
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'research_id');
    }

}
