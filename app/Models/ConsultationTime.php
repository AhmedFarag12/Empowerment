<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationTime extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_date_id',
        'time',
        'is_available',
    ];

    protected $casts = [
        'time' => 'datetime',
        'is_available' => 'boolean',
    ];

    public static function rules()
    {
        return [
            'consultation_date_id' => 'required|exists:consultation_dates,id',
            'time' => 'required|date_format:H:i',
            'is_available' => 'boolean',
        ];
    }

    public function consultationDate()
    {
        return $this->belongsTo(ConsultationDate::class, 'consultation_date_id');
    }
}
