<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Promotions;

use App\Models\Promotion;
use Illuminate\Support\Collection;

final readonly class UpdatePromotionStatusAction
{
    /**
     * Update status of single or multiple promotions
     *
     * @param Promotion[]|Collection $promotions
     * @param bool $active
     * @return bool
     */
    public function execute(array|Collection $promotions, bool $active): bool
    {
        $success = true;

        foreach ($promotions as $promotion) {
            $promotion->status = $active;
            $saved = $promotion->save();
            $success = $success && $saved;

            if ($saved) {
                activity()
                    ->performedOn($promotion)
                    ->causedBy(auth()->user())
                    ->useLog('promotion_status_updated')
                    ->withProperties(['status' => $active ? 'active' : 'inactive'])
                    ->log(auth()->user()->name . ' has set promotion "' . $promotion->title . '" as ' . ($active ? 'active' : 'inactive'));
            }
        }

        return $success;
    }
}
