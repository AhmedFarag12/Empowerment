<?php

namespace App\Models;

use App\Http\Traits\FileUpload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Client extends Authenticatable implements JWTSubject

{
    use HasFactory, FileUpload;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'image',
        'status',
        'fcm_token',
        'country_id',
        'city_id',
        'gender',
        'email_verified_at',
        'expire',
        'code',
        'provider',
    ];

    public static function rules()
    {
        return [
            'name' => 'required|string',
            'email' => 'required|email|unique:clients,email,',
            'password' => 'required|string|min:8',
            'confirm-password' => 'required_with:password|same:password',
            'phone' => 'required|string|min:11|max:11|regex:/^01[0125][0-9]{8}$/|unique:clients,phone,',
            'image' => 'sometimes|required|image|mimes:png,jpg,jpeg|max:2048',
            'status' => 'required|in:0,1',
            'country_id' => 'sometimes|exists:countries,id',
            'city_id' => 'sometimes|exists:cities,id',
            'gender' => 'sometimes|in:male,female',
        ];
    }

    // public static $rules = [
    //     'name' => 'required|string',
    //     'email' => 'required|email|unique:clients,email,',
    //     'password' => 'required|string|min:8',
    //     'confirm-password' => 'required_with:password|same:password',
    //     'phone' => 'required|string|min:11|max:11|regex:/^01[0125][0-9]{8}$/|unique:clients,phone,',
    //     'image' => 'sometimes|required|image|mimes:png,jpg,jpeg|max:2048',
    //     'status' => 'required|in:0,1',
    // ];



    protected $appends = [
        'status_string',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function setImageAttribute($value)
    {
        $filename = time() . '.' . $value->getClientOriginalExtension();
        $this->attributes['image'] = $this->uploadImage($value, $filename, 'uploads/clients/');
    }


    public static  function boot()
    {
        parent::boot();
        static::deleted(function ($model) {
            if (!empty($model->image)) {
                $file = explode('/', $model->image);
                $fileName = end($file);
                $model->removeImage($fileName, 'uploads/clients/');
            }
        });
    }

    public function getImageAttribute()
    {
        return $this->attributes['image'] ? asset('uploads/clients/' . $this->attributes['image']) : asset('assets/media/avatars/blank.png');
    }

    public function getStatusStringAttribute()
    {
        return $this->status == 1 ? __('lang.active') : __('lang.inactive');
    }

    public function otps()
    {
        return $this->hasMany(Otp::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function review()
    {
        return $this->hasMany(CourseReview::class, 'client_id');
    }
    public function lectures()
    {
        return $this->belongsToMany(Lecture::class, 'client_lectures', 'client_id', 'lecture_id')
            ->withTimestamps();
    }
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'subscribes', 'client_id', 'course_id')
            ->withPivot('type', 'created_at')
            ->withTimestamps();
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'subscribes', 'client_id', 'package_id')
            ->withPivot('type', 'created_at')
            ->withTimestamps();
    }
    public function researches()
    {
        return $this->belongsToMany(Research::class, 'subscribes', 'client_id', 'research_id')
            ->withPivot('type', 'created_at')
            ->withTimestamps();
    }


    public function consultations()
    {
        return $this->belongsToMany(Consultation::class, 'subscribes', 'client_id', 'consultation_id')
            ->withPivot('type', 'created_at')
            ->withTimestamps();
    }

    public function coursesWishes()
    {
        return $this->belongsToMany(Course::class, 'wishes', 'client_id', 'course_id');
    }
    public function researchWishes()
    {
        return $this->belongsToMany(Research::class, 'wishes', 'client_id', 'research_id');
    }

    public function consultationWishes()
    {
        return $this->belongsToMany(Consultation::class, 'wishes', 'client_id', 'consultation_id');
    }
    public function  country()
    {
        return $this->belongsTo(Country::class);
    }

    public function  city()
    {
        return $this->belongsTo(City::class);
    }

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'client_lessons', 'client_id', 'lesson_id');
    }
}
