<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'project';

    protected $fillable = [
        'project_code',
        'name',
        'category_id',
        'client_id',
        'technology_id',
        'team_id',
        'start_date',
        'end_date',
        'budget',
        'logo',
        'overview',
        'created_by',
        'updated_by',
        'status'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(MasterTransaction::class, 'category_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function technology()
    {
        return $this->belongsTo(Technology::class, 'technology_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'team_id', 'team_id');
    }
}
