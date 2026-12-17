<?php

namespace App\Search;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberSearch
{
    public function search(Request $request)
    {
        $query = Member::with('team');

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        } 

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        return $query->orderBy('id')->paginate(10)->withQueryString();
    }
}