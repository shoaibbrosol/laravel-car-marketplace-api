<?php

namespace App\Jobs\Admin\v1;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ImagesUploadToDisk implements ShouldQueue
{
    use Queueable;

    protected $medias;

    /**
     * Create a new job instance.
     */
    public function __construct($medias)
    {
        $this->medias = $medias;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        
        foreach ($this->medias as $media) {
            if (Storage::disk('public')->exists($media->name)) {
                continue;
            }
            $local_file = Storage::disk('public')->get($media->name);
            Storage::disk('s3')->put($media->name, $local_file);
            $path = Storage::disk('s3')->url($media->name);
            $media->path = $path;
            $media->s3_check = true;
            $media->save();
            Storage::disk('public')->delete($media->name);
        }
    }
}
