<?php

declare(strict_types=1);

namespace App\Mail\Admin\v1\Attributes;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

final class AttributesDeleted extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * @param array<int> $attributeIds
     */
    public function __construct(
        public readonly array $attributeIds,
        public readonly string $timestamp,
        public readonly ?User $user,
        public readonly string $roleNames,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Attributes Deletion Completed',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.attributes.deleted',
            with: [
                'attributeIds' => $this->attributeIds,
                'timestamp' => $this->timestamp,
                'user' => $this->user,
                'roleNames' => $this->roleNames,
            ],
        );
    }
}
