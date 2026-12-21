<?php

namespace App\Http\Controllers;

use App\Http\Requests\TechnologyRequest;
use App\Models\Technology;
use App\Search\TechnologySearch;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    /**
     * Display a listing of the resource.
     */


     public function index(Request $request, TechnologySearch $technologySearch)
    {
        $data = $technologySearch->search($request);
    
        return view('backend.technology.index', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.technology.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TechnologyRequest $request)
    {
        $technology=new Technology();
        $technology->name = $request->name;
        $technology->status = 1;
        $technology->save();

        return redirect()->route('technology.index')
            ->with('success', 'Technology created successfully.');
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
        $technology = Technology::findOrFail($id);
        return view('backend.technology.edit', compact('technology'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TechnologyRequest $request, string $id)
    {
        $technology = Technology::findOrFail($id);

        $technology->name=$request->name;
        $technology->status=$request->status;
        $technology->save();

    return redirect()->route('technology.index')
        ->with('success', 'Technology updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
