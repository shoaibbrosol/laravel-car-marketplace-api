<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\AuthorizationException;


final class GetAllUsersController extends Controller
{
    public function __invoke(Request $request)
    {
        try {
            $users = User::where([
                'is_active' => 1,
                'status' => 'verified'
            ])
            ->when($request->user_type, function ($q) use ($request) {
                $q->where('user_type', $request->user_type);
            })
            ->paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'List fetched',
                'data' => $users
            ]);
        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this data.',
                'data'  => [],
                'last_page' => 0,
                'total' => 0,
            ], 403); // AF-3
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load users. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
