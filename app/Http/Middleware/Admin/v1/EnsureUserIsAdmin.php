<?php
namespace App\Http\Middleware\Admin\v1;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\Admin\v1\UserRole;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->type !== UserRole::ADMIN) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}
