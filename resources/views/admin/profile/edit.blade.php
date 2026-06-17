@extends('layouts.admin')

@section('header', 'My Profile')

@section('content')
<h1 class="text-2xl font-bold mb-8 uppercase tracking-wider text-black">My Profile</h1>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mb-4 rounded-none">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mb-4 rounded-none">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Profile Info Card -->
<div class="bg-white border-2 border-black p-6 mb-8 rounded-none">
    <h2 class="text-xl font-bold mb-4 uppercase">Profile Info</h2>
    <form method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        @method('PATCH')
        
        <div class="mb-4">
            <label class="block font-bold mb-2 uppercase text-sm">Full Name</label>
            <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" class="w-full border-2 border-black p-2 outline-none focus:ring-0">
        </div>
        
        <div class="mb-4">
            <label class="block font-bold mb-2 uppercase text-sm">Username</label>
            <input type="text" name="user_name" value="{{ old('user_name', $user->user_name) }}" class="w-full border-2 border-black p-2 outline-none focus:ring-0">
        </div>
        
        <div class="mb-4">
            <label class="block font-bold mb-2 uppercase text-sm text-gray-500">Email (Readonly)</label>
            <input type="email" value="{{ $user->email }}" class="w-full border-2 border-gray-300 bg-gray-100 p-2 outline-none text-gray-500 cursor-not-allowed" disabled>
        </div>
        
        <div class="mb-4">
            <label class="block font-bold mb-2 uppercase text-sm">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border-2 border-black p-2 outline-none focus:ring-0">
        </div>
        
        <div class="mb-6">
            <label class="block font-bold mb-2 uppercase text-sm">Address</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full border-2 border-black p-2 outline-none focus:ring-0">
        </div>
        
        <button type="submit" class="bg-black text-white px-6 py-2 font-bold uppercase border-2 border-black hover:bg-white hover:text-black transition">Save Changes</button>
    </form>
</div>

<!-- Password Update Card -->
<div class="bg-white border-2 border-black p-6 rounded-none">
    <h2 class="text-xl font-bold mb-4 uppercase">Update Password</h2>
    <form method="POST" action="{{ route('admin.profile.password') }}">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block font-bold mb-2 uppercase text-sm">Current Password</label>
            <input type="password" name="current_password" class="w-full border-2 border-black p-2 outline-none focus:ring-0">
        </div>
        
        <div class="mb-4">
            <label class="block font-bold mb-2 uppercase text-sm">New Password</label>
            <input type="password" name="password" class="w-full border-2 border-black p-2 outline-none focus:ring-0">
        </div>
        
        <div class="mb-6">
            <label class="block font-bold mb-2 uppercase text-sm">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border-2 border-black p-2 outline-none focus:ring-0">
        </div>
        
        <button type="submit" class="bg-black text-white px-6 py-2 font-bold uppercase border-2 border-black hover:bg-white hover:text-black transition">Update Password</button>
    </form>
</div>
@endsection
