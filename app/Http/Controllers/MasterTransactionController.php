<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterTransactionRequest;
use App\Models\MasterTransaction;
use App\Search\MasterTransactionSearch;
use Illuminate\Http\Request;

class MasterTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index(Request $request)
    // {
    //     $data = (new MasterTransactionSearch($request))->apply()->get();

    //     return view('backend.master_transactions.index', compact('data'));
    // }

    public function index(Request $request)
    {
    $searchModel = new MasterTransactionSearch();

    $data = $searchModel->search($request);

    return view('backend.master_transactions.index', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.master_transactions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(MasterTransactionRequest $request)
    {
        MasterTransaction::create([
            'name' => $request->name,
            'status' => 1,
        ]);

        return redirect()->route('master.index');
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
    public function edit($id)
    {
    $model = MasterTransaction::findOrFail($id);

    return view('backend.master_transactions.edit', compact('model'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(MasterTransactionRequest $request, $id)
   {
    $model = MasterTransaction::findOrFail($id);

    $model->update([
        'name'   => $request->name,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('master.index')
        ->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MasterTransaction $masterTransaction)
    {
        $masterTransaction->status=-1;
        $masterTransaction->save();

        return redirect()
            ->route('master.index')
            ->with('success', 'Transaction deleted successfully.');
    }
}
