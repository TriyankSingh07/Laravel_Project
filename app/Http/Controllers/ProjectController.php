<?php

namespace App\Http\Controllers;

use App\Http\Helper\CommonHelper;
use App\Http\Requests\ProjectRequest;
use App\Models\Client;
use App\Models\MasterTransaction;
use App\Models\Project;
use App\Models\Team;
use App\Models\Technology;
use App\Search\ProjectSearch;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ProjectSearch $projectSearch)
    {
        $data = $projectSearch->search($request);
        $categories = MasterTransaction::where('status', 1)->get();
        $teams = Team::where('status', 1)->get();

        return view('backend.project.index', compact('data', 'categories', 'teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = MasterTransaction::where('status', 1)->get();
        $clients = Client::where('status', 1)->get();
        $technologies = Technology::where('status', 1)->get();
        $teams = Team::where('status', 1)->get();

        return view('backend.project.create', compact('categories', 'clients', 'technologies', 'teams'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectRequest $request)
    {
        $project = new Project();
        $project->name = $request->name;
        $project->category_id = $request->category_id;
        $project->client_id = $request->client_id;
        $project->start_date = $request->start_date;
        $project->end_date = $request->end_date;
        $project->budget = $request->budget;
        $project->technology_id = $request->technology_ids[0];
        $project->team_id = $request->team_id;
        $project->overview = $request->overview;
        $project->status = 1;

        $project->save();

        // Project ID like "KS0001TLI" (first 2 letters of name + id)
        $project->project_code = strtoupper(substr($project->name, 0, 2)) . str_pad($project->id, 4, '0', STR_PAD_LEFT) . 'TLI';
        // Logo saved at C:/myprojectData/project/{id}/ (needs id, so after first save)
        $project->logo = CommonHelper::fileUpload($request->file('logo'), 'project', $project->id);
        $project->save();
        $project->saveProjectTechnology($project->id, $request->technology_ids);

        return redirect()->route('project.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Project::findOrFail($id);
        $categories = MasterTransaction::all();
        $clients = Client::all();
        $technologies = Technology::all();
        $teams = Team::all();
        // Older projects only have technology_id, no project_technology rows
        $selectedTechnologies = $data->technologies()->pluck('technology.id')->all() ?: array_filter([$data->technology_id]);

        return view('backend.project.edit', compact('data', 'categories', 'clients', 'technologies', 'teams', 'selectedTechnologies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRequest $request, string $id)
    {
        $project = Project::findOrFail($id);
        $project->name = $request->name;
        $project->category_id = $request->category_id;
        $project->client_id = $request->client_id;
        $project->start_date = $request->start_date;
        $project->end_date = $request->end_date;
        $project->budget = $request->budget;
        $project->technology_id = $request->technology_ids[0];
        $project->team_id = $request->team_id;
        $project->overview = $request->overview;
        $project->status = $request->status;
        $project->logo = CommonHelper::fileUpload(
            $request->file('logo'),
            'project',
            $project->id,
            $project->logo
        );

        $project->save();
        $project->saveProjectTechnology($project->id, $request->technology_ids);

        return redirect()->route('project.index')->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
