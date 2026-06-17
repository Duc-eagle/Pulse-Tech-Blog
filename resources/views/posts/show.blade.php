@extends('layouts.app')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
    <header class="mb-16 text-center">
        <div class="mb-8">
            <span class="inline-block text-sm font-bold text-gray-900 uppercase tracking-widest border-b-2 border-gray-900 pb-1">
                {{ $post->category->cate_name ?? 'Uncategorized' }}
            </span>
        </div>
        <h1 class="text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-gray-900 leading-tight mb-10">
            {{ $post->title }}
        </h1>
        <div class="flex items-center justify-center text-gray-600 font-serif italic text-lg mb-6">
            <span>By <span class="font-medium text-gray-900 not-italic">{{ $post->creator->name ?? $post->creator->full_name ?? 'Unknown' }}</span></span>
            <span class="mx-3 text-gray-400">&middot;</span>
            <span>{{ $post->created_at->format('F j, Y') }}</span>
        </div>

        <div class="flex items-center justify-center mb-8">
            @auth
                <form action="{{ route('posts.save', $post->id) }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-50 border border-gray-200 text-red-500 hover:bg-gray-100 transform hover:scale-110 transition duration-150 focus:outline-none">
                        @if(auth()->user()->savedPosts->contains($post->id))
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        @endif
                    </button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-50 border border-gray-200 text-gray-400 hover:text-red-500 hover:bg-gray-100 transform hover:scale-110 transition duration-150 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </a>
            @endguest
        </div>
    </header>

    @if($post->thumbnail)
    <figure class="mb-16">
        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-auto rounded-sm">
    </figure>
    @endif

    <div class="prose prose-lg md:prose-xl max-w-none font-serif text-gray-800 mx-auto leading-relaxed">
        {!! $post->content !!}
    </div>

    <hr class="my-12 border-gray-200">
    <div class="max-w-3xl mx-auto">
        <h3 class="text-2xl font-serif font-bold mb-8">Comments ({{ $post->comments->count() }})</h3>
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-md font-medium">
                {{ session('success') }}
            </div>
        @endif

        @auth
            <form action="{{ route('comments.store', $post->id) }}" method="POST" class="mb-12">
                @csrf
                <textarea name="content" rows="3" placeholder="Add to the discussion..." class="w-full border-gray-300 rounded-lg focus:ring-black focus:border-black resize-none"></textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <button type="submit" class="bg-black text-white rounded-full px-6 py-2 mt-2 font-medium hover:bg-gray-800 transition">Post Comment</button>
            </form>
        @else
            <p class="text-gray-600 mb-12">Please <a href="{{ route('login') }}" class="underline font-semibold text-black">log in</a> to join the discussion.</p>
        @endauth

        <div class="space-y-8">
            @foreach($post->comments as $comment)
                <div class="border-b border-gray-100 pb-8 last:border-0">
                    <div class="mb-2">
                        <span class="font-bold text-gray-900">{{ $comment->user->user_name ?? $comment->user->full_name ?? 'Unknown' }}</span>
                        <span class="text-sm text-gray-400 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-700">{{ $comment->content }}</p>
                </div>
            @endforeach
        </div>
    </div>
</article>
@endsection
