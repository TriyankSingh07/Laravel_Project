<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'member';

    protected $fillable = [
        'name',
        'designation',
        'email',
        'team_id',
        'status',
        'created_by',
        'updated_by',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }
}