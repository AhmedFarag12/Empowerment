<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchTranslation extends Model
{
    use HasFactory;
    protected $table        = 'researches_translations';
    protected $guarded      = ['id'];
}
