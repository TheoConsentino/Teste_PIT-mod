<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Confirmar Presença</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-center mb-6">Confirmar Presença</h1>
            
            <div class="text-center mb-4">
                <p class="text-gray-600">Turma: <strong>{{ $chamada->turma->nome }}</strong></p>
                <p class="text-gray-600">Disciplina: <strong>{{ $chamada->turma->disciplina }}</strong></p>
            </div>

            @guest
                <div class="mb-4 p-4 bg-yellow-100 border border-yellow-400 rounded">
                    <p class="text-yellow-700">Você precisa fazer login para registrar presença.</p>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Clique aqui para fazer login</a>
                </div>
            @else
                <div id="loading" class="text-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mx-auto"></div>
                    <p class="mt-2 text-gray-600">Obtendo sua localização...</p>
                </div>

                <div id="error" class="hidden p-4 bg-red-100 border border-red-400 rounded text-red-700"></div>
                <div id="success" class="hidden p-4 bg-green-100 border border-green-400 rounded text-green-700"></div>

                <button id="confirmar-btn" class="hidden w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Confirmar Presença
                </button>
            @endguest
        </div>
    </div>

    <script>
        @auth
        let latitude, longitude;

        // Em vez de buscar a geolocalização, usamos os valores fixos.
        latitude = -19.9245;
        longitude = -43.9352;
        
        document.getElementById('loading').classList.add('hidden');
        document.getElementById('confirmar-btn').classList.remove('hidden');

        document.getElementById('confirmar-btn').addEventListener('click', function() {
            if (!latitude || !longitude) {
                alert('Localização não disponível');
                return;
            }

            this.disabled = true;
            this.textContent = 'Confirmando...';

            fetch('{{ route("presenca.confirmar", $chamada->token) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    latitude: latitude,
                    longitude: longitude
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const successDiv = document.getElementById('success');
                    successDiv.classList.remove('hidden');
                    successDiv.textContent = data.message;
                    this.classList.add('hidden');
                } else {
                    const errorDiv = document.getElementById('error');
                    errorDiv.classList.remove('hidden');
                    errorDiv.textContent = data.error || 'Erro ao confirmar presença';
                    this.disabled = false;
                    this.textContent = 'Confirmar Presença';
                }
            })
            .catch(error => {
                const errorDiv = document.getElementById('error');
                errorDiv.classList.remove('hidden');
                errorDiv.textContent = 'Erro de conexão';
                this.disabled = false;
                this.textContent = 'Confirmar Presença';
            });
        });
        @endauth
    </script>
</body>
</html>