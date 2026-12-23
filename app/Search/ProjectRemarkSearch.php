<?php

namespace App\Search;

use App\Models\ProjectRemark;
use Illuminate\Http\Request;

class ProjectRemarkSearch
{
    public function search(Request $request, $projectId)
    {
        $query = ProjectRemark::where('project_id', $projectId);

        if ($request->filled('remark_date')) {
            $query->whereDate('remark_date', $request->remark_date);
        }

        // Own page name, because the project view page has two paginated tables
        return $query->orderByDesc('remark_date')->orderByDesc('id')
            ->paginate(10, ['*'], 'remark_page')
            ->withQueryString()
            ->fragment('remarks');
    }
}
