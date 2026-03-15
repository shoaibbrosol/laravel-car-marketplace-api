<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\ExternalLinks;

use App\Models\ExternalLink;

final class CreateExternalLinkAction
{
    public function handle(array $payload): ?ExternalLink
    {
        return ExternalLink::create($payload);
    }
}
