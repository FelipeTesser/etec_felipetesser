<x-guest-layout>
    <!-- Topo Preto Brutalista -->
    <div class="bg-black text-white border-b-4 border-black p-5 uppercase font-black tracking-widest text-sm">
        Recuperar Acesso
    </div>
    
    <form method="POST" action="{{ route('password.email') }}" class="p-6 md:p-8 space-y-6">
        @csrf

        <!-- Alerta de Aviso -->
        <div class="text-xs font-bold text-black uppercase bg-red-50 border-2 border-red-600 p-4 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] rounded-none">
            Esqueceu sua senha? Sem problemas. Insira seu endereço de e-mail e enviaremos um link para você escolher uma nova.
        </div>

        <!-- Campo: E-mail -->
        <div class="space-y-2">
            <label for="email" class="block text-xs font-black uppercase tracking-wider text-black">E-mail Cadastrado</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                   class="w-full bg-white text-black font-bold border-3 border-black p-3.5 focus:border-red-600 focus:ring-0 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none text-sm" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600 font-black text-xs uppercase" />
        </div>

        <!-- Botão de Envio -->
        <div>
            <button type="submit" class="w-full bg-red-600 text-white font-black uppercase text-xs tracking-widest py-4 border-3 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all">
                Enviar Link de Recuperação
            </button>
        </div>
    </form>
</x-guest-layout>