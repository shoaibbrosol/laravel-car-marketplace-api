<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\ExternalLinks;

use App\Models\ExternalLink;

final class DeleteExternalLinkAction
{
    public function handle(ExternalLink $externalLink): bool
    {
        return (bool) $externalLink->delete();
    }
}
