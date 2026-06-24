<x-guest-layout>
    <div class="bg-black text-white p-5 uppercase font-black tracking-widest text-sm">Área Restrita</div>
    
    <form method="POST" action="{{ route('password.confirm') }}" class="p-6 md:p-8 space-y-4">
        @csrf
        <p class="text-xs font-bold uppercase text-red-600">Esta é uma área segura do aplicativo. Por favor, confirme sua senha antes de continuar.</p>
        
        <div>
            <label for="password" class="text-xs font-black uppercase text-black">Sua Senha</label>
            <input id="password" type="password" name="password" required class="w-full border-3 border-black p-3 rounded-none font-bold" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <button type="submit" class="w-full bg-red-600 text-white font-black uppercase text-xs py-4 border-3 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
            Confirmar Credencial
        </button>
    </form>
</x-guest-layout>