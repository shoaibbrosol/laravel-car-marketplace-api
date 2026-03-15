<?php

namespace App\Jobs\Admin\v1;

use App\Services\FirebaseNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class PushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    public array $backoff = [30, 60, 120];

    protected array $userIds;
    protected string $title;
    protected string $body;
    protected array $data;
    protected ?string $platform;
    protected string $notificationType;
    protected bool $isSilent;
    protected string $jobId;
    protected int $notifiableId;
    protected string $notifiableType;

    public function __construct(
        array|int $userIds,
        string $title,
        string $body,
        int $notifiableId,
        string $notifiableType,
        array $data = [],
        ?string $platform = null,
        string $notificationType = '',
        bool $isSilent = false
    ) {
        $this->userIds = is_array($userIds) ? $userIds : [$userIds];
        $this->title = trim($title);
        $this->body = trim($body);
        $this->data = $data;
        $this->platform = $platform;
        $this->notificationType = $notificationType ?: 'general';
        $this->isSilent = $isSilent;
        $this->jobId = Str::uuid()->toString();
        $this->notifiableId = $notifiableId;
        $this->notifiableType = $notifiableType;
    }

    public function uniqueId(): string
    {
        $sortedUserIds = $this->userIds;
        sort($sortedUserIds);

        return 'notification_job_' . md5(
            $this->title .
            $this->body .
            $this->notificationType .
            json_encode($this->data, JSON_UNESCAPED_UNICODE) .
            $this->notifiableId .
            $this->notifiableType .
            implode(',', $sortedUserIds)
        );
    }

    public function uniqueFor(): int
    {
        return 300; // 5 minutes
    }

    public function handle(FirebaseNotificationService $service): void
    {
        $totalUsers = count($this->userIds);
        $chunkSize = $totalUsers > 100 ? 100 : $totalUsers;

        foreach (array_chunk($this->userIds, $chunkSize) as $chunkIndex => $chunkUserIds) {
            foreach ($chunkUserIds as $userId) {
                $service->sendToUser(
                    userId: $userId,
                    title: $this->title,
                    body: $this->body,
                    data: array_merge($this->data, [
                        'notifiable_id' => $this->notifiableId,
                        'notifiable_type' => $this->notifiableType,
                        'notification_type' => $this->notificationType,
                    ]),
                    type: $this->notificationType,
                    platform: $this->platform,
                    silent: $this->isSilent,
                );
            }

            // Rate limiting for large batches
            if ($totalUsers > 500 && $chunkIndex < ceil($totalUsers / $chunkSize) - 1) {
                usleep(100000); // 100ms delay
            }

            // Memory management for large batches
            if ($totalUsers > 100 && $chunkIndex % 10 === 0) {
                gc_collect_cycles();
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        // Optionally log failed jobs here
    }

    public function displayName(): string
    {
        return "Push Notification - {$this->notificationType}";
    }

    public function tags(): array
    {
        return [
            'notifications',
            'user_count:' . count($this->userIds),
            'type:' . $this->notificationType
        ];
    }
}
