<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationReview extends Model
{
    use HasFactory;
    protected $table        = 'consultation_reviews';
    protected $fillable     = ['consultation_id', 'client_id', 'rating', 'review'];

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }
    public function client()
    {
        return $this->belongsTo(client::class);
    }
}
