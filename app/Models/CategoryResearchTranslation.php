<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryResearchTranslation extends Model
{
    use HasFactory;
    protected $table        = 'category_research_translations';
    protected $guarded      = ['id'];
}

