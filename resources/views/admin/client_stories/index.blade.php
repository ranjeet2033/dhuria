@extends('layouts.admin')

@section('header_title', 'Client Videos & Photos')

@section('content')
<div class="space-y-6">

    <!-- Actions & Filter Panel -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-xs">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.client-stories.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold {{ !request('type') ? 'bg-[#081a30] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">All</a>
            <a href="{{ route('admin.client-stories.index', ['type' => 'video']) }}" class="px-4 py-2 rounded-xl text-xs font-bold {{ request('type') === 'video' ? 'bg-[#081a30] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                <i class="fa-solid fa-video mr-1"></i> Videos
            </a>
            <a href="{{ route('admin.client-stories.index', ['type' => 'photo']) }}" class="px-4 py-2 rounded-xl text-xs font-bold {{ request('type') === 'photo' ? 'bg-[#081a30] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                <i class="fa-solid fa-camera mr-1"></i> Photos
            </a>
        </div>

        <a href="{{ route('admin.client-stories.create') }}" class="w-full sm:w-auto text-center bg-[#C49A6C] hover:bg-[#b0875b] text-white font-bold text-sm px-6 py-3 rounded-xl shadow-md shadow-[#C49A6C]/25 transition cursor-pointer flex items-center justify-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Add Client Video / Photo</span>
        </a>
    </div>

    <!-- Stories Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-55 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">Preview</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Title / Caption</th>
                        <th class="px-6 py-4">Order</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-650">
                    @forelse($stories as $story)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4">
                                <img src="{{ $story->thumbnail_url }}" alt="{{ $story->title }}" class="h-14 w-20 object-cover rounded-lg bg-slate-100 border border-slate-200">
                            </td>
                            <td class="px-6 py-4">
                                @if($story->type === 'video')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                                        <i class="fa-solid fa-play mr-1.5 text-[10px]"></i> Video
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700">
                                        <i class="fa-solid fa-image mr-1.5 text-[10px]"></i> Photo
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="block font-semibold text-slate-800">{{ $story->title ?: 'Untitled' }}</span>
                                <span class="block text-xs text-slate-400 mt-0.5">{{ $story->subtitle ?: '—' }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-slate-500">{{ $story->sort_order }}</td>
                            <td class="px-6 py-4">
                                @if($story->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end items-center space-x-2">
                                    <a href="{{ route('admin.client-stories.edit', $story->id) }}" class="p-2 bg-slate-100 hover:bg-[#C49A6C] hover:text-white rounded-lg text-slate-600 transition" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.client-stories.destroy', $story->id) }}" onsubmit="return confirm('Delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-slate-100 hover:bg-red-500 hover:text-white rounded-lg text-slate-600 transition cursor-pointer" title="Delete">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400 font-medium">No client videos or photos uploaded yet. Click "Add Client Video / Photo" to upload.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stories->hasPages())
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                {{ $stories->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
