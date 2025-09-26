<?php

// $_POST guarda os dados quando enviados por POST
// $_SERVER guarda dados do servidor e da requisição
// Verificar se os dados foram enviados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Receber os números e a operação
    echo "<h1>Campo Enviados por POST</h1>";

    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];
    $operacao = $_POST['operacao'];

    // Variável para armazenar o resultado
    $resultado = 0;

    // Realizar a operação escolhida



    if ($operacao == "soma") {
        $resultado = $numero1 + $numero2;
    } elseif ($operacao == 'menos') {
        $resultado = $numero1 - $numero2;
    } elseif ($operacao == 'multiplicacao'){
        $resultado = $numero1 * $numero2;
    } elseif ($operacao == 'divisao') {
        //verificar divisão por zero
        if ($numero2 != 0) {
            $resultado = $numero1 / $numero2;
        } else {
            $resultado = "Erro: Divisão por ZERO!!";
        }
    } else {
        $resultado = "Operação inválida!";
    }
}

?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulário com Endereço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="container">
        <h1>Dados da Operação</h1>

        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">Resultado:  <?= $resultado ?></h5>
            </div>
        </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>