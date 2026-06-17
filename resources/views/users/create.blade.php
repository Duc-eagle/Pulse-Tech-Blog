@extends('layouts.admin')

@section('header', 'Create User')

@section('content')
<div class="max-w-3xl bg-white border-2 border-black p-8 rounded-none shadow-[4px_4px_0_0_rgba(0,0,0,1)]">
    <h3 class="text-2xl font-black uppercase mb-6 border-b-2 border-black pb-2">New User Details</h3>
    
    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
                <label for="full_name" class="block font-bold uppercase tracking-wider mb-2">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors" required>
                @error('full_name') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="user_name" class="block font-bold uppercase tracking-wider mb-2">Username</label>
                <input type="text" name="user_name" id="user_name" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors" required>
                @error('user_name') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block font-bold uppercase tracking-wider mb-2">Email</label>
                <input type="email" name="email" id="email" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors" required>
                @error('email') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block font-bold uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" id="password" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors" required>
                @error('password') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="phone" class="block font-bold uppercase tracking-wider mb-2">Phone</label>
                <input type="text" name="phone" id="phone" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors">
                @error('phone') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="role" class="block font-bold uppercase tracking-wider mb-2">Role</label>
                <select name="role" id="role" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors" required>
                    <option value="viewer">Viewer</option>
                    <option value="author">Author</option>
                    <option value="admin">Admin</option>
                </select>
                @error('role') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mb-6 mt-2">
            <label for="address" class="block font-bold uppercase tracking-wider mb-2">Address</label>
            <textarea name="address" id="address" rows="3" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors"></textarea>
            @error('address') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
        </div>

        <div class="mb-8">
            <label for="profile_picture" class="block font-bold uppercase tracking-wider mb-2">Profile Picture</label>
            <input type="file" name="profile_picture" id="profile_picture" class="w-full p-3 border-2 border-black rounded-none focus:outline-none focus:ring-0 focus:border-blue-600 transition-colors">
            @error('profile_picture') <p class="text-red-600 font-bold mt-2">{{ $message }}</p> @enderror
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="bg-black text-white px-8 py-3 font-bold uppercase border-2 border-black hover:bg-white hover:text-black transition-colors">Save User</button>
            <a href="{{ route('admin.users.index') }}" class="bg-white text-black px-8 py-3 font-bold uppercase border-2 border-black hover:bg-gray-100 transition-colors">Cancel</a>
        </div>
    </form>
</div>
@endsection
