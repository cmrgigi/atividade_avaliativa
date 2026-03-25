<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PW3 - Atividade avaliativa</title>
</head>
<body>
    <h3>Agenda de Eventos - Etec de Registro</h3>
    <p>Acesse <a href="api_agenda.php"> para ver o JSON</a> </p>

    <form action="recebe.php" method="post">
        <input type="text" name="titulo" placeholder="Digite o título:"/>
        <input type="date" name="data" placeholder="Digite a data:"/>
        <input type="text" name="local" placeholder="Digite o local:"/>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
