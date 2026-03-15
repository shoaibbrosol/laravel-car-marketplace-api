<?php

namespace App\Jobs\Admin\v1;

use App\Services\MediaService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SaveImagesFromReportData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $images = [];
    private $model;
    private $name;

    /**
     * Create a new job instance.
     */
    public function __construct($images, $model, $name)
    {
        $this->images = $images;
        $this->model = $model;
        $this->name = $name;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->images as $url) {
            $fileName = basename($url);
            // Optional: set your own filename
            $fileName = 'car-image-' . time() . '.jpg';

            // Download image contents
            $response = Http::get($url);

            // Check if download was successful
            if ($response->successful()) {
                Storage::disk('s3')->put($this->name . '/' . $fileName, $response->body());
                $path = Storage::disk('s3')->url($this->name . '/' . $fileName);

                $payload = [
                    'name' => $this->name . '/' . $fileName,
                    'path' => $path,
                    'type' => 'image',
                    'sort_order' => 1,
                    'display_name' => $fileName,
                    'is_thumbnail' => true
                ];
                $this->model->medias()->create($payload);

                // echo "✅ File saved: " . $path;
            } else {
                // echo "❌ Failed to download image. Status: " . $response->status();
            }
        }
    }
}
