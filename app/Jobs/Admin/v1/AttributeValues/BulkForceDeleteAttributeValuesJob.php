<?php

declare(strict_types=1);

namespace App\Jobs\Admin\v1\AttributeValues;

use App\Models\AttributeValue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class BulkForceDeleteAttributeValuesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var array<int> */
    private array $ids;

    /**
     * @param array<int> $ids
     */
    public function __construct(array $ids)
    {
        $this->ids = $ids;
    }

    public function handle(): void
    {
        AttributeValue::withTrashed()->whereIn('id', $this->ids)->forceDelete();
    }
}
