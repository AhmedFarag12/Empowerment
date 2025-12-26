<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeywordTranslation extends Model
{
    use HasFactory;
    protected $table        = 'keyword_translations';
    protected $guarded      = [];
}
