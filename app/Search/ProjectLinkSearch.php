<?php

namespace App\Search;

use App\Models\ProjectLink;
use Illuminate\Http\Request;

class ProjectLinkSearch
{
    public function search(Request $request, $projectId)
    {
        $query = ProjectLink::where('project_id', $projectId);

        if ($request->filled('link_title')) {
            $query->where('title', 'like', '%' . $request->link_title . '%');
        }

        // Own page name, because the project view page has two paginated tables
        return $query->orderByDesc('id')
            ->paginate(10, ['*'], 'link_page')
            ->withQueryString()
            ->fragment('links');
    }
}
