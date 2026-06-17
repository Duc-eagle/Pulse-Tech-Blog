<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TechPulse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-300 flex items-center justify-center min-h-screen py-10 p-4">
    <div class="bg-white w-full max-w-md p-10 shadow-lg">
        <h1 class="text-2xl md:text-3xl font-bold text-center mb-8 text-black">Get Started</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Full Name -->
            <div>
                <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required autofocus autocomplete="name" placeholder="Full Name"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('full_name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Username -->
            <div>
                <input id="user_name" type="text" name="user_name" value="{{ old('user_name') }}" required autocomplete="username" placeholder="Username"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('user_name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address -->
            <div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Email"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Password"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('phone')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Address -->
            <div>
                <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Address"
                       class="w-full px-4 py-3 rounded-full border border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-600 focus:border-gray-600 placeholder-gray-500 text-gray-900">
                @error('address')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-gray-300 text-black font-medium py-3 rounded-full hover:bg-gray-400 transition duration-200 mt-4">
                Submit
            </button>
        </form>

        <div class="mt-8">
            <a href="{{ route('login') }}" class="block w-full text-center border border-gray-500 text-black font-medium py-3 rounded-full hover:bg-gray-50 transition duration-200">
                I already have an account
            </a>
        </div>
    </div>
</body>
</html>
