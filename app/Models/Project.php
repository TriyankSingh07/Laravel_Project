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
        return $this->belongsTo(Transaction::class, 'category_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function technology()
    {
        return $this->belongsTo(Technology::class, 'technology_id');
    }

    public function technologies()
    {
        // Removed technologies have status -1; rows saved before status was set have null
        return $this->belongsToMany(Technology::class, 'project_technology', 'project_id', 'technology_id')
            ->where(function ($query) {
                $query->where('project_technology.status', 1)->orWhereNull('project_technology.status');
            });
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function teams()
    {
        // Removed teams have status -1
        return $this->belongsToMany(Team::class, 'project_team', 'project_id', 'team_id')
            ->where('project_team.status', 1);
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'team_id', 'team_id');
    }

    public function saveProjectTechnology($projectId, $technologyIds)
    {
        ProjectTechnology::where('project_id', $projectId)->update(['status' => -1]);

        foreach ($technologyIds as $technologyId) {

            $projectTechnology = ProjectTechnology::where('project_id', $projectId)
                ->where('technology_id', $technologyId)
                ->first();

            if (!$projectTechnology) {
                $projectTechnology = new ProjectTechnology();
                $projectTechnology->project_id = $projectId;
                $projectTechnology->technology_id = $technologyId;
            }

            $projectTechnology->status = 1;
            $projectTechnology->save();
        }
    }

    public function saveProjectTeam($projectId, $teamIds)
    {
        ProjectTeam::where('project_id', $projectId)->update(['status' => -1]);

        foreach ($teamIds as $teamId) {

            $projectTeam = ProjectTeam::where('project_id', $projectId)
                ->where('team_id', $teamId)
                ->first();

            if (!$projectTeam) {
                $projectTeam = new ProjectTeam();
                $projectTeam->project_id = $projectId;
                $projectTeam->team_id = $teamId;
            }

            $projectTeam->status = 1;
            $projectTeam->save();
        }
    }
}
