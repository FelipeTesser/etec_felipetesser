<x-guest-layout>
    <div class="bg-black text-white border-b-4 border-black p-5 flex justify-between items-center">
        <h2 class="text-xl font-black uppercase tracking-widest m-0">Calendário de Eventos</h2>
        <a href="/" class="text-xs font-black uppercase bg-red-600 text-white px-3 py-1.5 border-2 border-black">Voltar</a>
    </div>

    <div class="p-6 md:p-8 space-y-6 bg-white">
        <!-- Evento 1 -->
        <div class="border-3 border-black p-4 shadow-[4px_4px_0px_0px_rgba(220,38,38,1)] bg-white">
            <span class="bg-red-600 text-white font-black text-[10px] uppercase px-2 py-0.5 border border-black">Intercâmbio Cultural</span>
            <h3 class="text-lg font-black uppercase text-black mt-2">Semana de Empreendedorismo</h3>
            <p class="text-xs text-gray-500 font-bold uppercase">Data: 14 a 18 de Outubro | Horário: 19h às 22h</p>
            <p class="text-xs text-black mt-2">Palestras com gestores de grandes empresas, apresentação de TCCs de impacto e feira de negócios locais.</p>
        </div>

        <!-- Evento 2 -->
        <div class="border-3 border-black p-4 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] bg-white">
            <span class="bg-black text-white font-black text-[10px] uppercase px-2 py-0.5 border border-black">Palestra Técnica</span>
            <h3 class="text-lg font-black uppercase text-black mt-2">Workshop: Liderança e Oratória</h3>
            <p class="text-xs text-gray-500 font-bold uppercase">Data: 22 de Novembro | Horário: 14h</p>
            <p class="text-xs text-black mt-2">Treinamento prático voltado para o desenvolvimento de postura profissional, comunicação assertiva e dinâmicas de grupo.</p>
        </div>
    </div>
</x-guest-layout>