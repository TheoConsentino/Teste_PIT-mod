<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Chamada - {{ $chamada->turma->nome }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- QR Code -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium mb-4">QR Code da Chamada</h3>
                        <div class="text-center">
                            {!! $qrCode !!}
                            <p class="mt-4 text-sm text-gray-600">
                                Expira em: {{ $chamada->expires_at->format('H:i:s') }}
                            </p>
                            <div class="mt-4">
                                <form method="POST" action="{{ route('professor.encerrar-chamada', $chamada) }}" class="inline">
                                    @csrf
                                    <button id="vermelho" type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Encerrar Chamada
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Presenças -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium mb-4">Lista de Presença</h3>
                        <div id="lista-presencas">
                            @foreach($presencas as $presenca)
                                <div class="flex justify-between items-center py-2 border-b">
                                    <span>{{ $presenca->aluno->name }}</span>
                                    <div class="flex items-center space-x-2">
                                        <span class="status-badge status-{{ $presenca->status }}">
                                            {{ ucfirst($presenca->status) }}
                                        </span>
                                        <select class="status-select text-sm border rounded px-2 py-1" 
                                                data-presenca-id="{{ $presenca->id }}">
                                            <option value="ausente" {{ $presenca->status == 'ausente' ? 'selected' : '' }}>Ausente</option>
                                            <option value="presente" {{ $presenca->status == 'presente' ? 'selected' : '' }}>Presente</option>
                                            <option value="suspeito" {{ $presenca->status == 'suspeito' ? 'selected' : '' }}>Suspeito</option>
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        #vermelho{
            background-color: #ef4444;
            text-align: center;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-presente { background-color: #10b981; color: white; }
        .status-ausente { background-color: #ef4444; color: white; }
        .status-suspeito { background-color: #f59e0b; color: white; }
    </style>

    <script>
        // Atualizar status de presença
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const presencaId = this.dataset.presencaId;
                const status = this.value;
                
                fetch(`/professor/presenca/${presencaId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Atualizar badge de status
                        const badge = this.parentElement.querySelector('.status-badge');
                        badge.className = `status-badge status-${status}`;
                        badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                    }
                });
            });
        });

        // Atualizar lista a cada 5 segundos
        setInterval(() => {
            fetch(`/professor/chamada/{{ $chamada->id }}/status`)
                .then(response => response.json())
                .then(presencas => {
                    presencas.forEach(presenca => {
                        const select = document.querySelector(`[data-presenca-id="${presenca.id}"]`);
                        if (select && select.value !== presenca.status) {
                            select.value = presenca.status;
                            const badge = select.parentElement.querySelector('.status-badge');
                            badge.className = `status-badge status-${presenca.status}`;
                            badge.textContent = presenca.status.charAt(0).toUpperCase() + presenca.status.slice(1);
                        }
                    });
                });
        }, 5000);
    </script>
</x-app-layout>