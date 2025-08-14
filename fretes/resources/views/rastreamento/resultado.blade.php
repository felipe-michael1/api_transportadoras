<!DOCTYPE html>
<html>
<head>
    <title>Resultado do Rastreamento</title>
</head>
<body>
    <h1>Resultado: {{ $codigo }}</h1>

    <p><strong>Status:</strong> {{ $dados['tag'] ?? 'Indisponível' }}</p>
    <p><strong>Transportadora:</strong> {{ $dados['slug'] ?? 'Desconhecida' }}</p>
    <p><strong>Último local:</strong> {{ $dados['tracking_location']['location'] ?? 'N/A' }}</p>

    <h3>Eventos:</h3>
    @if(!empty($dados['checkpoints']))
        <ul>
            @foreach($dados['checkpoints'] as $evento)
                <li>
                    <strong>{{ $evento['checkpoint_time'] ?? 'Sem data' }}</strong> -
                    {{ $evento['message'] ?? 'Sem mensagem' }} -
                    ({{ $evento['location'] ?? 'Local desconhecido' }})
                </li>
            @endforeach
        </ul>
    @else
        <p>Nenhum evento disponível.</p>
    @endif

    <a href="{{ url('/rastreamento') }}">Voltar</a>
</body>
</html>
