<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Users;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\v1\Users\UserCollection;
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
            ->when($request->dealers, function ($q) {
                $q->where('user_type', 'dealer');
            })
            ->with('dealer')
            // ->whereDoesntHave('dealer')
            ->get();

            return new UserCollection($users);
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
