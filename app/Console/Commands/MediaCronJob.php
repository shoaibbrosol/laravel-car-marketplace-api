<?php

namespace App\Console\Commands;

use App\Models\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MediaCronJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:s3';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $medias = Media::where('s3_check', false)->get();
        foreach ($medias as $media) {
             if (Storage::disk('public')->exists($media->name)) {
                continue;
            }
            $local_file = Storage::disk('public')->get($media->name);
            Storage::disk('s3')->put($media->name, $local_file);
            $path = Storage::disk('s3')->url($media->name);
            $media->path = $path;
            $media->save();
            Storage::disk('public')->delete($media->name);
        }
    }
}
