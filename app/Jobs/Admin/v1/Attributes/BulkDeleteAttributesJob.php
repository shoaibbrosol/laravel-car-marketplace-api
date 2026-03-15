<?php

declare(strict_types=1);

namespace App\Jobs\Admin\v1\Attributes;

use App\Actions\Admin\v1\Attributes\DeleteAttributeAction;
use App\Mail\Admin\v1\Attributes\AttributesDeleted;
use App\Models\Attribute;
use App\Models\User;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

final class BulkDeleteAttributesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    /**
     * @param array<int> $attributeIds
     */
    public function __construct(
        public readonly array $attributeIds,
        public readonly ?int $initiatedByUserId = null,
    ) {
        $this->onQueue('default');
    }

    public function handle(DeleteAttributeAction $deleteAttribute): void
    {
        // Process in chunks for memory safety
        $ids = array_values(array_unique($this->attributeIds));
        foreach (array_chunk($ids, 200) as $chunk) {
            $attributes = Attribute::whereIn('id', $chunk)->get();
            foreach ($attributes as $attribute) {
                $deleteAttribute->handle($attribute);
                activity()
                ->performedOn($attribute)
                ->causedBy(auth()->user())
                ->useLog('attribute_deleted')
                ->withProperties(['method' => 'attribute_deleted', 'status' => 'success'])
                ->log(auth()->user()->name . ' deleted attribute ' . $attribute->name);
            }
        }

        // Send completion email to initiating user if any
        $user = $this->initiatedByUserId ? User::find($this->initiatedByUserId) : null;
        $timestamp = now()->toDateTimeString();
        $roleNames = $user?->getRoleNames()->implode(', ') ?? 'N/A';
        if ($user && $user->email) {
            Mail::to($user->email)->queue(new AttributesDeleted($ids, $timestamp, $user, $roleNames));
        }
    }
}
