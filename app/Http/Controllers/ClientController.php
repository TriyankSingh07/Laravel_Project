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


    public function index(Request $request, ClientSearch $clientSearch)
    {
        $data = $clientSearch->search($request);
    
        return view('backend.client.index', compact('data'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $request)
    {
        $client= new Client();
        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->status = 1;
        $client->save();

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
        return view('backend.client.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClientRequest $request, $id)
    {
    $client = Client::findOrFail($id);

    $client->name = $request->name;
    $client->email = $request->email;
    $client->phone = $request->phone;
    $client->status = $request->status;
    $client->save();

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
