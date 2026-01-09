<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Att extends Model
{
      protected $fillable = [
        'name',
        'status',
        'price'
    ];
}
