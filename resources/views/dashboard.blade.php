<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Dashboard</h1>
            <p class="text-gray-500 font-medium mt-1">Visão geral da plataforma</p>
        </div>

        <!-- Stats Bar -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-[#e5e7eb] flex items-center justify-between transition hover:border-indigo-200">
                <div>
                    <p class="text-gray-400 text-xs font-black uppercase tracking-widest mb-1">Cadastrados</p>
                    <h2 class="text-4xl font-black text-gray-900">{{ \App\Models\User::count() }}</h2>
                </div>
                <div class="text-indigo-400">
                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Welcome Card -->
            <div class="bg-indigo-600 shadow-xl rounded-3xl border-none transform transition hover:scale-[1.01]">
                <div class="p-10 text-white">
                    <h3 class="text-3xl font-black mb-3">Bem-vindo, {{ Auth::user()->name }}!</h3>
                    <p class="text-indigo-100 font-medium">Você está logado no sistema de gerenciamento de usuários.</p>
                    
                    <div class="mt-8">
                        <span class="inline-flex items-center px-4 py-2 bg-indigo-700/50 rounded-xl font-bold">
                            {{ now()->format('d/m/Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Action Card -->
            <div class="bg-white rounded-3xl p-10 shadow-sm border border-[#e5e7eb] flex flex-col justify-between transition hover:border-indigo-200">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="bg-indigo-50 p-4 rounded-2xl text-indigo-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Acesso Rápido</span>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">Gerenciar Usuários</h3>
                    <p class="text-gray-500 font-medium">Visualize, adicione ou edite os usuários cadastrados.</p>
                </div>
                <div class="mt-8">
                    <a href="{{ route('users.index') }}" class="w-full h-14 flex justify-center items-center bg-gray-900 rounded-2xl font-black text-white px-6 hover:bg-indigo-600 transition duration-200">
                        Acessar Listagem
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
