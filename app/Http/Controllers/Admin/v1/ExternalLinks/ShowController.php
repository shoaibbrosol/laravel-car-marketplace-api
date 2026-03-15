<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\ExternalLinks;

use App\Models\ExternalLink;
use App\Http\Resources\Admin\v1\ExternalLinks\ExternalLinkResource;

final class ShowController
{
    public function __invoke(ExternalLink $externalLink): ExternalLinkResource
    {
        return new ExternalLinkResource($externalLink);
    }
}
