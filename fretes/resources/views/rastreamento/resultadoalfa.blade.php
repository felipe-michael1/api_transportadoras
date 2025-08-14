<!DOCTYPE html>
<html>
<head>
    <title>Resultado do Rastreamento Alfa</title>
</head>
<body>
    <h1>{{ $titulo }}</h1>

    @if(!empty($linhas))
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>Evento</th>
                    <th>Data</th>
                    <th>Hora</th>
                </tr>
            </thead>
            <tbody>
                @foreach($linhas as $linha)
                    <tr>
                        <td>{{ $linha['evento'] }}</td>
                        <td>{{ $linha['data'] }}</td>
                        <td>{{ $linha['hora'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Nenhum status encontrado.</p>
    @endif

    <a href="{{ url('/rastreamento') }}">Voltar</a>
</body>
</html>
