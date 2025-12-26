<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactTranslation extends Model
{
    use HasFactory;
    protected $table = 'fact_translations';
    protected $guarded      = ['id'];

}
