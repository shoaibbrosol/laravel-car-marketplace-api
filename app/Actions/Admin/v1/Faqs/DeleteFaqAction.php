<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Faqs;

use App\Models\Faq;

final readonly class DeleteFaqAction
{
    public function handle(Faq $faq): bool
    {
        return (bool) $faq->delete();
    }
}
