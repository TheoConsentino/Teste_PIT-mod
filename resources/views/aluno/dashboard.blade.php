<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Meu Histórico de Presenças
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Estatísticas Gerais -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">{{ $estatisticasGerais['total'] }}</div>
                        <div class="text-sm text-gray-600">Total de Chamadas</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $estatisticasGerais['presentes'] }}</div>
                        <div class="text-sm text-gray-600">Presenças</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-red-600">{{ $estatisticasGerais['ausentes'] }}</div>
                        <div class="text-sm text-gray-600">Ausências</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-center">
                        @php $percentual = $estatisticasGerais['total'] > 0 ? round(($estatisticasGerais['presentes'] / $estatisticasGerais['total']) * 100) : 0; @endphp
                        <div class="text-2xl font-bold text-blue-600">{{ $percentual }}%</div>
                        <div class="text-sm text-gray-600">Taxa Geral</div>
                    </div>
                </div>
            </div>

            <!-- Histórico por Disciplina -->
            @if($presencasPorTurma->count() > 0)
                @foreach($presencasPorTurma as $disciplina => $presencas)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 text-gray-900">
                            <div class="flex justify-between items-center mb-4 cursor-pointer" onclick="toggleDisciplina('{{ $loop->index }}')">
                                <h3 class="text-lg font-medium">{{ $disciplina }}</h3>
                                @php
                                    $totalDisciplina = $presencas->count();
                                    $presentesDisciplina = $presencas->where('status', 'presente')->count();
                                    $ausentesDisciplina = $presencas->where('status', 'ausente')->count();
                                    $percentualDisciplina = $totalDisciplina > 0 ? round(($presentesDisciplina / $totalDisciplina) * 100) : 0;
                                @endphp
                                <div class="flex items-center space-x-2">
                                    <div class="text-sm text-gray-600">
                                        {{ $presentesDisciplina }}/{{ $totalDisciplina }} presenças ({{ $percentualDisciplina }}%)
                                    </div>
                                    <svg id="arrow-{{ $loop->index }}" class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <div id="disciplina-{{ $loop->index }}" class="hidden space-y-2">
                                @foreach($presencas->sortByDesc('chamada.created_at') as $presenca)
                                    <div class="border rounded p-3 flex justify-between items-center">
                                        <div>
                                            <h4 class="font-medium">{{ $presenca->chamada->turma->nome }}</h4>
                                            <p class="text-xs text-gray-500">{{ $presenca->chamada->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        <span class="status-badge status-{{ $presenca->status }}">
                                            {{ ucfirst($presenca->status) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <p class="text-gray-500">Você ainda não participou de nenhuma chamada.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        .status-badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
        }
        .status-presente { background-color: #10b981; color: white; }
        .status-ausente { background-color: #ef4444; color: white; }
        .status-suspeito { background-color: #f59e0b; color: white; }
    </style>

    <script>
        function toggleDisciplina(index) {
            const content = document.getElementById(`disciplina-${index}`);
            const arrow = document.getElementById(`arrow-${index}`);
            
            content.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }
    </script>
</x-app-layout>