<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectLink extends Model
{
    protected $table = 'project_link';

    protected $fillable = [
        'project_id',
        'title',
        'url',
        'status',
        'created_by',
        'updated_by'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
