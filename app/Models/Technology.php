<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    protected $table = 'technology';

    protected $fillable = [
        'name',
        'created_by',
        'updated_by',
        'status'
    ];


}

