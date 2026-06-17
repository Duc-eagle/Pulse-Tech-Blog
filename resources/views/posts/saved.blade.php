@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 mb-8">Saved Articles</h1>
    
    @if($posts->isEmpty())
        <p class="text-gray-500 text-center py-12">You haven't saved any articles yet.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <article class="bg-white shadow-sm rounded-lg overflow-hidden flex flex-col h-full border border-gray-100 transition hover:shadow-md">
                <!-- Thumbnail -->
                <a href="{{ url('/posts/' . $post->slug) }}" class="block w-full h-48 bg-gray-100 overflow-hidden relative">
                    @if($post->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-black flex items-center justify-center">
                            <span class="text-gray-500 font-serif italic text-sm">No image</span>
                        </div>
                    @endif
                    <!-- Category Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur-sm text-gray-900 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-sm shadow-sm">
                            {{ $post->category->cate_name ?? 'Uncategorized' }}
                        </span>
                    </div>
                </a>
                
                <!-- Body -->
                <div class="p-6 flex-1 flex flex-col">
                    <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 leading-tight">
                        <a href="{{ url('/posts/' . $post->slug) }}" class="hover:text-blue-600 transition">
                            {{ $post->title }}
                        </a>
                    </h2>
                    
                    <p class="text-gray-500 text-sm mb-6 flex-1 line-clamp-3">
                        {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                    </p>
                    
                    <!-- Meta -->
                    <div class="flex items-center justify-between text-xs text-gray-500 border-t border-gray-100 pt-4 mt-auto">
                        <span class="font-medium text-gray-900">{{ $post->creator->name ?? $post->creator->full_name ?? 'Unknown' }}</span>
                        <span>{{ $post->created_at->format('M j, Y') }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
