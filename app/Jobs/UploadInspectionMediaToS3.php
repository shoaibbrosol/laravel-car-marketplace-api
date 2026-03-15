<?php

namespace App\Jobs;

use App\Models\InspectionMedia;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class UploadInspectionMediaToS3 implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $mediaId;

    public function __construct(int $mediaId)
    {
        $this->mediaId = $mediaId;
        //$this->onQueue('uploads');
    }

    public function handle(): void
    {
        $media = InspectionMedia::find($this->mediaId);
        if (!$media || $media->status === 'uploaded') return;

        if (!$media->local_path || !Storage::disk('public')->exists($media->local_path)) {
            $media->update(['status' => 'failed', 'error' => 'Local file missing']);
            return;
        }

        // Final S3 path
        $s3Path = "{$media->local_path}";

        // Upload stream to S3
        $stream = Storage::disk('public')->readStream($media->local_path);


        Storage::disk('s3')->put($s3Path, $stream);

        if (is_resource($stream)) fclose($stream);

        // Update DB
        $media->update([
            'disk'       => 's3',
            's3_path'    => $s3Path,
            'status'     => 'uploaded',
            'uploaded_at'=> now(),
        ]);

        // Delete local temp file
        Storage::disk('public')->delete($media->local_path);
    }

    public function failed(\Exception $e): void
    {
        InspectionMedia::whereKey($this->mediaId)->update([
            'status' => 'failed',
            'error'  => $e->getMessage(),
        ]);
    }
}
