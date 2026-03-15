<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Makes;

use App\Models\Make;

final readonly class RestoreMakeAction
{
    /**
     * @param array<int> $ids
     * @return int number of restored records
     */
    public function handle(array $ids): int
    {
        return Make::onlyTrashed()->whereIn('id', $ids)->restore();
    }
}
