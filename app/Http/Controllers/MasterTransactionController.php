<?php

namespace App\Http\Controllers;

use App\Models\MasterTransaction;
use Illuminate\Http\Request;

class MasterTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $data = MasterTransaction::all();
        return view('master_transactions.index', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MasterTransaction $masterTransaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MasterTransaction $masterTransaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MasterTransaction $masterTransaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MasterTransaction $masterTransaction)
    {
        //
    }
}
