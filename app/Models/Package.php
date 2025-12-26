<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Course;
use App\Models\PackageReview;
use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;




class Package extends Model
{
    use HasFactory , Translatable ,FileUpload;

    protected $table = 'packages';
    public $translatedAttributes = ['title' , 'description'];
    public $fillable = [ 'id','image','before_price','after_price','status' , 'title', 'description' , 'expire_date' ];
    protected $casts = [
        'id'     => 'integer',
        'image'  => 'string',
        'price'  => 'string',
        'status' => 'string'
    ];

    protected $appends = [
        'status_string',
        'count_reviews' ,
         'new_price',
    ];
    protected $hidden  =  [ 'count' ];

    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title']             = 'required|string|min:5';
                $rules[$lang . '.description']      = 'required|string|min:5';
            }
            $rules['image']               = 'required|image|mimes:jpg,jpeg,png';
            $rules['after_price'] = 'required|numeric|lt:before_price';
            $rules['before_price'] = 'required|numeric|gt:after_price';
            $rules['expire_date'] = 'required|date|after_or_equal:today';
            // $rules['status']        = 'required|in:0,1';
        return $rules;
    }
    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/packages/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/packages/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/packages/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/packages/');
            }


        });
    }

    public function getStatusStringAttribute()
    {
        return $this->status == 1 ? __('lang.active') : __('lang.inactive');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_package');
    }



    public function clients()
    {
        return $this->belongsToMany(Client::class, 'package_clients' );
    }

    public function reviews(): HasMany
    {
        return $this->hasMany( PackageReview::class, 'package_id' );
    }
    public function offers()
    {
        return $this->hasMany( Offer::class , 'package_id' );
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

    public function getNewPriceAttribute()
    {
        $offer = $this->offers()->where('expire_date', '>=', now() )->first();
        return $offer ? $offer->new_price : null;
    }


    public function setexpireDateAttribute($date)
    {
        if ($date) {
            $this->attributes['expire_date'] = Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d');
        } else {
            $this->attributes['expire_date'] = null;
        }
    }

    public function getexpireDateAttribute($date)
    {
        return $date ? Carbon::parse($date)->format('Y-m-d') : null;
    }


}
