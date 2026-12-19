<?php

namespace App\Search;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectSearch
{
    public function search(Request $request)
    {
        $query = Project::with('client', 'category', 'team')->withCount('members');

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('client')) {
            $query->whereHas('client', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->client . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        return $query->orderBy('id')->paginate(10)->withQueryString();
    }
}
