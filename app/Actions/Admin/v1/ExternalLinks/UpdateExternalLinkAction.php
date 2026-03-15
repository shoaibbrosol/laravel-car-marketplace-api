<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\ExternalLinks;

use App\Models\ExternalLink;

final class UpdateExternalLinkAction
{
    public function handle(ExternalLink $externalLink, array $payload): bool
    {
        return $externalLink->update($payload);
    }
}
