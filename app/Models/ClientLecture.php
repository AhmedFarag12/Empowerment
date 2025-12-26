<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientLecture extends Model
{
    use HasFactory;
    protected $table = 'client_lectures';
    protected $guarded = [];

}
