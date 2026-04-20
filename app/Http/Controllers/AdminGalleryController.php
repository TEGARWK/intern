<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Batch;
use App\Traits\RecordsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGalleryController extends Controller
{
    use RecordsActivity;

    public function index(Request $request)
    {
        $query = Gallery::with(['batch', 'creator'])->latest();

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Group by title to show folders/albums
        // We use select and groupBy to get unique titles
        // For Postgres compatibility and easier usage, we'll get one record per title
        $media = $query->get()->groupBy('title')->map(function ($items) {
            $first = $items->first();
            $first->items_count = $items->count();
            $first->all_items = $items; // Useful for the nested view
            return $first;
        });

        $batches = Batch::all();

        return view('admin.gallery.index', compact('media', 'batches'));
    }

    public function store(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);
        $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'type' => 'required|in:photo,video',
            'title' => 'nullable|string|max:255',
            'file' => 'required_without:youtube_url|nullable',
            'file.*' => 'file|max:51200', // 50MB per file
            'youtube_url' => 'required_without:file|nullable|url',
        ]);

        $baseData = [
            'batch_id' => $request->batch_id,
            'type' => $request->type,
            'title' => $request->title,
            'created_by' => auth()->id()
        ];

        // Process YouTube URL
        if ($request->filled('youtube_url')) {
            $data = $baseData;
            $data['youtube_url'] = $request->youtube_url;
            $gallery = Gallery::create($data);
            $this->audit('MEDIA_UPLOADED', $gallery, ['type' => 'video_url']);
            return back()->with('success', 'YouTube transmission link synchronized.');
        }

        // Process Multiple Files
        if ($request->hasFile('file')) {
            $files = is_array($request->file('file')) ? $request->file('file') : [$request->file('file')];
            $count = 0;

            foreach ($files as $file) {
                $data = $baseData;
                
                if ($request->type === 'photo') {
                    $filename = time() . '_' . uniqid() . '.webp';
                    $path = 'gallery/' . $filename;

                    // Simple WebP conversion using GD
                    $imageData = file_get_contents($file);
                    $image = @imagecreatefromstring($imageData);
                    if ($image) {
                        ob_start();
                        imagewebp($image, null, 80);
                        $webpContent = ob_get_clean();
                        imagedestroy($image);
                        Storage::disk('public')->put($path, $webpContent);
                    } else {
                        $path = $file->store('gallery', 'public');
                    }
                } else {
                    $path = $file->store('gallery', 'public');
                }
                
                $data['file_path'] = $path;
                Gallery::create($data);
                $count++;
            }
            
            $this->audit('BATCH_MEDIA_UPLOADED', null, ['count' => $count, 'type' => $request->type]);
            return back()->with('success', "$count assets successfully transmitted and optimized.");
        }

        return back()->with('error', 'Transmission failed: No payload detected.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->file_path) {
            Storage::disk('public')->delete($gallery->file_path);
        }

        $this->audit('MEDIA_DELETED', $gallery, ['title' => $gallery->title]);
        $gallery->delete();

        return back()->with('success', 'Media purged from nexus.');
    }
}
