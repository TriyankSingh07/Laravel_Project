<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;
use App\Search\ClientSearch;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // { 
    //     $data=Client::all();
    //     return view('client.index', compact('data'));
    // }

public function index(Request $request, ClientSearch $clientSearch)
{
    $data = $clientSearch->search($request);

    return view('client.index', compact('data'));
}
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $request)
    {
        Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => 1,
        ]);

        return redirect()->route('client.index');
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
        $client = Client::findOrFail($id);
        return view('client.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClientRequest $request, $id)
    {
    $client = Client::findOrFail($id);

    $client->update([
        'name'   => $request->name,
        'email'  => $request->email,
        'phone'  => $request->phone,
        'status' => $request->status,
    ]);

    return redirect()->route('client.index')
        ->with('success', 'Client updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
