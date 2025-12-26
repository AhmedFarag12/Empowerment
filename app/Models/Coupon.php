<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Astrotomic\Translatable\Translatable;



class Coupon extends Model
{
    use HasFactory , Translatable;
    public $table       = 'coupons';
    public $fillable    = [ 'code', 'type', 'value','status', 'expire_date','number_of_use'
                            , 'remaining' , 'title' ];
    public $translatedAttributes = [ 'title' ];

    protected $casts = [
        'id'            => 'integer',
        'code'          => 'string',
        'number_of_use' => 'integer',
        'remaining'     => 'integer',
        'value'         => 'integer',
        'type'          => 'integer',
        'status'        => 'integer',
    ];

    protected $appends = ['status_text', 'type_text'];

    public static function rules()
    {
        $langs = LaravelLocalization::getSupportedLanguagesKeys();
        foreach ($langs as $lang)
            {
                $rules[$lang . '.title']  = 'nullable|string|min:3';
            }
        $rules['type']          = 'required:in:0,1';
        $rules['value']          = 'required|numeric|min:1';
        $rules['status']         = 'required:in:0,1';
        $rules['expire_date']    = 'required|date|after:today';
        $rules['number_of_use']  = 'required|numeric|min:1';
        return $rules;
    }


    public function getTypeTextAttribute()
    {
        return $this->type == 0 ? trans('lang.amount') : trans('lang.percentage');
    }

    public function getStatusTextAttribute()
    {
        return $this->status == 0 ? trans('lang.inactive') : trans('lang.active');
    }
}
