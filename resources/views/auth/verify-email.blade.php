<x-guest-layout>
    <div class="bg-red-600 text-white p-5 uppercase font-black tracking-widest text-sm">Validar Cadastro</div>
    
    <div class="p-6 md:p-8 space-y-6">
        <p class="text-xs font-bold uppercase text-black leading-relaxed">
            Obrigado por se registrar! Antes de começar, você poderia verificar seu endereço de e-mail clicando no link que acabamos de enviar para você?
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="text-xs font-black uppercase text-green-600 bg-green-50 border-2 border-green-600 p-3">
                Um novo link de verificação foi enviado para o endereço de e-mail fornecido.
            </div>
        @endif

        <div class="flex items-center justify-between gap-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="bg-black text-white font-black uppercase text-xs px-4 py-3 border-3 border-black shadow-[3px_3px_0px_0px_rgba(220,38,38,1)]">
                    Reenviar Link
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="underline text-xs font-black uppercase text-red-600 hover:text-black transition-colors">
                    Sair do Sistema
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>