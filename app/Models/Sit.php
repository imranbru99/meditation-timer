<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sit extends Model
{
    protected $table = 'sits';

    protected $fillable = ['minutes', 'style', 'finished', 'note'];

    protected $casts = ['finished' => 'boolean'];
}
