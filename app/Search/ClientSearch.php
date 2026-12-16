<?php

namespace App\Search;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientSearch
{
    public function search(Request $request)
    {
        $query = Client::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        } 

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        return $query->orderBy('id')->paginate(10)->withQueryString();
    }
}