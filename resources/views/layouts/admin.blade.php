<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - TechPulse</title>
    <!-- Fallback to Tailwind CDN to bypass local Node.js compilation errors -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <div class="p-4 text-2xl font-bold border-b border-gray-800">
            TechPulse Admin
        </div>
        <nav class="flex-1 p-4 space-y-2">
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'author')
                <a href="{{ url('/admin/dashboard') }}" class="block py-2.5 px-4 transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-semibold rounded-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white rounded-md' }}">Dashboard</a>
                <a href="{{ route('admin.profile.edit') }}" class="block py-2.5 px-4 transition {{ request()->routeIs('admin.profile.edit') ? 'bg-blue-600 text-white font-semibold rounded-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white rounded-md' }}">My Profile</a>
                <a href="{{ route('admin.posts.index') }}" class="block py-2.5 px-4 transition {{ request()->routeIs('admin.posts.*') ? 'bg-blue-600 text-white font-semibold rounded-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white rounded-md' }}">Posts</a>
                <a href="{{ route('admin.comments.index') }}" class="block py-2.5 px-4 transition {{ request()->routeIs('admin.comments.*') ? 'bg-blue-600 text-white font-semibold rounded-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white rounded-md' }}">Comments</a>
            @endif

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 transition {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white font-semibold rounded-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white rounded-md' }}">Categories</a>
                <a href="{{ route('admin.tags.index') }}" class="block py-2.5 px-4 transition {{ request()->routeIs('admin.tags.*') ? 'bg-blue-600 text-white font-semibold rounded-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white rounded-md' }}">Tags</a>
                <a href="{{ route('admin.users.index') }}" class="block py-2.5 px-4 transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white font-semibold rounded-md' : 'text-gray-300 hover:bg-gray-800 hover:text-white rounded-md' }}">Users</a>
            @endif
        </nav>
        <div class="p-4 border-t border-gray-800">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full text-left py-2 px-4 rounded hover:bg-red-600 transition">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-y-auto">
        <!-- Top Header -->
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">
                @yield('header', 'Dashboard')
            </h2>
            <div class="text-gray-600">
                Welcome, {{ auth()->user()->full_name ?? 'Admin' }}
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
