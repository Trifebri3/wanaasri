<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - WAnA Impact Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#050a08',
                        forest_light: '#0c1a14',
                        orange_wana: '#d97d25',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex text-gray-800">

    <!-- Sidebar -->
    <aside class="w-64 bg-forest text-white flex-shrink-0 hidden md:flex flex-col border-r border-white/5">
        <div class="p-6 border-b border-white/5 flex items-center justify-between">
            <a href="{{ url('/') }}" target="_blank" class="flex items-center space-x-2">
                <span class="text-lg font-bold tracking-wider text-orange_wana">WAnA</span>
                <span class="text-xs text-gray-400">Admin</span>
            </a>
        </div>
        <nav class="flex-grow p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.news.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.news.*') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Berita (News)
            </a>
            <a href="{{ route('admin.teams.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.teams.*') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Anggota Tim (Team)
            </a>
            <a href="{{ route('admin.programs.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.programs.*') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Proyek & Program
            </a>
            <a href="{{ route('admin.impacts.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.impacts.*') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Dampak (Impact)
            </a>
            <a href="{{ route('admin.collaborators.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.collaborators.*') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Kolaborator (Partners)
            </a>
            <a href="{{ route('admin.activities.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.activities.*') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Kegiatan (Activities)
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium transition duration-150 {{ request()->routeIs('admin.galleries.*') ? 'bg-orange_wana text-white' : 'text-gray-300 hover:bg-white/5' }}">
                Galeri Visual (Gallery)
            </a>
        </nav>
        <div class="p-4 border-t border-white/5">
            <a href="{{ route('admin.logout') }}" class="flex items-center px-4 py-3 rounded-lg text-sm font-medium text-red-400 hover:bg-red-500/10 transition duration-150">
                Keluar (Logout)
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col min-w-0">
        
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 z-20">
            <div class="flex items-center">
                <button class="md:hidden p-2 text-gray-500 hover:text-gray-700 focus:outline-none mr-4" id="mobile-menu-btn">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-gray-800">@yield('page_title', 'Dashboard')</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="{{ url('/') }}" target="_blank" class="text-xs text-orange_wana font-semibold border border-orange_wana/30 hover:bg-orange_wana hover:text-white px-3 py-1.5 rounded transition">
                    Lihat Situs Publik
                </a>
                <span class="text-sm text-gray-600 font-medium">Hello, Admin</span>
            </div>
        </header>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-nav" class="fixed inset-0 z-40 md:hidden hidden">
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75" id="mobile-backdrop"></div>
            <div class="fixed inset-y-0 left-0 w-64 bg-forest text-white flex flex-col z-50">
                <div class="p-6 border-b border-white/5 flex items-center justify-between">
                    <span class="text-lg font-bold tracking-wider text-orange_wana">WAnA Admin</span>
                    <button class="text-gray-400 hover:text-white" id="close-mobile-btn">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <nav class="flex-grow p-4 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-orange_wana' : 'text-gray-300' }}">Dashboard</a>
                    <a href="{{ route('admin.news.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.news.*') ? 'bg-orange_wana' : 'text-gray-300' }}">Berita</a>
                    <a href="{{ route('admin.teams.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.teams.*') ? 'bg-orange_wana' : 'text-gray-300' }}">Anggota Tim</a>
                    <a href="{{ route('admin.programs.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.programs.*') ? 'bg-orange_wana' : 'text-gray-300' }}">Proyek & Program</a>
                    <a href="{{ route('admin.impacts.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.impacts.*') ? 'bg-orange_wana' : 'text-gray-300' }}">Dampak</a>
                    <a href="{{ route('admin.collaborators.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.collaborators.*') ? 'bg-orange_wana' : 'text-gray-300' }}">Kolaborator</a>
                    <a href="{{ route('admin.activities.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.activities.*') ? 'bg-orange_wana' : 'text-gray-300' }}">Kegiatan</a>
                    <a href="{{ route('admin.galleries.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.galleries.*') ? 'bg-orange_wana' : 'text-gray-300' }}">Galeri Visual</a>
                </nav>
                <div class="p-4 border-t border-white/5">
                    <a href="{{ route('admin.logout') }}" class="block text-center py-2 px-4 rounded-lg bg-red-600 text-white font-semibold text-sm">Logout</a>
                </div>
            </div>
        </div>

        <!-- Main Body -->
        <main class="flex-grow p-6 overflow-y-auto max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-lg flex items-center space-x-3 shadow-sm" id="success-alert">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 p-4 rounded-lg shadow-sm">
                    <div class="flex items-center space-x-3 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="text-sm font-semibold">Terdapat kesalahan input:</span>
                    </div>
                    <ul class="list-disc pl-8 space-y-1 text-sm font-light text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
        
    </div>

    <script>
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('close-mobile-btn');
        const mobileNav = document.getElementById('mobile-nav');
        const backdrop = document.getElementById('mobile-backdrop');
        const alertBox = document.getElementById('success-alert');

        if(mobileBtn && closeBtn && mobileNav && backdrop) {
            mobileBtn.addEventListener('click', () => mobileNav.classList.remove('hidden'));
            closeBtn.addEventListener('click', () => mobileNav.classList.add('hidden'));
            backdrop.addEventListener('click', () => mobileNav.classList.add('hidden'));
        }

        if(alertBox) {
            setTimeout(() => {
                alertBox.style.opacity = '0';
                alertBox.style.transition = 'opacity 0.5s ease-out';
                setTimeout(() => alertBox.remove(), 500);
            }, 4000);
        }
    </script>
</body>
</html>
