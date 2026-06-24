<x-guest-layout>
    <!-- Topo da Home -->
    <div class="bg-black text-white border-b-4 border-black p-6 flex justify-between items-center">
        <h1 class="text-xl font-black uppercase tracking-widest m-0">Portal ETEC</h1>
        <div class="flex gap-4">
            <a href="/cursos" class="text-xs font-black uppercase tracking-wider text-gray-400 hover:text-white transition-colors">Cursos</a>
            <a href="/eventos" class="text-xs font-black uppercase tracking-wider text-gray-400 hover:text-white transition-colors">Eventos</a>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div class="p-6 md:p-8 space-y-8 bg-white">
        <div class="border-4 border-black p-6 shadow-[6px_6px_0px_0px_rgba(220,38,38,1)] bg-red-600 text-white">
            <h2 class="text-3xl font-black uppercase tracking-tighter mb-2">Bem-vindo ao Futuro da Gestão</h2>
            <p class="text-xs font-bold uppercase tracking-wide opacity-90">Inscrições abertas para o Vestibulinho do próximo semestre.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('login') }}" class="block text-center bg-black text-white font-black uppercase text-xs tracking-widest py-4 border-3 border-black shadow-[4px_4px_0px_0px_rgba(220,38,38,1)]">
                Acessar Área do Aluno
            </a>
            <a href="{{ route('register') }}" class="block text-center bg-white text-black font-black uppercase text-xs tracking-widest py-4 border-3 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                Criar Novo Cadastro
            </a>
        </div>
    </div>
</x-guest-layout>