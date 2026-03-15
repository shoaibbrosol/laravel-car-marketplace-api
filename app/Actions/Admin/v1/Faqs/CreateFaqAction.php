<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Faqs;

use App\Models\Faq;

final readonly class CreateFaqAction
{
    public function handle(array $payload): ?Faq
    {
        return Faq::create($payload);
    }
}
