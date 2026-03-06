<x-app-layout>
    <div class="">
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Usuários</h1>
                <p class="text-gray-500 font-medium mt-1">Adicione um novo usuário ao sistema</p>
            </div>
            <a href="{{ route('users.index') }}" class="h-12 px-6 bg-indigo-600 text-white rounded-xl font-bold flex items-center gap-2 hover:bg-indigo-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Voltar
            </a>
        </div>

        <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="mb-10 p-5 bg-red-50 border border-red-100 rounded-2xl text-red-600 text-sm font-bold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Section Title -->
            <div class="mb-10 pb-4 border-b border-gray-100 flex items-center gap-3">
                <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
                <h3 class="text-lg font-black text-gray-900 uppercase tracking-widest">Dados do usuário</h3>
            </div>

            <!-- Avatar upload -->
            <div class="mb-10 flex flex-col sm:flex-row items-center gap-8">
                <div class="w-28 h-28 rounded-full bg-blue-500 text-white flex items-center justify-center overflow-hidden shadow-inner ring-4 ring-gray-50 flex-shrink-0">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
                <div class="flex-1 w-full max-w-md">
                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Foto de perfil</label>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/gif"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:tracking-widest file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 border border-[#e5e7eb] rounded-2xl bg-gray-50 h-14 file:h-full cursor-pointer transition" />
                    <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                </div>
            </div>

            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nome Completo <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <!-- Email + Phone -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">E-mail <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Telefone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>
                </div>

                <!-- CPF + RG -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="cpf" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">CPF/CNPJ</label>
                        <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}"
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                        <x-input-error class="mt-2" :messages="$errors->get('cpf')" />
                    </div>
                    <div>
                        <label for="rg" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">RG</label>
                        <input type="text" id="rg" name="rg" value="{{ old('rg') }}"
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                        <x-input-error class="mt-2" :messages="$errors->get('rg')" />
                    </div>
                </div>

                <!-- Gender + Birth Date -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="gender" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Gênero</label>
                        <select id="gender" name="gender"
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition appearance-none">
                            <option value="">Selecione</option>
                            <option value="masculino" {{ old('gender') == 'masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="feminino" {{ old('gender') == 'feminino' ? 'selected' : '' }}>Feminino</option>
                            <option value="outro" {{ old('gender') == 'outro' ? 'selected' : '' }}>Outro</option>
                            <option value="prefiro_nao_dizer" {{ old('gender') == 'prefiro_nao_dizer' ? 'selected' : '' }}>Prefiro não dizer</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('gender')" />
                    </div>
                    <div>
                        <label for="birth_date" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Data de nascimento</label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                        <x-input-error class="mt-2" :messages="$errors->get('birth_date')" />
                    </div>
                </div>
            </div>

            <!-- Password section -->
            <div class="mt-12 pt-10 border-t border-gray-100">
                <div class="mb-8 flex items-center gap-3">
                    <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
                    <h3 class="text-lg font-black text-gray-900 uppercase tracking-widest">Segurança</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Senha <span class="text-red-500">*</span></label>
                        <input type="password" id="password" name="password" required autocomplete="new-password"
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Confirmar Senha <span class="text-red-500">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                            class="w-full h-14 px-5 rounded-2xl border border-[#e5e7eb] bg-gray-50 text-gray-900 font-bold focus:ring-2 focus:ring-indigo-500 transition" />
                        <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-12 flex flex-wrap items-center justify-end gap-4 pb-4">
                <a href="{{ route('users.index') }}" class="h-14 px-8 flex items-center justify-center bg-gray-100 text-gray-500 border border-gray-200 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-gray-200 transition">
                    Cancelar
                </a>
                <button type="submit" class="h-14 px-10 bg-[#034edc] text-white rounded-2xl font-black uppercase tracking-widest text-xs flex items-center gap-3 hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Adicionar Usuário
                </button>
            </div>
        </form>
    </div>
    </div>
</x-app-layout>
