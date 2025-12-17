@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="min-h-screen bg-gray-900 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent mb-2">
                My Profile
            </h1>
            <p class="text-gray-400">View your account information</p>
        </div>

        <!-- Profile Card -->
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-700/50 overflow-hidden">
            <div class="p-8">
                <!-- Profile Picture Section -->
                <div class="flex flex-col items-center mb-8 pb-8 border-b border-gray-700/50">
                    <div class="relative mb-4">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                 alt="Profile Picture" 
                                 class="h-32 w-32 rounded-full object-cover border-4 border-cyan-500/50 shadow-xl">
                        @else
                            <div class="h-32 w-32 rounded-full bg-gradient-to-br from-cyan-500 via-blue-500 to-cyan-600 flex items-center justify-center text-white text-5xl font-bold border-4 border-cyan-500/50 shadow-xl">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-1">{{ auth()->user()->name }}</h2>
                    <p class="text-gray-400">{{ auth()->user()->email }}</p>
                </div>

                <!-- User Information -->
                <div class="space-y-6">
                    <!-- Name -->
                    <div class="bg-gray-700/30 rounded-xl p-4 border border-gray-600/30">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                        <p class="text-white text-lg font-semibold">{{ auth()->user()->name }}</p>
                    </div>

                    <!-- Email -->
                    <div class="bg-gray-700/30 rounded-xl p-4 border border-gray-600/30">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                        <p class="text-white text-lg font-semibold">{{ auth()->user()->email }}</p>
                    </div>

                    <!-- Role -->
                    <div class="bg-gray-700/30 rounded-xl p-4 border border-gray-600/30">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Role</label>
                        <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-cyan-500/20 via-blue-500/20 to-cyan-600/20 text-cyan-400 border border-cyan-500/30 rounded-lg font-semibold">
                            {{ ucfirst(auth()->user()->role) }}
                        </div>
                    </div>

                    <!-- Account Created -->
                    <div class="bg-gray-700/30 rounded-xl p-4 border border-gray-600/30">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Member Since</label>
                        <p class="text-white text-lg font-semibold">{{ auth()->user()->created_at->format('F d, Y') }}</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-4 mt-8 pt-8 border-t border-gray-700/50">
                    <a href="{{ route('profile.edit') }}" class="flex-1 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white px-6 py-3 rounded-xl hover:from-cyan-600 hover:via-blue-600 hover:to-cyan-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-200 text-center">
                        Edit Profile
                    </a>
                    <a href="{{ route('home') }}" class="flex-1 bg-gray-700/50 text-white px-6 py-3 rounded-xl hover:bg-gray-700 font-semibold border border-gray-600/50 transition-all duration-200 text-center">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

