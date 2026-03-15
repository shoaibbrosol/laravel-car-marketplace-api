<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Quota;

final readonly class CreateQuotaPayload
{
    /**
     * @param int $user_id
     * @param int $quota
     * @param string $payment_method
     * @param string $transaction_number
     * @param string $validity
     * @param array<int,mixed> $files
     */
    public function __construct(
        public int $user_id,
        public int $quota,
        public string $payment_method,
        public string $transaction_number,
        public ?string $validity,
        public array $files = [],
    ) {}

    /**
     * Convert the payload to an array for quota creation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'user_id'            => $this->user_id,
            'quota'              => $this->quota,
            'payment_method'     => $this->payment_method,
            'transaction_number' => $this->transaction_number,
            'validity'           => $this->validity,
            'files'              => $this->files,
        ];
    }
}
