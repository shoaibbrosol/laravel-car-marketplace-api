<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Faqs;

use App\Models\Faq;

final readonly class UpdateFaqAction
{
    public function handle(Faq $faq, array $payload): bool
    {
        return $faq->update($payload);
    }
}
