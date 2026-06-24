<x-guest-layout>
    <!-- Topo Branco com Detalhe Vermelho -->
    <div class="bg-white border-b-4 border-black p-5 flex justify-between items-center">
        <h2 class="text-xl font-black uppercase tracking-widest text-black m-0">Novo Registro</h2>
        <!-- Quadrado geométrico vermelho invertendo o padrão do login -->
        <div class="w-4 h-4 bg-red-600 border-2 border-black rounded-none shadow-[1px_1px_0px_0px_rgba(0,0,0,1)]"></div>
    </div>

    <!-- Formulário com padding denso e space-y-4 para caber todos os campos de forma compacta -->
    <form method="POST" action="{{ route('register') }}" class="p-6 md:p-8 space-y-4">
        @csrf

        <!-- Campo: Nome Completo -->
        <div class="space-y-1.5">
            <label for="name" class="block text-xs font-black uppercase tracking-wider text-black">Nome Completo</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" 
                   class="w-full bg-white text-black font-bold border-3 border-black p-3 focus:border-red-600 focus:ring-0 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] focus:translate-x-0.5 focus:translate-y-0.5 transition-all rounded-none text-sm" />
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <!-- Campo: Endereço de E-mail -->
        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-black uppercase tracking-wider text-black">E-mail</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" 
                   class="w-full bg-white text-black font-bold border-3 border-black p-3 focus:border-red-600 focus:ring-0 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] focus:translate-x-0.5 focus:translate-y-0.5 transition-all rounded-none text-sm" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <!-- Campo: Senha -->
        <div class="space-y-1.5">
            <label for="password" class="block text-xs font-black uppercase tracking-wider text-black">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" 
                   class="w-full bg-white text-black font-bold border-3 border-black p-3 focus:border-red-600 focus:ring-0 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] focus:translate-x-0.5 focus:translate-y-0.5 transition-all rounded-none text-sm" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <!-- Campo: Confirmar Senha -->
        <div class="space-y-1.5">
            <label for="password_confirmation" class="block text-xs font-black uppercase tracking-wider text-black">Confirmar Senha</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                   class="w-full bg-white text-black font-bold border-3 border-black p-3 focus:border-red-600 focus:ring-0 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] focus:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] focus:translate-x-0.5 focus:translate-y-0.5 transition-all rounded-none text-sm" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <!-- Botão Preto Brutalista com Sombra Vermelha Peso 5 -->
        <div class="pt-3">
            <button type="submit" class="w-full bg-black text-white font-black uppercase text-xs tracking-widest py-4 border-3 border-black shadow-[5px_5px_0px_0px_rgba(220,38,38,1)] hover:translate-x-1 hover:translate-y-1 hover:shadow-[0px_0px_0px_0px_rgba(220,38,38,1)] transition-all">
                Registrar Conta
            </button>
        </div>

        <!-- Link para retornar ao Login -->
        <div class="text-center pt-2">
            <a class="underline text-xs font-black uppercase tracking-wide text-gray-500 hover:text-black transition-colors" href="{{ route('login') }}">
                Já possui uma conta? Entrar
            </a>
        </div>
    </form>
</x-guest-layout>