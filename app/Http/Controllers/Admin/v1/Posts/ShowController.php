<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Posts;

use App\Models\Post;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ShowController extends BaseController
{
    public function __invoke(Post $post): JsonResponse
    {
        $post->loadMissing([
            'variant.vehicleModel.make',
            'variant.variantAttributeValues',
            'featureMedia',
            'area.city',
            'color',
            'registeredCity',
            'registeredProvince',
            'media',
            'user',
        ]);

        return new JsonResponse(['data' => $post]);
    }
}
