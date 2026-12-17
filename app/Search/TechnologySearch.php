<?php

namespace App\Search;

use App\Models\Technology;
use Illuminate\Http\Request;

class TechnologySearch
{
    public function search(Request $request)
    {
        $query = Technology::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        } 

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        return $query->orderBy('id')->paginate(10)->withQueryString();
    }
}