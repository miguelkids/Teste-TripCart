<x-app-layout>
    <div class="">
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Usuários</h1>
                <p class="text-gray-500 font-medium mt-1">Todos os usuários da plataforma</p>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('dashboard') }}" class="h-12 px-6 bg-indigo-600 text-white rounded-xl font-bold flex items-center gap-2 hover:bg-indigo-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Voltar
                </a>
                <a href="{{ route('users.create') }}" class="h-12 px-6 bg-indigo-600 text-white rounded-xl font-bold flex items-center gap-2 hover:bg-indigo-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Adicionar
                </a>
            </div>
        </div>

        <div class="mb-10 pb-8 border-b border-gray-100">
            <h3 class="text-base font-black text-gray-900 mb-6 uppercase tracking-widest">Filtros de pesquisa</h3>
            
            <form action="{{ route('users.index') }}" method="GET" class="flex flex-wrap md:flex-nowrap items-end gap-6">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nome</label>
                    <input type="text" name="name" value="{{ request('name') }}" class="w-full h-12 px-4 rounded-xl bg-gray-50 border border-[#e5e7eb] text-gray-700 focus:ring-2 focus:ring-indigo-500 transition">
                </div>
                
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-bold text-gray-700 mb-2">E-mail</label>
                    <input type="text" name="email" value="{{ request('email') }}" class="w-full h-12 px-4 rounded-xl bg-gray-50 border border-[#e5e7eb] text-gray-700 focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <div class="flex items-center gap-4">
                    <button type="button" onclick="window.print()" class="h-12 px-6 flex items-center justify-center gap-2 bg-blue-50 text-blue-600 border border-blue-100 rounded-xl font-bold hover:bg-blue-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Exportar PDF
                    </button>
                    <button type="submit" class="h-12 px-8 bg-indigo-600 text-white rounded-xl font-bold flex items-center gap-2 hover:bg-indigo-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Filtrar
                    </button>
                    @if(request('name') || request('email'))
                        <a href="{{ route('users.index') }}" class="h-12 px-6 flex items-center justify-center bg-gray-100 text-gray-500 border border-gray-200 rounded-xl font-bold hover:bg-gray-200 transition">
                            Limpar
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="flex justify-between items-center mb-6">
            <div class="text-sm font-bold text-gray-700">Total de Usuários: <span class="text-indigo-600 text-lg ml-2">{{ $users->total() }}</span></div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-400 font-bold uppercase tracking-widest">Ordenar por:</span>
                <select class="h-11 px-4 rounded-xl border border-[#e5e7eb] bg-gray-50 text-gray-700 text-sm focus:ring-indigo-500 font-bold">
                    <option>Selecione</option>
                    <option>Nome A-Z</option>
                    <option>Mais recentes</option>
                </select>
            </div>
        </div>

        <div class="space-y-3">
            @forelse ($users as $user)
                <div class="bg-gray-50/50 rounded-2xl p-5 border border-[#f3f4f6] flex items-center gap-6 transition hover:bg-white hover:border-indigo-100 hover:shadow-md group">
                    <!-- Avatar -->
                    <div class="w-14 h-14 flex-shrink-0 rounded-full bg-blue-500 flex items-center justify-center text-white overflow-hidden shadow-inner ring-4 ring-white">
                        @if($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                        @endif
                    </div>

                    <!-- Info -->
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-6 items-center w-full">
                        <div>
                            <h4 class="font-bold text-gray-900 text-base group-hover:text-indigo-600 transition">{{ $user->name }}</h4>
                            <p class="text-gray-400 text-sm mt-0.5">{{ $user->email }}</p>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="w-9 h-9 rounded-full border border-gray-200 bg-white flex items-center justify-center text-indigo-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Cadastro em</p>
                                <p class="text-gray-700 font-bold text-sm">{{ $user->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Ações -->
                    <div class="flex items-center gap-2 ml-auto">
                        <a href="{{ route('users.edit', $user) }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-indigo-600 hover:border-indigo-600 transition hover:shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-red-600 hover:border-red-600 transition hover:shadow-sm" {{ Auth::id() == $user->id ? 'disabled' : '' }}>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-gray-50 rounded-2xl p-12 text-center border border-gray-100">
                    <p class="text-gray-400 font-bold text-lg">Nenhum usuário encontrado.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
