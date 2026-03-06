<x-app-layout>
    <div class="">
        <!-- Header Section -->
        <div class="mb-10 pb-8 border-b border-gray-100">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Painel CEP</h1>
                    <p class="text-gray-500 font-medium mt-1">População Rio Grande do Sul (Censo 2022)</p>
                </div>
            </div>

            <!-- Filter form -->
            <form action="{{ route('cep.dashboard') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch gap-3">
                <div class="relative flex-grow min-w-0">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Buscar município..." 
                        class="w-full h-12 pl-10 pr-4 rounded-xl bg-gray-50 border border-[#e5e7eb] text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition text-sm">
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <button type="submit" class="h-12 px-8 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition whitespace-nowrap">
                        Filtrar
                    </button>
                    @if(request('search'))
                        <a href="{{ route('cep.dashboard') }}" class="h-12 px-6 flex items-center justify-center bg-gray-50 text-gray-500 border border-gray-200 rounded-xl font-bold text-sm hover:bg-gray-100 transition whitespace-nowrap">
                            Limpar
                        </a>
                    @endif
                    <button type="button" onclick="window.print()" class="h-12 px-6 flex items-center justify-center gap-2 bg-blue-50 text-blue-600 border border-blue-100 rounded-xl font-bold text-sm hover:bg-blue-100 transition whitespace-nowrap no-print">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Exportar PDF
                    </button>
                </div>
            </form>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
            <div class="bg-gray-50 p-6 rounded-3xl border border-[#f3f4f6] flex flex-col justify-center transition hover:bg-white hover:border-indigo-100 hover:shadow-md">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">População Total RS</p>
                <h2 class="text-3xl font-black text-gray-900">{{ number_format($totalPopulation, 0, ',', '.') }}</h2>
                <p class="text-indigo-500 font-bold text-xs mt-1">Habitantes residentes</p>
            </div>

            <div class="bg-gray-50 p-6 rounded-3xl border border-[#f3f4f6] flex flex-col justify-center transition hover:bg-white hover:border-indigo-100 hover:shadow-md">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total de Municípios</p>
                <h2 class="text-3xl font-black text-gray-900">{{ $totalMunicipalities }}</h2>
                <p class="text-indigo-500 font-bold text-xs mt-1">Cidades Gaúchas</p>
            </div>

            <div class="bg-gray-50 p-6 rounded-3xl border border-[#f3f4f6] flex flex-col justify-center transition hover:bg-white hover:border-indigo-100 hover:shadow-md">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Média por Cidade</p>
                <h2 class="text-3xl font-black text-gray-900">{{ number_format($avgPopulation, 0, ',', '.') }}</h2>
                <p class="text-indigo-500 font-bold text-xs mt-1">Habitantes / Município</p>
            </div>
        </div>

        <!-- Chart Card -->
        <div class="bg-white p-6 rounded-3xl border border-[#e5e7eb] mb-10 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-900">Gráfico de Maiores Municípios</h3>
                <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-xl text-[10px] font-black uppercase">Top 10 Cidades</span>
            </div>
            <div class="h-[300px] md:h-[400px] w-full">
                <canvas id="popChart"></canvas>
            </div>
        </div>

        <!-- Table Card -->
        <div>
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-900 uppercase tracking-tight">Listagem Detalhada</h3>
                <div class="text-gray-400 text-xs font-bold uppercase tracking-widest">{{ $municipalities->total() }} municípios</div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[500px]">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest rounded-tl-2xl">Posição</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">Município</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest">ID IBGE</th>
                            <th class="px-6 py-4 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right rounded-tr-2xl">População</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($municipalities as $index => $municipality)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-gray-100 text-gray-400 font-bold text-xs shadow-sm group-hover:bg-indigo-600 group-hover:text-white transition">
                                    {{ $municipalities->firstItem() + $index }}º
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800 text-sm group-hover:text-indigo-600 transition">{{ $municipality->name }}</td>
                            <td class="px-6 py-4 text-gray-400 font-bold font-mono text-xs">{{ $municipality->ibge_id }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-base font-black text-indigo-600">
                                    {{ number_format($municipality->population, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center text-gray-400 font-bold text-base">
                                Nenhum município encontrado.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $municipalities->links() }}
            </div>
        </div>
    </div>

    </div>

    <!-- Charts Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('popChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)');
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartData->pluck('name')),
                datasets: [{
                    label: 'População',
                    data: @json($chartData->pluck('population')),
                    borderColor: '#4f46e5',
                    borderWidth: 3,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 2,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        padding: 12,
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 13 },
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y.toLocaleString('pt-BR') + ' habitantes';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: '600', size: 11 }, color: '#9ca3af' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f4f6' },
                        ticks: { font: { weight: '600', size: 11 }, color: '#9ca3af' }
                    }
                }
            }
        });
    </script>
</x-app-layout>
