<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Banks;

use App\Models\Bank;

final class DeleteBankAction
{
    public function handle(array $ids): void
    {
        Bank::whereIn('id', $ids)->delete();
    }
}
