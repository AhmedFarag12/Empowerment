<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class Notification extends Model
{
    use HasFactory, Translatable;
    public $translatedAttributes = ['title', 'body'];

    protected $fillable = [
        'title',
        'body',
        'employee_id',
        'notifiable_type',
        'notifiable_id',
        'admin_notification_id',
        'client_id',
    ];

    public static function rules()
    {
        foreach (LaravelLocalization::getSupportedLanguagesKeys() as $locale) {
            $rules[$locale . '.title'] = 'required|string';
            $rules[$locale . '.body'] = 'required|string';
        }
        $rules['client_id'] = 'required|array';
        return $rules;
    }

    public function notifiable()
    {
        return $this->morphTo();
    }
}
