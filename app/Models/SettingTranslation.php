<?php

namespace App\Models;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SettingTranslation extends Model
{
    use HasFactory;
    protected $table    = 'setting_translations';
    protected $guarded = [];

    public function setting()
    {
        return $this->belongsTo( Setting::class , 'setting_id' );
    }
}
