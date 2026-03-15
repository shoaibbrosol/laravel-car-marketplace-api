<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Makes;

use App\Models\Make;

final readonly class ForceDeleteMakeAction
{
    public function handle(Make $make): bool
    {
        return (bool) $make->forceDelete();
    }
}
