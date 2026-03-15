<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Actions\Admin\v1\Posts\StoreOrUpdatePostAction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\Response;

final class StoreController extends BaseController
{
    public function __construct(private readonly StoreOrUpdatePostAction $action) {}

    public function __invoke(Request $request)
    {
        // Minimal validation: require user_id and variant/area presence; rest is handled by action like client side
        $validated = $request->validate([
            'user_id' => ['required','exists:users,id'],
            'variant_id' => ['nullable','exists:variants,id'],
            'model_id' => ['nullable','exists:models,id'],
            'area_id' => ['required','exists:areas,id'],
        ] + []);

        // Delegate full create flow to shared action; include entire payload so attributes and defaults work like client
        $result = $this->action->handle($request->all());

        return response()->json([
            'message' => 'Post created',
            'data' => $result['post'],
        ], Response::HTTP_CREATED);
    }
}
