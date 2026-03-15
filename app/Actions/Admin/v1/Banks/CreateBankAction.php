<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Banks;

use App\Models\Bank;
use Illuminate\Support\Str;

final class CreateBankAction
{
    public function handle(array $payload): ?Bank
    {
        $payload['slug'] = $payload['slug'] ?? Str::slug($payload['name']);

        return Bank::create($payload);
    }
}
