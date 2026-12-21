<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Search\TransactionSearch;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index(Request $request, TransactionSearch $transactionSearch)
    {
        $data = $transactionSearch->search($request);
    
        return view('backend.transaction.index', compact('data'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.transaction.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransactionRequest $request)
    {
        $transaction = new Transaction();
        $transaction->name = $request->name;
        $transaction->status = 1;
        $transaction->save();

        return redirect()->route('transaction.index');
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
        $transaction = Transaction::findOrFail($id);
        return view('backend.transaction.edit', compact('transaction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TransactionRequest $request, $id)
    {
    $transaction = Transaction::findOrFail($id);

    $transaction->name = $request->name;
    $transaction->status = $request->status;
    $transaction->save();

    return redirect()->route('transaction.index')
        ->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
