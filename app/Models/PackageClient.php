<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageClient extends Model
{
    use HasFactory;
    protected $table        = 'package_clients';
    protected $fillable     = [ 'client_id' , 'package_id' ];
}
