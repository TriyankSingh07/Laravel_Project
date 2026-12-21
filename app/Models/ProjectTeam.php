<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTeam extends Model
{
    protected $table = 'project_team';

    protected $fillable = [
        'project_id',
        'team_id',
        'status',
        'created_by',
        'updated_by'
    ];
}
