<x-guest-layout>
    <div class="bg-red-600 border-b-4 border-black p-5 flex justify-between items-center">
        <h2 class="text-xl font-black uppercase tracking-widest text-white m-0">Entrar no Sistema</h2>
        <div class="w-4 h-4 bg-white border-2 border-black rounded-none shadow-[1px_1px_0px_0px_rgba(0,0,0,1)]"></div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="p-6 md:p-8 space-y-6">
        @csrf

        <div class="space-y-2">
            <label for="email" class="block text-xs font-black uppercase tracking-wider text-black">E-mail Institucional</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                   class="w-full bg-white text-black font-bold border-3 border-black p-3.5 focus:border-red-600 focus:ring-0 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] focus:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] focus:translate-x-0.5 focus:translate-y-0.5 transition-all rounded-none text-sm" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 font-black text-xs uppercase tracking-wide" />
        </div>

        <div class="space-y-2">
            <div class="flex justify-between items-center">
                <label for="password" class="block text-xs font-black uppercase tracking-wider text-black">Sua Senha</label>
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-black uppercase tracking-wide text-gray-500 hover:text-red-600 underline transition-colors" href="{{ route('password.request') }}">
                        Esqueceu?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                   class="w-full bg-white text-black font-bold border-3 border-black p-3.5 focus:border-red-600 focus:ring-0 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] focus:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] focus:translate-x-0.5 focus:translate-y-0.5 transition-all rounded-none text-sm" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 font-black text-xs uppercase tracking-wide" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-red-600 text-white font-black uppercase text-xs tracking-widest py-4 border-3 border-black shadow-[5px_5px_0px_0px_rgba(0,0,0,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all active:bg-red-700">
                Acessar Painel
            </button>
        </div>

        <div class="h-1 bg-black mx-2 my-2"></div>

        <div class="text-center pt-1">
            <a class="underline text-xs font-black uppercase tracking-widest text-black hover:text-red-600 transition-colors" href="{{ route('register') }}">
                Criar Nova Conta
            </a>
        </div>
    </form>
</x-guest-layout>