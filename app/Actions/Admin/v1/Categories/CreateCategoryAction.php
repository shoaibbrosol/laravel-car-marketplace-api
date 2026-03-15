<?php

declare(strict_types=1);

namespace App\Actions\Admin\v1\Categories;

use App\Models\Category;
use App\Http\Payloads\Admin\v1\Categories\CreateCategoryPayload;

final readonly class CreateCategoryAction
{
    public function handle(CreateCategoryPayload $payload): Category
    {
        return Category::create(
            attributes: $payload->toArray(),
        );
    }
}
