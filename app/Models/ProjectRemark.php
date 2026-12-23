<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectRemark extends Model
{
    protected $table = 'project_remark';

    protected $fillable = [
        'project_id',
        'remark_date',
        'remark',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'remark_date' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
