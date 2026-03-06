<section>
    <div class="mb-8 flex items-center gap-3">
        <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
        <div>
            <h2 class="text-lg font-black text-gray-900 uppercase tracking-widest">
                {{ __('Informações do Perfil') }}
            </h2>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">
                {{ __("Atualize as informações de perfil e o endereço de e-mail.") }}
            </p>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-8" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Avatar -->
        <div>
            <x-input-label for="avatar" :value="__('Foto de perfil')" class="font-bold text-gray-700" />
            <div class="mt-2 flex items-center gap-6">
                <!-- Avatar Preview -->
                <div class="w-24 h-24 rounded-full bg-blue-500 text-white flex items-center justify-center overflow-hidden shadow-inner flex-shrink-0">
                    @if($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    @endif
                </div>
                
                <div class="flex-1">
                    <div class="flex flex-col gap-2">
                        <input type="file" id="avatar" name="avatar" class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-gray-50 file:text-gray-700
                            hover:file:bg-gray-100 border border-gray-300 rounded-lg bg-white h-11 file:h-full cursor-pointer" accept="image/jpeg,image/png,image/jpg,image/gif" />
                        
                        @if($user->avatar)
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="remove_avatar" id="remove_avatar" value="1" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500">
                                <label for="remove_avatar" class="text-sm font-bold text-red-600 cursor-pointer">Remover foto atual</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Nome')" class="font-bold text-gray-700" />
            <x-text-input id="name" name="name" type="text" class="mt-2 block w-full h-12 rounded-xl bg-white border-gray-300" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('E-mail')" class="font-bold text-gray-700" />
            <x-text-input id="email" name="email" type="email" class="mt-2 block w-full h-12 rounded-xl bg-white border-gray-300" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Seu endereço de e-mail não foi verificado.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Clique aqui para reenviar o e-mail de verificação.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Um novo link de verificação foi enviado para o seu endereço de e-mail.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center justify-end gap-4 mt-8">
            <button type="submit" class="h-12 px-8 bg-[#034edc] text-white rounded-xl font-bold flex items-center gap-2 hover:bg-blue-700 transition">
                Salvar
                <svg class="w-5 h-5 border-2 border-white rounded-sm" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Salvo.') }}</p>
            @endif
        </div>
    </form>
</section>
