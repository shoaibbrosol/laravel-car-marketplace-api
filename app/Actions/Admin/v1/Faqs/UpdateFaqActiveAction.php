<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Faqs;

use App\Models\Faq;

final readonly class UpdateFaqActiveAction
{
    public function execute(Faq $faq, bool $active): bool
    {
        $faq->is_active = $active;
        return $faq->save();
    }
}
