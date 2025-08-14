<!DOCTYPE html>
<html>
<head>
    <title>Rastreamento Alfa Transportes</title>
</head>
<body>
    <h1>Rastrear Encomenda</h1>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

   <form method="GET" action="{{ url('/rastreamento/alfa/resultado') }}">
        <label for="cnpj">CPF ou CNPJ:</label>
        <input type="text" name="cnpj" id="cnpj" required>

        <label for="tipo">Tipo:</label>
        <select name="tipo" id="tipo">
            <option value="1">Remetente</option>
            <option value="2">Destinatário</option>
        </select>

        <label for="nota">Número da Nota Fiscal:</label>
        <input type="text" name="nota" id="nota" required>

        <button type="submit">Rastrear</button>
    </form>

</body>
</html>
