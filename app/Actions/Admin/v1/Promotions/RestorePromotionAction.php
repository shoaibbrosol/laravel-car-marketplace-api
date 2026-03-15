<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Promotions;

use App\Models\Promotion;
use Illuminate\Support\Facades\DB;
use App\Helpers\RestoreHelper;

final readonly class RestorePromotionAction
{
    /**
     * Restore single or multiple promotions
     *
     * @param int[] $promotionIds
     * @return Promotion[]
     */
    public function handle(array $promotionIds): array
    {
        $restoredPromotions = [];

        foreach ($promotionIds as $id) {
            $promotion = Promotion::withTrashed()
                ->with(['relatedModel1', 'relatedModel2'])
                ->findOrFail($id);

            DB::transaction(function () use ($promotion, &$restoredPromotions) {
                $promotion->restore();

                activity()
                    ->performedOn($promotion)
                    ->causedBy(auth()->user())
                    ->useLog('promotion_restored')
                    ->withProperties(['method' => 'promotion_restored', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has restored the promotion titled "' . $promotion->title . '"');

                // Restore related models if needed
                if (method_exists($promotion, 'getAutoDeleteRelations')) {
                    $relations = $promotion->getAutoDeleteRelations();
                    RestoreHelper::cascadeRestore($promotion, $relations);
                }

                $restoredPromotions[] = $promotion->fresh()->load(['relatedModel1', 'relatedModel2']);
            });
        }

        return $restoredPromotions;
    }
}
