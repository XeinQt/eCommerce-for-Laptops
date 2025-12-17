<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-900">
    <div class="flex h-screen overflow-hidden bg-gray-900">
        <!-- Sidebar -->
        <aside class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-72">
                <div class="flex flex-col flex-grow bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 pt-8 pb-6 overflow-y-auto shadow-2xl border-r border-gray-700">
                    <!-- Logo/Brand Section -->
                    <div class="flex items-center flex-shrink-0 px-6 mb-8">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 backdrop-blur-sm p-2.5 rounded-xl shadow-lg border border-cyan-500/30">
                                <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-white text-2xl font-bold tracking-tight">💻 TechLap</h1>
                                <p class="text-cyan-300 text-xs font-medium">Admin Control Center</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation -->
                    <div class="flex-1 flex flex-col px-4">
                        <nav class="flex-1 space-y-2">
                            <a href="{{ route('admin.dashboard') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 ease-in-out @if(request()->routeIs('admin.dashboard')) bg-cyan-500/20 text-white shadow-lg backdrop-blur-sm border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-cyan-400 rounded-r-full @if(request()->routeIs('admin.dashboard')) opacity-100 @else opacity-0 group-hover:opacity-50 @endif transition-opacity duration-200"></div>
                                <svg class="mr-4 h-5 w-5 flex-shrink-0 @if(request()->routeIs('admin.dashboard')) text-white @else text-gray-400 group-hover:text-cyan-400 @endif transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <span class="flex-1">Dashboard</span>
                                @if(request()->routeIs('admin.dashboard'))
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                @endif
                            </a>
                            
                            <a href="{{ route('admin.products.index') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 ease-in-out @if(request()->routeIs('admin.products.*')) bg-cyan-500/20 text-white shadow-lg backdrop-blur-sm border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-white rounded-r-full @if(request()->routeIs('admin.products.*')) opacity-100 @else opacity-0 group-hover:opacity-50 @endif transition-opacity duration-200"></div>
                                <svg class="mr-4 h-5 w-5 flex-shrink-0 @if(request()->routeIs('admin.products.*')) text-white @else text-gray-400 group-hover:text-cyan-400 @endif transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <span class="flex-1">Products</span>
                                @if(request()->routeIs('admin.products.*'))
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                @endif
                            </a>
                            
                            <a href="{{ route('admin.orders.index') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 ease-in-out @if(request()->routeIs('admin.orders.*')) bg-cyan-500/20 text-white shadow-lg backdrop-blur-sm border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-white rounded-r-full @if(request()->routeIs('admin.orders.*')) opacity-100 @else opacity-0 group-hover:opacity-50 @endif transition-opacity duration-200"></div>
                                <svg class="mr-4 h-5 w-5 flex-shrink-0 @if(request()->routeIs('admin.orders.*')) text-white @else text-indigo-300 group-hover:text-white @endif transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                                <span class="flex-1">Orders</span>
                                @if(request()->routeIs('admin.orders.*'))
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                @endif
                            </a>
                            
                            <a href="{{ route('admin.users.index') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 ease-in-out @if(request()->routeIs('admin.users.*')) bg-cyan-500/20 text-white shadow-lg backdrop-blur-sm border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-white rounded-r-full @if(request()->routeIs('admin.users.*')) opacity-100 @else opacity-0 group-hover:opacity-50 @endif transition-opacity duration-200"></div>
                                <svg class="mr-4 h-5 w-5 flex-shrink-0 @if(request()->routeIs('admin.users.*')) text-white @else text-indigo-300 group-hover:text-white @endif transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="flex-1">Users</span>
                                @if(request()->routeIs('admin.users.*'))
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                @endif
                            </a>
                            
                            <a href="{{ route('admin.reports') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 ease-in-out @if(request()->routeIs('admin.reports')) bg-cyan-500/20 text-white shadow-lg backdrop-blur-sm border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-white rounded-r-full @if(request()->routeIs('admin.reports')) opacity-100 @else opacity-0 group-hover:opacity-50 @endif transition-opacity duration-200"></div>
                                <svg class="mr-4 h-5 w-5 flex-shrink-0 @if(request()->routeIs('admin.reports')) text-white @else text-gray-400 group-hover:text-cyan-400 @endif transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <span class="flex-1">Reports</span>
                                @if(request()->routeIs('admin.reports'))
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                @endif
                            </a>
                            
                            <a href="{{ route('admin.profile') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 ease-in-out @if(request()->routeIs('admin.profile')) bg-cyan-500/20 text-white shadow-lg backdrop-blur-sm border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-white rounded-r-full @if(request()->routeIs('admin.profile')) opacity-100 @else opacity-0 group-hover:opacity-50 @endif transition-opacity duration-200"></div>
                                <svg class="mr-4 h-5 w-5 flex-shrink-0 @if(request()->routeIs('admin.profile')) text-white @else text-indigo-300 group-hover:text-white @endif transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="flex-1">Profile</span>
                                @if(request()->routeIs('admin.profile'))
                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                @endif
                            </a>
                        </nav>
                        
                        <!-- User Info Section -->
                        <div class="mt-8 pt-6 border-t border-gray-700">
                            <a href="{{ route('admin.profile') }}" class="block px-4 hover:bg-gray-700/50 rounded-lg transition-colors duration-200 group">
                                <div class="flex items-center space-x-3 mb-3">
                                    @if(auth()->user()->profile_picture)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                             alt="{{ auth()->user()->name }}" 
                                             class="h-10 w-10 rounded-full object-cover border-2 border-white/20 shadow-lg group-hover:border-white/40 transition-all duration-200">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center text-white font-bold text-sm shadow-lg group-hover:scale-105 transition-transform duration-200">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-white text-sm font-semibold truncate group-hover:text-cyan-300 transition-colors duration-200">{{ auth()->user()->name }}</p>
                                        <p class="text-gray-400 text-xs truncate">{{ auth()->user()->email }}</p>
                                    </div>
                                    <svg class="h-4 w-4 text-gray-400 opacity-0 group-hover:opacity-100 group-hover:text-cyan-400 transition-all duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex flex-col w-0 flex-1 overflow-hidden">
            <!-- Top navigation -->
            <div class="relative z-10 flex-shrink-0 flex h-20 bg-gray-800 shadow-lg border-b border-gray-700">
                <div class="flex-1 px-6 flex justify-between items-center">
                    <div class="flex items-center">
                        <button class="md:hidden text-gray-400 hover:text-cyan-400 focus:outline-none focus:text-cyan-400 transition-colors duration-200" id="sidebar-toggle">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div class="hidden md:block ml-4">
                            <h2 class="text-2xl font-bold text-white">@yield('title', 'Dashboard')</h2>
                            <p class="text-sm text-gray-400">Welcome back, {{ auth()->user()->name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="flex items-center px-4 py-2 text-sm font-medium text-gray-300 hover:text-cyan-400 hover:bg-gray-700 rounded-lg transition-all duration-200">
                            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            View Site
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none bg-gray-900">
                <div class="py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile sidebar -->
    <div id="mobile-sidebar" class="hidden fixed inset-0 z-40 md:hidden">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 backdrop-blur-sm transition-opacity duration-300" id="sidebar-backdrop"></div>
        <div class="relative flex-1 flex flex-col max-w-xs w-full bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 shadow-2xl border-r border-gray-700">
            <div class="absolute top-0 right-0 -mr-12 pt-2">
                <button class="ml-1 flex items-center justify-center h-10 w-10 rounded-full bg-white/10 backdrop-blur-sm text-white hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white transition-all duration-200" id="sidebar-close">
                    <span class="sr-only">Close sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="flex-1 h-0 pt-8 pb-4 overflow-y-auto">
                <div class="flex-shrink-0 flex items-center px-6 mb-8">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 backdrop-blur-sm p-2.5 rounded-xl shadow-lg border border-cyan-500/30">
                            <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-white text-2xl font-bold tracking-tight">💻 TechLap</h1>
                            <p class="text-cyan-300 text-xs font-medium">Admin Control Center</p>
                        </div>
                    </div>
                </div>
                <nav class="px-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 @if(request()->routeIs('admin.dashboard')) bg-cyan-500/20 text-white shadow-lg border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                        <svg class="mr-4 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 @if(request()->routeIs('admin.products.*')) bg-cyan-500/20 text-white shadow-lg border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                        <svg class="mr-4 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Products
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 @if(request()->routeIs('admin.orders.*')) bg-cyan-500/20 text-white shadow-lg border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                        <svg class="mr-4 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        Orders
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="group relative flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl transition-all duration-200 @if(request()->routeIs('admin.users.*')) bg-cyan-500/20 text-white shadow-lg border border-cyan-500/30 @else text-gray-300 hover:bg-gray-700/50 hover:text-cyan-400 @endif">
                        <svg class="mr-4 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Users
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.remove('hidden');
        });
        document.getElementById('sidebar-close')?.addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.add('hidden');
        });
        document.getElementById('sidebar-backdrop')?.addEventListener('click', function() {
            document.getElementById('mobile-sidebar').classList.add('hidden');
        });
    </script>
    
    <!-- Global SweetAlert for Delete Confirmations -->
    <script>
        // Handle all delete forms with SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    const formData = new FormData(form);
                    const action = form.getAttribute('action');
                    
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel',
                        background: '#1f2937',
                        color: '#ffffff',
                        customClass: {
                            popup: 'border border-red-500/30',
                            confirmButton: 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700',
                            cancelButton: 'bg-gray-600 hover:bg-gray-700'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
    
    @stack('scripts')
    
    <!-- SweetAlert2 for Flash Messages -->
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#06b6d4',
                background: '#1f2937',
                color: '#ffffff',
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'border border-cyan-500/30',
                    confirmButton: 'bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600'
                }
            });
        </script>
    @endif
    
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#ef4444',
                background: '#1f2937',
                color: '#ffffff',
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'border border-red-500/30',
                    confirmButton: 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700'
                }
            });
        </script>
    @endif
</body>
</html>

