<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryArticleTranslation extends Model
{
    use HasFactory;
    protected $table        = 'category_article_translations';
    protected $guarded      = [];
}
