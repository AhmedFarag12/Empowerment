<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchReview extends Model
{
    use HasFactory;
    protected $table        = 'research_reviews';
    protected $fillable     = ['research_id', 'client_id', 'rating', 'review'];
    public function research()
    {
        return $this->belongsTo(Research::class);
    }
    public function client()
    {
        return $this->belongsTo(client::class);
    }
}
