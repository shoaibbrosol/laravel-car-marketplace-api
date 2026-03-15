<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use App\Actions\Client\v1\UsedCars\StoreOrUpdatePostAction;
use App\Http\Requests\Client\v1\UsedCars\StoreOrUpdatePostRequest;
use App\Http\Resources\Client\v1\UsedCars\PostResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

final class StoreOrUpdateController extends BaseController
{
    public function __construct(private readonly StoreOrUpdatePostAction $action) {}

    public function __invoke(StoreOrUpdatePostRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $result = $this->action->handle($validated);
        $post = $result['post'];
        $message = $result['message'];
        $statusCode = $result['status'];

        // Load relationships
        $post->load([
            'variant.vehicleModel.make',
            'vehicleModel.make',
            'area.city.province',
            'registeredCity',
            'registeredProvince',
            'user',
            'featureMedia',
            'medias',
            'color',
            'attributeValues.attribute',
            'attributeValues.attributeValue',
            'descriptionTips',
        ]);

        $include = collect(explode(',', (string) $request->query('include', '')))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values();

        if ($include->contains('inspection')) {
            $post->load('inspection');
        }
        if ($include->contains('auctionSheet')) {
            $post->load('auctionSheet.medias');
        }

        return (new PostResource($post))
            ->additional([
                'message' => $message,
            ])
            ->response()
            ->setStatusCode($statusCode);
    }

    private function generatePostName(array $data): string
    {
        return '';
    }
}
