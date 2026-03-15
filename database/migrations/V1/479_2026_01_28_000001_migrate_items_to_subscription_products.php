<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up(): void
    {
        DB::statement(<<<SQL
INSERT INTO subscription_products (
    legacy_item_id,
    module_id,
    name,
    code,
    slug,
    objectable_type,
    type,
    price,
    discount,
    total,
    quantity,
    meta,
    duration,
    priority_level,
    is_featured,
    status,
    created_at,
    updated_at
)
SELECT
    i.id AS legacy_item_id,
    NULL AS module_id,
    i.name,
    i.slug AS code,
    i.slug,
    i.objectable_type,
    'usage_based' AS type,
    i.price,
    COALESCE(i.discount, 0),
    COALESCE(i.total, 0),
    COALESCE(i.quantity, 1),
    i.meta,
    NULL AS duration,
    0 AS priority_level,
    0 AS is_featured,
    'active' AS status,
    i.created_at,
    i.updated_at
FROM items i
LEFT JOIN subscription_products sp ON (
    sp.legacy_item_id = i.id
    OR sp.code = i.slug
    OR sp.slug = i.slug
)
WHERE sp.id IS NULL
SQL);
    }

    public function down(): void
    {
        DB::statement('DELETE FROM subscription_products WHERE legacy_item_id IS NOT NULL');
    }
};
