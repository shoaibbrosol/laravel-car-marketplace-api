<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionGroup;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class GetGroupsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $groups = QueryBuilder::for(InspectionGroup::class)
            ->allowedFilters([
                AllowedFilter::exact('name'),
            ])
            ->defaultSort('id')
            ->select(['id','name'])
            ->get();

        return response()->json(['data'=>$groups]);
    }
}
