<x-app-layout>
    <!-- Topbar Brutalista -->
    <div class="bg-white border-b-4 border-black p-4 sticky top-0 z-50 shadow-[0_4px_0_0_rgba(0,0,0,1)]">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <span class="bg-black text-white font-black uppercase text-xs tracking-widest px-4 py-2 border-2 border-black shadow-[3px_3px_0px_0px_rgba(220,38,38,1)]">
                Portal ETEC
            </span>
            <!-- Botão de Logout Funcional do Breeze -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-600 text-white font-black uppercase text-xs tracking-widest px-4 py-2 border-2 border-black shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all">
                    Sair do Sistema ✕
                </button>
            </form>
        </div>
    </div>

    <!-- Cabeçalho Principal -->
    <x-slot name="header">
        <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_0px_rgba(220,38,38,1)] flex items-center justify-between my-2">
            <h2 class="text-2xl font-black uppercase tracking-widest text-black m-0">
                Painel Acadêmico
            </h2>
            <span class="bg-red-600 text-white text-xs font-black uppercase tracking-wider px-3 py-1 border-2 border-black animate-pulse">
                Sessão Ativa
            </span>
        </div>
    </x-slot>

    <!-- Área de Conteúdo Central -->
    <div class="py-12 px-4 max-w-7xl mx-auto space-y-10">
        
        <!-- Bloco de Boas-Vindas Dinâmico com o Nome do Usuário -->
        <div class="bg-black text-white border-4 border-black p-6 shadow-[8px_8px_0px_0px_rgba(220,38,38,1)]">
            <h3 class="text-xl font-black uppercase tracking-wider mb-2">Pronto para as aulas, {{ Auth::user()->name }}?</h3>
            <p class="text-xs font-bold uppercase tracking-wide opacity-80">Ambiente de controle acadêmico estruturado via Laravel Breeze.</p>
        </div>

        <!-- Grid de Cards Alimentados pelo Banco de Dados -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Card 1: Rendimento -->
            <div class="bg-white text-black border-4 border-black p-6 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] flex flex-col justify-between space-y-4">
                <h4 class="text-lg font-black uppercase tracking-wider text-red-600">Rendimento</h4>
                <p class="text-xs font-bold uppercase tracking-normal text-gray-600">
                    Curso: {{ $record->curso ?? 'Não Matriculado' }} <br>
                    <span class="text-[11px] text-gray-400">Módulo: {{ $record->modulo ?? '-' }}</span>
                </p>
                <div class="bg-black text-white border-3 border-black p-3 text-center font-black uppercase text-sm">
                    Menção Geral: {{ $record->mencao_geral ?? 'N/A' }}
                </div>
            </div>

            <!-- Card 2: Faltas -->
            <div class="bg-white text-black border-4 border-black p-6 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] flex flex-col justify-between space-y-4">
                <h4 class="text-lg font-black uppercase tracking-wider text-black">Faltas</h4>
                <p class="text-xs font-bold uppercase tracking-normal text-gray-600">Controle de assiduidade nas matérias técnicas e teóricas.</p>
                <div class="bg-red-600 text-white border-3 border-black p-3 text-center font-black uppercase text-sm">
                    {{ $record->total_faltas ?? 0 }} Faltas Registradas
                </div>
            </div>

            <!-- Card 3: Matrícula -->
            <div class="bg-white text-black border-4 border-black p-6 shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] flex flex-col justify-between space-y-4">
                <h4 class="text-lg font-black uppercase tracking-wider text-red-600">Matrícula</h4>
                <p class="text-xs font-bold uppercase tracking-normal text-gray-600">Situação cadastral junto à secretaria administrativa.</p>
                <div class="bg-white border-3 border-black p-3 text-center font-black uppercase text-sm shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                    Status: {{ $record->status_matricula ?? 'Regular' }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>