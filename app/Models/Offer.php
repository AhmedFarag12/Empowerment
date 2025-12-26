<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Validation\Rule;


class Offer extends Model
{
    public $table       = 'offers';
    public $fillable    = ['course_id', 'expire_date', 'new_price', 'package_id', 'type', 'research_id'];

    protected $casts = [
        'id'            => 'integer',
        'course_id'     => 'integer',
        'expire_date'   => 'date',
        'new_price'     => 'integer'
    ];


    public static function rules($type = null)
    {
        $rules = [
            'expire_date' => 'required|date|after:today',
            'new_price'   => 'required|numeric|not_in:0|min:1',
            'type'        => ['required', Rule::in(['course', 'package', 'research'])],
        ];

        // Validation based on the selected type
        if ($type === 'course') {
            $rules['course_id']  = 'required|numeric|exists:courses,id';
            $rules['package_id'] = 'nullable';
        } elseif ($type === 'package') {
            $rules['package_id'] = 'required|numeric|exists:packages,id';
            $rules['course_id']  = 'nullable';
        } elseif ($type === 'research') {
            $rules['research_id'] = 'required|numeric|exists:researches,id';
            $rules['course_id']   = 'nullable';
            $rules['package_id']  = 'nullable';
        }

        return $rules;
    }

    public function getExpireDateAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function package()
    {
        return $this->belongsTo(package::class);
    }
    public function research()
    {
        return $this->belongsTo(Research::class);
    }
}
