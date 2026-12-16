<?php

namespace App\Search;

use App\Models\MasterTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

// class MasterTransactionSearch
// {
//     public function __construct(
//         protected Request $request
//     ) {}

//     public function apply(): Builder
//     {
//         $query = MasterTransaction::query();

//         if ($this->request->filled('name')) {
//             $query->where('name', 'like', '%' . $this->request->name . '%');
//         }

//         if ($this->request->filled('status')) {
//             $query->where('status', $this->request->status);
//         }

//         return $query;
//     }
// }

class MasterTransactionSearch
{
    public function search(Request $request)
    {
        $query = MasterTransaction::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        } 

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        return $query->orderBy('id')->paginate(10)->withQueryString();
    }
}
