<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Taskmaster</title>
    {{-- PERUBAHAN DI SINI: Tambahkan link untuk favicon Anda --}}
    <link rel="icon" href="{{ asset('image/logo-unimus-981x1024.png') }}" type="image/png">

    <!-- Fonts: Menggunakan Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons: Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Scripts & Styles: Menggunakan Vite (Cara Standar Laravel) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AlpineJS untuk interaktivitas -->
    {{-- Plugin Persist untuk menyimpan state sidebar di localStorage --}}
    <script src="https://cdn.jsdelivr.net/npm/@alpinejs/persist@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        [x-cloak] { display: none !important; }
        .transition-all { transition: all 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-gray-100">

    {{-- 
        PENAMBAHAN LOGIKA SIDEBAR:
        - x-data mendefinisikan state awal sidebar.
        - $persist(true) akan menyimpan state 'sidebarOpen' di browser, jadi tidak akan reset saat refresh.
        - 'lg:w-64': sidebar akan memiliki lebar 64 di layar besar.
        - 'w-20': sidebar akan menyempit menjadi lebar 20 saat ditutup di layar besar.
    --}}
    <div x-data="{ sidebarOpen: $persist(true) }" class="flex h-screen bg-gray-200">
        
        <!-- Sidebar -->
        <aside 
            class="flex-shrink-0 bg-[#1e293b] text-white transition-all duration-300"
            :class="sidebarOpen ? 'w-64' : 'w-20'">
            
            <div class="flex flex-col h-full">
                {{-- PERUBAHAN: Mengganti teks dengan logo --}}
                <div class="flex items-center justify-center h-20 p-4 border-b border-gray-700">
                    <img src="{{ asset('image/logo-unimus-981x1024.png') }}" alt="Univ Logo" 
                         class="transition-all duration-300"
                         :class="sidebarOpen ? 'max-h-12' : 'max-h-10'">
                </div>

                <nav class="flex-1 px-2 py-4 space-y-2">
                    <a href="{{ route('dashboard') }}" title="Dashboard" class="flex items-center justify-center lg:justify-start px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
                        <i class="w-6 text-center fas fa-home-alt"></i>
                        <span class="ml-3" x-show="sidebarOpen">Dashboard</span>
                    </a>
                    <a href="{{ route('tasks.index') }}" title="Tugas" class="flex items-center justify-center lg:justify-start px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-gray-700 {{ request()->routeIs('tasks.*') ? 'bg-gray-700' : '' }}">
                        <i class="w-6 text-center fas fa-tasks"></i>
                        <span class="ml-3" x-show="sidebarOpen">Tugas</span>
                    </a>

                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('team.index') }}" title="Anggota Mahasiswa" class="flex items-center justify-center lg:justify-start px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-gray-700 {{ request()->routeIs('team.*') ? 'bg-gray-700' : '' }}">
                        <i class="w-6 text-center fas fa-users"></i>
                        <span class="ml-3" x-show="sidebarOpen">Anggota Mahasiswa</span>
                    </a>
                    <a href="{{ route('analytics.index') }}" title="Analytics" class="flex items-center justify-center lg:justify-start px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-gray-700 {{ request()->routeIs('analytics.*') ? 'bg-gray-700' : '' }}">
                        <i class="w-6 text-center fas fa-chart-pie"></i>
                        <span class="ml-3" x-show="sidebarOpen">Analytics</span>
                    </a>
                    @endif
                </nav>

                <div class="p-2 mt-auto border-t border-gray-700">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Logout" class="w-full flex items-center justify-center lg:justify-start px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-gray-700">
                            <i class="w-6 text-center fas fa-sign-out-alt"></i>
                            <span class="ml-3" x-show="sidebarOpen">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Header -->
            <header class="flex items-center justify-between p-4 bg-white shadow-sm">
                <div class="flex items-center gap-4">
                    <!-- Tombol Hamburger yang selalu ada -->
                    <button @click.stop="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                    <!-- Judul Halaman dinamis -->
                    <h1 class="text-2xl font-bold text-gray-800">@yield('header', 'Dashboard')</h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                    <!-- User Profile Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="focus:outline-none">
                            <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=60a5fa&color=FFFFFF' }}" alt="{{ Auth::user()->name }}" class="object-cover w-10 h-10 rounded-full">
                        </button>
                        
                        <div x-cloak x-show="open" @click.away="open = false" class="absolute right-0 z-10 w-48 py-1 mt-2 bg-white border rounded-md shadow-lg">
                            <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                <p class="font-semibold">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->isAdmin() ? 'Admin Role' : 'User Role' }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 p-6 overflow-x-hidden overflow-y-auto bg-gray-100">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="px-4 py-5 text-xs text-center text-gray-500 bg-white border-t">
                <p>Copyright &copy; {{ date('Y') }} Fadel Ardyatama Muflih</p>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
