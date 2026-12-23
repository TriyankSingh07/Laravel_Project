<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectLinkRequest;
use App\Models\Project;
use App\Models\ProjectLink;

class ProjectLinkController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(string $projectId)
    {
        $project = Project::findOrFail($projectId);

        return view('backend.project.link.create', compact('project'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectLinkRequest $request, string $projectId)
    {
        $project = Project::findOrFail($projectId);

        $link = new ProjectLink();
        $link->project_id = $project->id;
        $link->title = $request->title;
        $link->url = $request->url;
        $link->status = 1;
        $link->save();

        return redirect()->route('project.view', $project->id)
            ->with('success', 'Link created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = ProjectLink::findOrFail($id);
        $project = Project::findOrFail($data->project_id);

        return view('backend.project.link.edit', compact('data', 'project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectLinkRequest $request, string $id)
    {
        $link = ProjectLink::findOrFail($id);
        $link->title = $request->title;
        $link->url = $request->url;
        $link->save();

        return redirect()->route('project.view', $link->project_id)
            ->with('success', 'Link updated successfully.');
    }
}
