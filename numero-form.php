<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste PHP</title>
</head>

<body class="container">
    <h1>Formulário com POST</h1>

    <form method="POST" action="verificacao.php">

<!--DADOS INSERIDOS PELO-->
        <div class="mb-3">
            <label for="numero" class="form-label">Digite um número: </label>
            <input type="number" class="form-control" name="numero" id="numero">
        </div>

        <!--BOTÕES -->
        <button type="reset" class="btn btn-warning"> LIMPAR </button>
        <button type="submit" class="btn btn-success"> ENVIAR </button>
</body>

</html>