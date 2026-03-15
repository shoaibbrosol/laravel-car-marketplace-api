<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Promotions;

use App\Models\Promotion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\v1\Promotions\PromotionResource;

final class PromotionShowController extends Controller
{

    public function __invoke(Request $request, Promotion $promotion): PromotionResource
    {
        return new PromotionResource($promotion);
    }
}
