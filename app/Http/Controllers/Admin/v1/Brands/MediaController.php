<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Models\Brand;
use App\Models\Media;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Admin\v1\MediaResource;

class MediaController extends Controller
{
    /**
     * Upload a new media file for the brand
     */
    public function store(Request $request, Brand $brand): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:5120', // 5MB max
            'type' => 'required|in:logo,banner,other',
            'display_name' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        $path = $file->store("brands/{$brand->id}", 'public');
        
        $media = new Media([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'type' => $request->type,
            'display_name' => $request->display_name ?? $file->getClientOriginalName(),
            'is_active' => true,
        ]);
        
        $brand->media()->save($media);
        
        return response()->json([
            'message' => 'Media uploaded successfully',
            'data' => new MediaResource($media->load('mediaable')),
        ], Response::HTTP_CREATED);
    }
    
    /**
     * Delete a media file from the brand
     */
    public function destroy(Brand $brand, Media $media): JsonResponse
    {
        if ($media->mediaable_id !== $brand->id || $media->mediaable_type !== Brand::class) {
            return response()->json([
                'message' => 'Media not found for this brand',
            ], Response::HTTP_NOT_FOUND);
        }
        
        // Delete the file from storage
        Storage::disk('public')->delete($media->path);
        
        // Delete the media record
        $media->delete();
        
        return response()->json([
            'message' => 'Media deleted successfully',
        ]);
    }
    
    /**
     * List all media for the brand
     */
    public function index(Brand $brand): JsonResponse
    {
        $media = $brand->media()->latest()->get();
        
        return response()->json([
            'data' => MediaResource::collection($media),
        ]);
    }
}
