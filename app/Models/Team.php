<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $table = 'team';

    protected $fillable = [
        'name',
        'created_by',
        'updated_by',
        'status'
    ];


}

