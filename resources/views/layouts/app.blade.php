<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TripCart') }}</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Montserrat', sans-serif; }
            .sidebar-link { transition: all 0.2s; }
            .sidebar-link.active { background-color: #e0f2fe; color: #0369a1; font-weight: 700; }
            .sidebar-link:hover:not(.active) { background-color: #f1f5f9; }
            
            /* Mobile drawer */
            #mobile-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            #mobile-sidebar.open {
                transform: translateX(0);
            }
            #sidebar-overlay {
                display: none;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            #sidebar-overlay.open {
                display: block;
                opacity: 1;
            }

            @media print {
                .no-print { display: none !important; }
                main { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
                .print-only { display: block !important; }
            }
            .print-only { display: none; }
        </style>
    </head>
    <body class="antialiased text-gray-900 h-full bg-[#fafafa]" style="font-family: 'Montserrat', sans-serif;">

        <!-- Mobile Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 lg:hidden no-print" onclick="closeSidebar()"></div>

        <!-- Mobile Sidebar Drawer -->
        <aside id="mobile-sidebar" class="fixed left-0 top-0 h-full w-[280px] bg-white z-40 flex flex-col shadow-2xl lg:hidden no-print">
            <!-- Logo + Close -->
            <div class="h-[80px] flex items-center justify-between px-6 border-b border-gray-100">
                <a href="{{ route('dashboard') }}">
                    <img src="https://admin.tripcart.io/imagens/logo-black.png" alt="TripCart" class="h-9 object-contain" />
                </a>
                <button onclick="closeSidebar()" class="text-gray-400 hover:text-gray-700 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 py-6 px-4 overflow-y-auto flex flex-col gap-1">
                <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-4 px-5 py-4 rounded-2xl text-gray-600 font-semibold {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('users.index') }}" class="sidebar-link flex items-center gap-4 px-5 py-4 rounded-2xl text-gray-600 font-semibold {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Usuários
                </a>
                <a href="{{ route('cep.dashboard') }}" class="sidebar-link flex items-center gap-4 px-5 py-4 rounded-2xl text-gray-600 font-semibold {{ request()->routeIs('cep.dashboard') ? 'active' : '' }}">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Painel CEP
                </a>
            </div>
        </aside>

        <!-- Desktop Sidebar -->
        <aside class="hidden lg:flex w-[280px] bg-white h-screen border-r border-[#e5e7eb] flex-col fixed left-0 top-0 z-20 no-print shadow-[4px_0_24px_rgba(0,0,0,0.02)]">
            <!-- Logo -->
            <div class="h-[80px] flex items-center px-8 border-b border-gray-50">
                <a href="{{ route('dashboard') }}">
                    <img src="https://admin.tripcart.io/imagens/logo-black.png" alt="TripCart" class="h-10 object-contain" />
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 py-8 px-4 overflow-y-auto flex flex-col gap-2">
                <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-4 px-6 py-4 rounded-2xl text-gray-600 font-semibold {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('users.index') }}" class="sidebar-link flex items-center gap-4 px-6 py-4 rounded-2xl text-gray-600 font-semibold {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Usuários
                </a>
                <a href="{{ route('cep.dashboard') }}" class="sidebar-link flex items-center gap-4 px-6 py-4 rounded-2xl text-gray-600 font-semibold {{ request()->routeIs('cep.dashboard') ? 'active' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Painel CEP
                </a>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex flex-col lg:pl-[280px] min-h-screen">
            
            <!-- Top Header -->
            <header class="h-[80px] bg-white border-b border-[#e5e7eb] flex items-center justify-between lg:justify-end px-4 lg:px-12 z-10 no-print flex-shrink-0 sticky top-0">
                <!-- Mobile: Hamburger -->
                <button onclick="openSidebar()" class="lg:hidden p-2 text-gray-600 hover:text-gray-900 focus:outline-none no-print">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <!-- Right side items -->
                <div class="flex items-center gap-4 lg:gap-8">

                    <!-- User name + avatar dropdown -->
                    <div class="flex items-center gap-2 font-bold text-gray-900 text-sm">
                        <span class="hidden md:block">{{ Auth::user()->name }}</span>
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center focus:outline-none">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden border-2 border-transparent hover:border-indigo-100 transition">
                                        @if(Auth::user()->avatar)
                                            <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </div>
                                    <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')" class="font-semibold py-3">
                                    {{ __('Meu Perfil') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-500 font-semibold py-3 hover:text-red-600">
                                        {{ __('Sair') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </header>

            <!-- Main Scrollable Content -->
            <main class="flex-1 p-4 md:p-8 relative">
                {{ $slot }}
            </main>
            
        </div>

        <script>
            function openSidebar() {
                document.getElementById('mobile-sidebar').classList.add('open');
                document.getElementById('sidebar-overlay').classList.add('open');
                document.body.style.overflow = 'hidden';
            }
            function closeSidebar() {
                document.getElementById('mobile-sidebar').classList.remove('open');
                document.getElementById('sidebar-overlay').classList.remove('open');
                document.body.style.overflow = '';
            }
        </script>
        
    </body>
</html>
