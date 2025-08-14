<!DOCTYPE html>
<html>
<head>
    <title>Rastreamento Global</title>
</head>
<body>
    <h1>Rastrear Encomenda</h1>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form method="GET" action="{{ url('/rastreamento/resultado') }}">
        <label for="codigo">Código de rastreamento:</label>
        <input type="text" name="codigo" id="codigo" required>
        <button type="submit">Rastrear</button>
    </form>
</body>
</html>
