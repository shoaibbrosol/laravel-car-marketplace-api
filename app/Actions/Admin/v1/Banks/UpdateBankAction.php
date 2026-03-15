<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Banks;

use App\Models\Bank;
use Illuminate\Support\Str;

final class UpdateBankAction
{
    public function handle(Bank $bank, array $payload): Bank
    {
        if (empty($payload['slug']) && !empty($payload['name'])) {
            $payload['slug'] = Str::slug($payload['name']);
        }

        $bank->update($payload);

        return $bank->refresh();
    }
}
