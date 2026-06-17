<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechPulse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-300 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white w-full max-w-md p-10 shadow-lg">
        <h1 class="text-2xl md:text-3xl font-bold text-center uppercase mb-8 tracking-wide text-black">LOGIN</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Email"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-gray-300 text-black font-semibold py-3 rounded-full hover:bg-gray-400 transition duration-200 uppercase tracking-wide">
                LOGIN
            </button>
        </form>

        <div class="mt-6 text-center">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-gray-700 hover:text-black">
                    Forgot Password?
                </a>
            @endif
        </div>

        <div class="mt-8">
            <a href="{{ route('register') }}" class="block w-full text-center border border-gray-500 text-black font-medium py-3 rounded-full hover:bg-gray-50 transition duration-200">
                Create new account
            </a>
        </div>
    </div>
</body>
</html>
