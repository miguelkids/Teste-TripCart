<x-app-layout>
    <div class="">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Configurações do Perfil</h1>
            <p class="text-gray-500 font-medium mt-1">Gerencie suas informações pessoais e segurança.</p>
        </div>

        <!-- Tabs -->
        <div class="bg-gray-50 rounded-3xl border border-[#e5e7eb] overflow-hidden no-print mb-10">
            <div class="flex items-center gap-8 px-8 border-b border-[#e5e7eb] bg-white">
                <div class="py-4 border-b-2 border-indigo-600">
                    <span class="bg-indigo-50 text-indigo-700 font-black px-6 py-2 rounded-2xl text-xs uppercase tracking-widest">Meu perfil</span>
                </div>
            </div>

            <div class="p-8">
                <div class="max-w-3xl space-y-12">
                    @include('profile.partials.update-profile-information-form')
                    
                    <div class="pt-10 border-t border-[#e5e7eb]">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="pt-10 border-t border-red-100">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
