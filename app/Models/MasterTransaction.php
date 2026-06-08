<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterTransaction extends Model
{
    protected $table = 'master_transactions';

    protected $fillable = [
        'name',
        'status',
        'created_by',
        'updated_by',
    ];
}