<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Offer;
use App\Models\Keyword;
use App\Models\Package;
use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Course extends Model
{
    use Translatable, FileUpload, HasFactory;
    public $table                = 'courses';
    protected $fillable = [
        'title',
        'description',
        'will_learn',
        'image',
        'before_price',
        'after_price',
        'free_video',
        'category_id',
        'average_rate',
        'hours',
        'type',
        'type_language',
        'date',
        'expire_date',
        'address',
        'place',
        'count',
        'requirements',
    ];
    public $translatedAttributes = ['title', 'description', 'will_learn' , 'requirements'];

    protected $casts = [
        'image'         => 'string',
        'price'         => 'double',
        'free_video'    => 'string',
        'category_id'   => 'integer'
    ];

    protected $appends = ['count_reviews', 'new_price', 'progress'];
     protected $hidden  =  ['count'];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
            $rules[$locale . '.description'] = 'required|string|min:5';
            $rules[$locale . '.will_learn'] = 'required|string|min:5';
            $rules[$locale . '.requirements'] = 'required|string|min:5';


        }

        $rules['image'] = 'image|mimes:jpg,jpeg,png|';
        $rules['free_video'] = 'required|mimetypes:video/mp4,video/x-msvideo,video/quicktime|max:51200';
        $rules['category_id'] = 'required';
        $rules['after_price'] = 'required|numeric|lt:before_price';
        $rules['before_price'] = 'required|numeric|gt:after_price';
        $rules['type'] = 'required|in:onLine,ofLine,Zoom';
        $rules['type_language'] = 'required|in:English,Arabic';
        $rules['date'] = 'required';
        $rules['expire_date'] = 'required|date|after_or_equal:today';
        // $rules['average_rate'] = 'required';
        $rules['hours'] = 'required';
        $rules['address'] = 'required_if:type,ofLine';
        $rules['place'] = 'required_if:type,ofLine';

        return $rules;
    }


    public function setImageAttribute($image)
    {
        if (!empty($image)) {
            if (isset($this->attributes['image'])) {
                $this->removeImage($this->attributes['image'], 'uploads/courses/');
            }
            $fileName = time() . '.2.' . $image->getClientOriginalExtension();
            $this->attributes['image'] = $this->uploadImage($image, $fileName, 'uploads/courses/');
        }
    }

    public function getImageAttribute()
    {
        if (!empty($this->attributes['image'])) {
            return asset('uploads/courses/' . $this->attributes['image']);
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
                $model->removeImage($fileName, 'uploads/courses/');
            }
        });
    }
       // Setter for free_video
    public function setFreeVideoAttribute($video)
    {
        if (is_string($video)) {
            $this->attributes['free_video'] = $video;
        } else {
            $fileName = time() . '.' . $video->getClientOriginalExtension();
            $this->attributes['free_video'] = $this->uploadImage($video, $fileName, 'uploads/courses/');
        }
    }

    // Getter for free_video
    public function getFreeVideoAttribute()
    {
        return isset($this->attributes['free_video']) ? asset('uploads/courses/' .
                    $this->attributes['free_video']) : asset('default_video.png');
    }

    public function getProgressAttribute()
    {
        if (auth()->guard('client')->check()) {
            $totalLectures = $this->lessons()->withCount('lectures')->get()->sum('lectures_count');
            if ($totalLectures > 0) {
                $client = auth()->guard('client')->user();
                $startedLecturesCount = $client->lectures()->whereIn('lesson_id', $this->lessons()->pluck('id'))->count();
                if ( $startedLecturesCount > 0)  {
                    return round(   $startedLecturesCount / $totalLectures * 100   );
                }
                return 0;
            }
            return 0;
        }
        return 0;
    }

    public function category()
    {
        return $this->belongsTo( Category::class );
    }


    public function lessons()
    {
        return $this->hasMany( Lesson::class );
    }

    public function lectures()
    {
        return $this->hasMany( Lecture::class );
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'course_package');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class, 'course_id');
    }


    public function clients()
    {
        return $this->belongsToMany(Client::class, 'subscribes', 'course_id', 'client_id')
                    ->withTimestamps();
    }
    public function offers()
    {
        return $this->hasMany(Offer::class, 'course_id');
    }


    public function keywords()
    {
        return $this->hasMany(Keyword::class);
    }


    public function getNewPriceAttribute()
    {
        $offer = $this->offers()->where('expire_date', '>=', now() )->first();
        return $offer ? $offer->new_price : null;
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


    public function setDateAttribute($date)
    {
        if ($date) {
            $this->attributes['date'] = Carbon::createFromFormat('Y-m-d', $date)->format('Y-m-d');
        } else {
            $this->attributes['date'] = null;
        }
    }

    public function getDateAttribute($date)
    {
        return $date ? Carbon::parse($date)->format('Y-m-d') : null;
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
