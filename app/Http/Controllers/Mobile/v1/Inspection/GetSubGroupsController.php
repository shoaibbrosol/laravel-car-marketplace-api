<?php

namespace App\Http\Controllers\Mobile\v1\Inspection;

use App\Http\Controllers\Controller;
use App\Models\InspectionGroup;
use App\Models\InspectorSubGroup;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class GetSubGroupsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($groupId,Request $request)
    {
        $groups = QueryBuilder::for(InspectorSubGroup::class)
            ->allowedFilters([
                AllowedFilter::exact('name'),
            ])
            ->where('inspection_group_id',$groupId)
            ->defaultSort('id')
            ->select(['id','name'])
            ->with(['fields','fields.options'])
            ->get();

        return response()->json(['data'=>$groups]);
    }
}
