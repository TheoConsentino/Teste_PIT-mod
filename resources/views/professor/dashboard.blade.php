<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Painel do Professor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Suas Turmas</h3>
                    
                    @if($turmas->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($turmas as $turma)
                                <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <h4 class="font-semibold text-lg">{{ $turma->nome }}</h4>
                                    <p class="text-gray-600">{{ $turma->disciplina }}</p>
                                    <p class="text-sm text-gray-500 mb-3">{{ $turma->alunos->count() }} alunos</p>
                                    
                                    <div class="space-y-2">
                                        <form method="POST" action="{{ route('professor.iniciar-chamada', $turma) }}">
                                            @csrf
                                            <button id="preto" type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                                Iniciar Chamada
                                            </button>
                                        </form>
                                        <a href="{{ route('professor.historico', $turma) }}" class="block w-full bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-center">
                                            Ver Histórico
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Você não possui turmas cadastradas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        #preto {
            background-color: #000000;
        }
    </style>

</x-app-layout>