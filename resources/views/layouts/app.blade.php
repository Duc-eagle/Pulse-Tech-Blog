<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechPulse Blog</title>
    <!-- Fallback to Tailwind CDN to bypass local Node.js compilation errors -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <!-- Simple Navbar -->
    <nav class="bg-white shadow-sm py-4">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-blue-600">TechPulse</a>
                
                <div class="hidden md:flex space-x-6 ml-10">
                    <div x-data="{ open: false }" class="relative z-40">
                        <button @click="open = !open" @click.outside="open = false" class="text-gray-600 hover:text-black font-medium focus:outline-none flex items-center">
                            Categories
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" style="display: none;" x-transition class="absolute left-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-1 z-50">
                            @foreach(\App\Models\Category::all() as $cat)
                                <a href="{{ route('home', ['category' => $cat->slug ?? $cat->id]) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">{{ $cat->name ?? $cat->cate_name }}</a>
                            @endforeach
                        </div>
                    </div>

                    <div x-data="{ open: false }" class="relative z-40">
                        <button @click="open = !open" @click.outside="open = false" class="text-gray-600 hover:text-black font-medium focus:outline-none flex items-center">
                            Tags
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" style="display: none;" x-transition class="absolute left-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-1 z-50">
                            @foreach(\App\Models\Tag::all() as $tag)
                                <a href="{{ route('home', ['tag' => $tag->slug ?? $tag->id]) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">#{{ $tag->name ?? $tag->tag_name }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div>
                @auth
                    <div x-data="{ open: false }" class="relative ml-4">
                        <button @click="open = !open" @click.outside="open = false" class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 text-gray-600 hover:bg-gray-300 hover:text-black transition duration-150 ease-in-out focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>

                        <div x-show="open" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-black">
                                Profile
                            </a>
                            
                            <a href="{{ route('posts.saved') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-black">
                                Saved Articles
                            </a>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-black">
                                    Logout
                                </a>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-black mr-4">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Simple Footer -->
    <footer class="bg-white border-t py-6 text-center text-gray-500 mt-12">
        <p>&copy; {{ date('Y') }} TechPulse. All rights reserved.</p>
    </footer>
</body>
</html>
