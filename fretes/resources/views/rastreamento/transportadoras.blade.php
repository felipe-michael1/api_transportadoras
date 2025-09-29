<!DOCTYPE html>
<html>
<head>
    <title>Transportadoras</title>
</head>
<body>
    <h2>Lista de Transportadoras</h2>
    <ul>   
        @foreach ($array_transportadoras as $transportadoras)
        <li>
            <span>Nome da transporadora: @php echo $transportadoras['nome'];   @endphp</span><br />
            <span>Localização / Cidade: @php echo $transportadoras['cidade'];  @endphp</span><br />
            <span>Estado: @php echo $transportadoras['estado']; @endphp</span>
            <span>
                <a href="#" title="Editar transportadora">Editar transportadora</a> | <a href="#" title="Adicionar uma nova transportadora">Adicionar nova</a>
            </span>
        </li>
         @endforeach
    </ul>
     
</body>
</html>
