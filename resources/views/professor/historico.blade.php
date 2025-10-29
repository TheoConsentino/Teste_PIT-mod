<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Histórico de Chamadas - {{ $turma->nome }}
            </h2>
            <a href="{{ route('professor.dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Voltar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium">{{ $turma->disciplina }}</h3>
                        <p class="text-gray-600">{{ $turma->alunos->count() }} alunos matriculados</p>
                    </div>

                    @if($chamadas->count() > 0)
                        <div class="space-y-4">
                            @foreach($chamadas as $chamada)
                                <div class="border rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <h4 class="font-semibold">
                                                Chamada de {{ $chamada->created_at->format('d/m/Y H:i') }}
                                            </h4>
                                            <p class="text-sm text-gray-500">
                                                Status: 
                                                <span class="font-medium {{ $chamada->ativa ? 'text-green-600' : 'text-gray-600' }}">
                                                    {{ $chamada->ativa ? 'Ativa' : 'Encerrada' }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-3">
                                            <div class="text-right text-sm text-gray-500">
                                                @php
                                                    $presentes = $chamada->presencas->where('status', 'presente')->count();
                                                    $total = $chamada->presencas->count();
                                                    $percentual = $total > 0 ? round(($presentes / $total) * 100) : 0;
                                                @endphp
                                                <div>{{ $presentes }}/{{ $total }} presentes</div>
                                                <div class="font-medium">{{ $percentual }}% de presença</div>
                                            </div>
                                            <form method="POST" action="{{ route('professor.reverter-chamada', $chamada) }}" class="inline" onsubmit="return confirm('Tem certeza que deseja reverter esta chamada? Esta ação não pode ser desfeita.')">
                                                @csrf
                                                @method('DELETE')
                                                <button id="cor" type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded text-sm">
                                                    Reverter
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="border-t pt-3">
                                        <button onclick="toggleDetalhes({{ $chamada->id }})" 
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Ver detalhes
                                        </button>
                                        
                                        <div id="detalhes-{{ $chamada->id }}" class="hidden mt-3">
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                @php
                                                    $presencasPorStatus = $chamada->presencas->groupBy('status');
                                                @endphp
                                                
                                                @foreach(['presente' => 'Presentes', 'ausente' => 'Ausentes', 'suspeito' => 'Suspeitos'] as $status => $label)
                                                    <div>
                                                        <h5 class="font-medium text-sm mb-2 
                                                            {{ $status === 'presente' ? 'text-green-700' : ($status === 'ausente' ? 'text-red-700' : 'text-yellow-700') }}">
                                                            {{ $label }} ({{ $presencasPorStatus->get($status, collect())->count() }})
                                                        </h5>
                                                        <ul class="text-sm space-y-1">
                                                            @foreach($presencasPorStatus->get($status, collect()) as $presenca)
                                                                <li class="text-gray-600">{{ $presenca->aluno->name }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $chamadas->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500">Nenhuma chamada foi realizada para esta turma ainda.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        #cor {
            background-color: red;
            color:rgb(255, 255, 255);
        }
    </style>

    <script>
        function toggleDetalhes(chamadaId) {
            const detalhes = document.getElementById(`detalhes-${chamadaId}`);
            detalhes.classList.toggle('hidden');
        }
    </script>
</x-app-layout>