<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Promotions;

use App\Models\Promotion;
use Illuminate\Support\Collection;

final readonly class DeletePromotionAction
{
    /**
     * Delete single or multiple promotions
     *
     * @param Promotion[]|Collection $promotions
     * @return bool
     */
    public function handle(array|Collection $promotions): bool
    {
        $success = true;

        foreach ($promotions as $promotion) {
            $deleted = (bool) $promotion->delete();

            if ($deleted) {
                activity()
                    ->performedOn($promotion)
                    ->causedBy(auth()->user())
                    ->useLog('promotion_deleted')
                    ->withProperties(['method' => 'promotion_deleted', 'status' => 'success'])
                    ->log(auth()->user()->name . ' has deleted the promotion titled "' . $promotion->title . '"');
            }

            $success = $success && $deleted;
        }

        return $success;
    }
}
