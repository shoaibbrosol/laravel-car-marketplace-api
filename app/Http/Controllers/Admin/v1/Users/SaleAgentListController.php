<?php

namespace App\Http\Controllers\Admin\v1\Users;

use App\Http\Resources\Admin\v1\Users\UserCollection;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class SaleAgentListController 
{
    public function __invoke()
    {
        $agents = User::permission('users.sale-agent')->get();

        return new JsonResponse(
                data: new UserCollection($agents),
            );
    }
}
