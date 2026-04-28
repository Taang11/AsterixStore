<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AsterixStore') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            light: '#2563EB', // Vibrant Blue
                            DEFAULT: '#1E3A8A', // Deep Royal Navy
                            dark: '#172554',
                        },
                        gold: {
                            light: '#FCD34D',
                            DEFAULT: '#F59E0B', // Modern Amber/Gold
                            dark: '#D97706',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Custom scrollbar for an elegant feel */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans min-h-screen flex flex-col">
    <div id="app" class="flex-grow flex flex-col">
        <!-- Colorful Modern Navbar -->
        <header class="bg-navy shadow-lg sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ url('/') }}" class="text-2xl font-black tracking-tight flex items-baseline group">
                            <span class="inline-block group-hover:bg-clip-text group-hover:text-transparent group-hover:bg-gradient-to-r group-hover:from-gold-light group-hover:to-gold transition-all duration-500">
    <span class="text-white font-black">Asterix</span><span class="text-gold font-black">Store</span>
</span>
<span class="text-gold ml-0.5 group-hover:text-white transition-colors duration-500">.</span>
                        </a>
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="flex-1 max-w-lg mx-8 hidden md:block">
                        <form action="/products" method="GET" class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400 group-focus-within:text-navy transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" 
                                   class="block w-full pl-10 pr-3 py-2 border border-transparent rounded-lg leading-5 bg-white/10 text-white placeholder-gray-300 focus:outline-none focus:bg-white focus:text-navy focus:ring-2 focus:ring-gold sm:text-sm transition-all duration-300">
                        </form>
                    </div>

                    <!-- Navigation Links -->
                    <div class="flex items-center space-x-6">
                        <a href="/products" class="text-sm font-semibold text-gray-200 hover:text-gold transition-colors">
                            Products
                        </a>
                        <a href="/cart_items" class="text-sm font-semibold text-gray-200 hover:text-gold transition-colors">
                            Cart
                        </a>
                        <a href="/orders" class="text-sm font-semibold text-gray-200 hover:text-gold transition-colors">
                            Orders
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="bg-navy-dark border-t border-navy">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-400">&copy; {{ date('Y') }} AsterixStore Inc. All rights reserved.</p>
                <div class="mt-4 md:mt-0 flex space-x-6">
                    <a href="#" class="text-sm text-gray-400 hover:text-gold transition-colors">Privacy Policy</a>
                    <a href="#" class="text-sm text-gray-400 hover:text-gold transition-colors">Terms of Service</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
