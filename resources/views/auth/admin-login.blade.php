<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Access - TechPulse</title>
    <!-- Fallback to Tailwind CDN to bypass local Node.js compilation errors -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-sans antialiased flex items-center justify-center min-h-screen">

    <div class="w-full max-w-lg bg-white text-black border-4 border-white p-10 rounded-none shadow-[12px_12px_0_0_rgba(255,255,255,0.2)]">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-black uppercase tracking-widest border-b-4 border-black inline-block pb-2">TechPulse</h1>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 font-bold text-green-600" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-8">
                <label for="email" class="block font-black uppercase tracking-wider mb-2">Email</label>
                <input id="email" class="block w-full p-4 bg-gray-100 border-2 border-black rounded-none focus:bg-white focus:outline-none transition-colors" type="email" name="email" value="{{ old('email') }}" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 font-bold" />
            </div>

            <!-- Password -->
            <div class="mb-8">
                <label for="password" class="block font-black uppercase tracking-wider mb-2">Password</label>
                <input id="password" class="block w-full p-4 bg-gray-100 border-2 border-black rounded-none focus:bg-white focus:outline-none transition-colors" type="password" name="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 font-bold" />
            </div>

            <button type="submit" class="w-full bg-black text-white p-4 font-black uppercase tracking-widest border-4 border-black hover:bg-white hover:text-black transition-colors duration-300 mt-4">
                Login
            </button>
        </form>


    </div>

</body>
</html>
