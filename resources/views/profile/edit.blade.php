@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-md font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-md font-medium">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="space-y-8">
        <!-- Card 1 (Profile Information) -->
        <div class="bg-white p-8 md:p-10 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Profile Information</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- Email (Readonly) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" value="{{ $user->email }}" readonly class="w-full px-4 py-3 rounded-full border border-gray-300 bg-gray-100 text-gray-500 focus:outline-none cursor-not-allowed">
                </div>

                <!-- Full Name -->
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400 text-gray-900">
                </div>

                <!-- Username -->
                <div>
                    <label for="user_name" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input id="user_name" type="text" name="user_name" value="{{ old('user_name', $user->user_name) }}" required class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400 text-gray-900">
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400 text-gray-900">
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400 text-gray-900">
                </div>

                <div class="pt-4">
                    <button type="submit" class="bg-gray-200 text-black font-semibold px-8 py-3 rounded-full hover:bg-gray-300 transition duration-200">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Card 2 (Update Password) -->
        <div class="bg-white p-8 md:p-10 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Update Password</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                    <input id="current_password" type="password" name="current_password" required class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400 text-gray-900">
                </div>

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                    <input id="password" type="password" name="password" required class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400 text-gray-900">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400 text-gray-900">
                </div>

                <div class="pt-4">
                    <button type="submit" class="bg-gray-200 text-black font-semibold px-8 py-3 rounded-full hover:bg-gray-300 transition duration-200">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
