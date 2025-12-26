<?php

namespace App\Models;

use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Consultation extends Model
{
    use HasFactory, FileUpload, Translatable;

    protected $fillable = [
        'title',
        'description',
        'image',
        'before_price',
        'after_price',
        'category_consultation_id'
    ];
    public $translatedAttributes = ['title', 'description'];
    protected $hidden  =  ['count'];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
            $rules[$locale . '.description'] = 'required|string|min:5';
        }

        $rules['image'] = 'image|mimes:jpg,jpeg,png|';
        $rules['category_consultation_id'] = 'required|exists:category_consultations,id';
        $rules['after_price'] = 'required|numeric|lt:before_price';
        $rules['before_price'] = 'required|numeric|gt:after_price';
        // $rules['price'] = 'required|numeric|min:0';
        // $rules['time'] = 'required';
        // $rules['date'] = 'required';
        return $rules;
    }

    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/consultations/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/consultations/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/consultations/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/consultations/');
            }
        });
    }
    public function getNewPriceAttribute()
    {
        $offer = $this->offers()->where('expire_date', '>=', now())->first();
        return $offer ? $offer->new_price : null;
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ConsultationReview::class, 'consultation_id');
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

    public function categoryConsultation()
    {
        return $this->belongsTo(CategoryConsultation::class, 'category_consultation_id');
    }

    public function dates()
    {
        return $this->hasMany(ConsultationDate::class, 'consultation_id');
    }

    public function times()
    {
        return $this->hasManyThrough(ConsultationTime::class, ConsultationDate::class, 'consultation_id', 'consultation_date_id');
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'subscribes', 'consultation_id', 'client_id')
            ->withTimestamps();
    }
}
