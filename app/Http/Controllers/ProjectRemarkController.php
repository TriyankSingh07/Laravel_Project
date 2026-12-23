<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRemarkRequest;
use App\Models\Project;
use App\Models\ProjectRemark;

class ProjectRemarkController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(string $projectId)
    {
        $project = Project::findOrFail($projectId);

        return view('backend.project.remark.create', compact('project'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectRemarkRequest $request, string $projectId)
    {
        $project = Project::findOrFail($projectId);

        $remark = new ProjectRemark();
        $remark->project_id = $project->id;
        $remark->remark_date = $request->remark_date;
        $remark->remark = $request->remark;
        $remark->status = 1;
        $remark->save();

        return redirect()->route('project.view', $project->id)
            ->with('success', 'Remark created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = ProjectRemark::findOrFail($id);
        $project = Project::findOrFail($data->project_id);

        return view('backend.project.remark.edit', compact('data', 'project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRemarkRequest $request, string $id)
    {
        $remark = ProjectRemark::findOrFail($id);
        $remark->remark_date = $request->remark_date;
        $remark->remark = $request->remark;
        $remark->save();

        return redirect()->route('project.view', $remark->project_id)
            ->with('success', 'Remark updated successfully.');
    }
}
