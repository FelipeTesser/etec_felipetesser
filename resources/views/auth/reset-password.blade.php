<x-guest-layout>
    <div class="bg-red-600 text-white border-b-4 border-black p-5 uppercase font-black tracking-widest text-sm">
        Nova Senha
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="p-6 md:p-8 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        
        <!-- Campo: E-mail -->
        <div>
            <label for="email" class="text-xs font-black uppercase text-black">E-mail</label>
            <input id="email" type="email" name="email" :value="old('email', $request->email)" required class="w-full border-3 border-black p-3 rounded-none font-bold" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <!-- Campo: Nova Senha -->
        <div>
            <label for="password" class="text-xs font-black uppercase text-black">Nova Senha</label>
            <input id="password" type="password" name="password" required class="w-full border-3 border-black p-3 rounded-none font-bold" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <!-- Campo: Confirmar Nova Senha -->
        <div>
            <label for="password_confirmation" class="text-xs font-black uppercase text-black">Confirmar Nova Senha</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full border-3 border-black p-3 rounded-none font-bold" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <button type="submit" class="w-full bg-black text-white font-black uppercase text-xs tracking-widest py-4 border-3 border-black shadow-[4px_4px_0px_0px_rgba(220,38,38,1)] transition-all">
            Salvar Nova Senha
        </button>
    </form>
</x-guest-layout>