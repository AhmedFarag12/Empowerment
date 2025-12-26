<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationDate extends Model
{
    use HasFactory;
    protected $fillable = [
        'consultation_id',
        'date',
    ];

    protected $casts = [
        'date' => 'date'
    ];

    public static function rules()
    {
        return [
            'date' => 'required|date|after_or_equal:today',
            'consultation_id' => 'required|exists:consultations,id'
        ];
    }
    public function consultation()
    {
        return $this->belongsTo(Consultation::class, 'consultation_id');
    }

    public function timeSlots()
    {
        return $this->hasMany(ConsultationTime::class);
    }
}
