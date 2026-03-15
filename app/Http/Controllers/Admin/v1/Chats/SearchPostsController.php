<?php

namespace App\Http\Controllers\Admin\v1\Chats;

use App\Actions\Admin\v1\Chats\SearchPostsAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

final class SearchPostsController extends Controller
{
    public function __invoke(Request $request, SearchPostsAction $action): JsonResponse
    {
        $request->validate([
            'query' => 'nullable|string|min:2'
        ]);

        $users = $action->handle($request->query('query'));

        return response()->json($users);
    }
}
