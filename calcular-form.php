<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcular Formulário POST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="container">
    <h1>Formulário com POST</h1>

    <form method="POST" action="resultado.php">

        <div class="mb-3">
            <label for="numero1" class="form-label">Digite um Número:</label>
            <input type="number" class="form-control" id="numero1" name="numero1">
        </div>

        <div class="mb-3">
            <label for="numero2" class="form-label">Digite um Número: </label>
            <input type="number" class="form-control" id="numero2" name="numero2" >
        </div>


        <div class="mb-3">
            <label for="operacao" class="form-label">Escolha a Operação: </label>
            <select name="operacao" id="operacao" class="form-control">
                <option value="soma">+</option>
                <option value="menos">-</option>
                <option value="divisao">/</option>
                <option value="multiplicacao">*</option>
            </select>
        </div>
        <!-- BOTÕES-->


        <a href="index.php" class="btn btn-info">VOLTAR</a>

        <button type="reset" class="btn btn-warning">LIMPAR</button> <!-- warning limpa os campos -->

        <button type="submit" class="btn btn-success">ENVIAR PARA O PHP</button>

    </form>

</body>

</html>