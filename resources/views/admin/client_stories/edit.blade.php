@extends('layouts.admin')

@section('header_title', 'Edit Client Video / Photo')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-100 p-6 sm:p-8 shadow-xs" x-data="{ mediaType: '{{ old('type', $clientStory->type) }}' }">

    <div class="mb-6 flex items-center justify-between">
        <h3 class="font-serif font-bold text-slate-800 text-lg">Edit Client Video or Photo</h3>
        <a href="{{ route('admin.client-stories.index') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 flex items-center space-x-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-100 rounded-xl text-rose-800 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.client-stories.update', $clientStory->id) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Media Type *</label>
                <select name="type" x-model="mediaType" required class="w-full border border-slate-200 focus:ring-1 focus:ring-[#C49A6C] focus:border-[#C49A6C] rounded-xl text-sm px-4 py-2.5 bg-white">
                    <option value="video">Client Video</option>
                    <option value="photo">Customer / Client Photo</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $clientStory->sort_order) }}" min="0"
                       class="w-full border border-slate-200 focus:ring-1 focus:ring-[#C49A6C] focus:border-[#C49A6C] rounded-xl text-sm px-4 py-2.5">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Customer / Video Title</label>
                <input type="text" name="title" value="{{ old('title', $clientStory->title) }}" placeholder="e.g. Rajesh Verma — Liver Detox"
                       class="w-full border border-slate-200 focus:ring-1 focus:ring-[#C49A6C] focus:border-[#C49A6C] rounded-xl text-sm px-4 py-2.5">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Location / Caption</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $clientStory->subtitle) }}" placeholder="e.g. Jaipur • Verified Customer"
                       class="w-full border border-slate-200 focus:ring-1 focus:ring-[#C49A6C] focus:border-[#C49A6C] rounded-xl text-sm px-4 py-2.5">
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block" x-text="mediaType === 'video' ? 'Replace Video File (Optional)' : 'Replace Photo (Optional)'"></label>
            @if($clientStory->media_path)
                <div class="mb-2 text-xs text-slate-500">Current file: <code class="bg-slate-100 px-1.5 py-0.5 rounded">{{ $clientStory->media_path }}</code></div>
            @endif
            <input type="file" name="media_file" :accept="mediaType === 'video' ? 'video/mp4,video/webm,video/quicktime' : 'image/*'"
                   class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#C49A6C]/10 file:text-[#C49A6C] hover:file:bg-[#C49A6C]/20">
        </div>

        <div x-show="mediaType === 'video'" class="space-y-5 pt-2 border-t border-slate-100">
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Or Video URL (YouTube / YouTube Shorts / Direct MP4)</label>
                <input type="url" name="video_url" value="{{ old('video_url', $clientStory->video_url) }}" placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full border border-slate-200 focus:ring-1 focus:ring-[#C49A6C] focus:border-[#C49A6C] rounded-xl text-sm px-4 py-2.5">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Video Poster Thumbnail (Optional)</label>
                @if($clientStory->thumbnail_path)
                    <img src="{{ asset($clientStory->thumbnail_path) }}" alt="" class="h-16 w-24 object-cover rounded-lg mb-2 border border-slate-200">
                @endif
                <input type="file" name="thumbnail_file" accept="image/*"
                       class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Rating</label>
                <select name="rating" class="w-full border border-slate-200 focus:ring-1 focus:ring-[#C49A6C] focus:border-[#C49A6C] rounded-xl text-sm px-4 py-2.5 bg-white">
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('rating', $clientStory->rating) == $i)>{{ $i }} Stars</option>
                    @endfor
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Status</label>
                <label class="flex items-center space-x-3 cursor-pointer border border-slate-200 rounded-xl px-4 py-2.5 bg-white h-[45px]">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $clientStory->is_active))
                           class="rounded border-slate-350 text-[#C49A6C] focus:ring-[#C49A6C] h-4.5 w-4.5">
                    <span class="text-sm font-semibold text-slate-700">Active</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.client-stories.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-250 text-slate-500 font-semibold text-sm hover:bg-slate-50 transition">Cancel</a>
            <button type="submit" class="bg-[#C49A6C] hover:bg-[#b0875b] text-white font-bold text-sm px-6 py-2.5 rounded-xl shadow-md shadow-[#C49A6C]/20 transition cursor-pointer">Update</button>
        </div>
    </form>

</div>
@endsection
