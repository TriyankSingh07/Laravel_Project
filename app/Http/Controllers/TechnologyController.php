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
    
        return view('technology.index', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('technology.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TechnologyRequest $request)
    {
         Technology::create([
            'name' => $request->name,
            'status' => 1,
        ]);

        return redirect()->route('technology.index');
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
        return view('technology.edit', compact('technology'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TechnologyRequest $request, string $id)
    {
        $technology = Technology::findOrFail($id);

        $technology->update([
        'name'   => $request->name,
        'status' => $request->status,
    ]);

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
