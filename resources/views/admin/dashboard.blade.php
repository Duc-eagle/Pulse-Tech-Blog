@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-8 uppercase tracking-wider text-black">Dashboard Overview</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <div class="bg-white border border-gray-200 p-6 rounded-lg shadow-sm flex flex-col justify-center items-center">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Total Posts</span>
        <span class="text-4xl font-bold text-black">{{ $stats['posts'] }}</span>
    </div>
    <div class="bg-white border border-gray-200 p-6 rounded-lg shadow-sm flex flex-col justify-center items-center">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Total Views</span>
        <span class="text-4xl font-bold text-black">{{ $stats['views'] }}</span>
    </div>
    <div class="bg-white border border-gray-200 p-6 rounded-lg shadow-sm flex flex-col justify-center items-center">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Total Users</span>
        <span class="text-4xl font-bold text-black">{{ $stats['users'] }}</span>
    </div>
    <div class="bg-white border border-gray-200 p-6 rounded-lg shadow-sm flex flex-col justify-center items-center">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Total Comments</span>
        <span class="text-4xl font-bold text-black">{{ $stats['comments'] }}</span>
    </div>
</div>

<h2 class="text-lg font-bold mb-4 uppercase tracking-wide border-b pb-2">Recently Published</h2>

<div class="bg-white border-2 border-black rounded-none">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-black">
                <th class="p-4 font-bold uppercase tracking-wider border-r-2 border-black">Title</th>
                <th class="p-4 font-bold uppercase tracking-wider border-r-2 border-black">Author</th>
                <th class="p-4 font-bold uppercase tracking-wider border-r-2 border-black">Category</th>
                <th class="p-4 font-bold uppercase tracking-wider border-r-2 border-black">Date</th>
                <th class="p-4 font-bold uppercase tracking-wider">Views</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentPosts as $post)
                <tr class="border-b border-gray-300 hover:bg-gray-50">
                    <td class="p-4 border-r-2 border-black">{{ Str::limit($post->title, 50) }}</td>
                    <td class="p-4 border-r-2 border-black">{{ $post->creator->full_name ?? 'N/A' }}</td>
                    <td class="p-4 border-r-2 border-black">{{ $post->category->cate_name ?? 'N/A' }}</td>
                    <td class="p-4 border-r-2 border-black">{{ $post->created_at->format('Y-m-d') }}</td>
                    <td class="p-4">{{ $post->view_count }}</td>
                </tr>
            @endforeach
            @if($recentPosts->isEmpty())
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500 font-bold uppercase tracking-widest">No recent posts found.</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-12">
    <div>
        <h2 class="text-lg font-bold mb-4 uppercase tracking-wide border-b pb-2">Most Viewed Posts</h2>
        <div class="bg-white border-2 border-black rounded-none">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b-2 border-black">
                        <th class="p-4 font-bold uppercase tracking-wider border-r-2 border-black">Title</th>
                        <th class="p-4 font-bold uppercase tracking-wider">Views</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topViewed as $post)
                        <tr class="border-b border-gray-300 hover:bg-gray-50">
                            <td class="p-4 border-r-2 border-black">{{ Str::limit($post->title, 50) }}</td>
                            <td class="p-4">{{ $post->view_count }}</td>
                        </tr>
                    @endforeach
                    @if($topViewed->isEmpty())
                        <tr><td colspan="2" class="p-8 text-center text-gray-500 font-bold uppercase tracking-widest">No posts found.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    
    <div>
        <h2 class="text-lg font-bold mb-4 uppercase tracking-wide border-b pb-2">Most Commented Posts</h2>
        <div class="bg-white border-2 border-black rounded-none">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b-2 border-black">
                        <th class="p-4 font-bold uppercase tracking-wider border-r-2 border-black">Title</th>
                        <th class="p-4 font-bold uppercase tracking-wider">Comments</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topCommented as $post)
                        <tr class="border-b border-gray-300 hover:bg-gray-50">
                            <td class="p-4 border-r-2 border-black">{{ Str::limit($post->title, 50) }}</td>
                            <td class="p-4">{{ $post->comments_count }}</td>
                        </tr>
                    @endforeach
                    @if($topCommented->isEmpty())
                        <tr><td colspan="2" class="p-8 text-center text-gray-500 font-bold uppercase tracking-widest">No posts found.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
