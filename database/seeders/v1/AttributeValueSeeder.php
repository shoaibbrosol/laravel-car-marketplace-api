<?php

declare(strict_types=1);

namespace Database\Seeders\v1;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class AttributeValueSeeder extends Seeder
{
    public function run(): void
    {
        Attribute::all()->each(function ($attribute): void {
            for ($i = 1; $i <= 3; $i++) {
                $value = fake()->unique()->word();
                $name = fake()->unique()->word();
                $slug = Str::slug($name) . '-' . Str::ulid();

                // Use slug as the unique key to avoid duplicates without DB constraint
                AttributeValue::updateOrCreate(
                    [ 'slug' => $slug ],
                    [
                        'attribute_id' => $attribute->id,
                        'value' => $value,
                        'name' => $name,
                    ]
                );
            }
        });
    }
}
