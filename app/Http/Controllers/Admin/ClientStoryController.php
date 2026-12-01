<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ClientStoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ClientStory::query();
        if ($request->filled('type') && in_array($request->type, ['video', 'photo'], true)) {
            $query->where('type', $request->type);
        }
        $stories = $query->orderBy('sort_order')->latest()->paginate(12)->withQueryString();
        return view('admin.client_stories.index', compact('stories'));
    }

    public function create()
    {
        return view('admin.client_stories.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'type' => 'required|in:video,photo',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'rating' => 'required|integer|min:1|max:5',
            'sort_order' => 'nullable|integer|min:0',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        if ($request->input('type') === 'photo') {
            $rules['media_file'] = 'required|image|mimes:jpeg,png,jpg,webp|max:5120';
        } else {
            $rules['media_file'] = 'nullable|mimes:mp4,webm,mov,m4v|max:51200';
        }

        $request->validate($rules);

        if ($request->input('type') === 'video' && !$request->hasFile('media_file') && !$request->filled('video_url')) {
            return back()->withErrors(['media_file' => 'Please upload a video file or provide a Video URL (YouTube / MP4).'])->withInput();
        }

        $mediaPath = $this->uploadMediaFile($request, 'media_file', 'uploads/client_stories');
        $thumbnailPath = $this->uploadMediaFile($request, 'thumbnail_file', 'uploads/client_stories/thumbs');

        ClientStory::create([
            'type' => $request->input('type'),
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'media_path' => $mediaPath,
            'video_url' => $request->input('type') === 'video' ? $request->input('video_url') : null,
            'thumbnail_path' => $thumbnailPath,
            'rating' => $request->input('rating', 5),
            'sort_order' => $request->input('sort_order', 0) ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        Cache::forget('home_client_stories');

        return redirect()->route('admin.client-stories.index')->with('success', 'Client story added successfully.');
    }

    public function edit(ClientStory $clientStory)
    {
        return view('admin.client_stories.edit', compact('clientStory'));
    }

    public function update(Request $request, ClientStory $clientStory)
    {
        $rules = [
            'type' => 'required|in:video,photo',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'video_url' => 'nullable|url|max:500',
            'rating' => 'required|integer|min:1|max:5',
            'sort_order' => 'nullable|integer|min:0',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        if ($request->input('type') === 'photo') {
            $rules['media_file'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120';
        } else {
            $rules['media_file'] = 'nullable|mimes:mp4,webm,mov,m4v|max:51200';
        }

        $request->validate($rules);

        $mediaPath = $clientStory->media_path;
        if ($request->hasFile('media_file')) {
            $mediaPath = $this->uploadMediaFile($request, 'media_file', 'uploads/client_stories');
        }

        $thumbnailPath = $clientStory->thumbnail_path;
        if ($request->hasFile('thumbnail_file')) {
            $thumbnailPath = $this->uploadMediaFile($request, 'thumbnail_file', 'uploads/client_stories/thumbs');
        }

        $clientStory->update([
            'type' => $request->input('type'),
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'media_path' => $mediaPath,
            'video_url' => $request->input('type') === 'video' ? $request->input('video_url') : null,
            'thumbnail_path' => $thumbnailPath,
            'rating' => $request->input('rating', 5),
            'sort_order' => $request->input('sort_order', 0) ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        Cache::forget('home_client_stories');

        return redirect()->route('admin.client-stories.index')->with('success', 'Client story updated successfully.');
    }

    public function destroy(ClientStory $clientStory)
    {
        $clientStory->delete();
        Cache::forget('home_client_stories');

        return redirect()->route('admin.client-stories.index')->with('success', 'Client story deleted successfully.');
    }

    private function uploadMediaFile(Request $request, string $field, string $folder): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }
        $file = $request->file($field);
        if (!$file->isValid()) {
            return null;
        }
        $dest = public_path($folder);
        if (!file_exists($dest)) {
            mkdir($dest, 0755, true);
        }
        $ext = $file->getClientOriginalExtension() ?: 'bin';
        $name = time() . '_' . uniqid() . '.' . $ext;
        $file->move($dest, $name);
        return $folder . '/' . $name;
    }
}
