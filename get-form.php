<!-- copiamos do bootstap 2 item da introdução-->

 <!-- O GET envia as informações do formulário pela URL -->
<!-- usamos quando vamos fazer paginação-->
<!doctype html>
<html lang="pt-BR">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulário com GET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <body class="container">
    <h1>Formulário com GET</h1>
        <!-- pegamos o form do bootstrap (OVERVIEW) -->
    <form method="GET" action="recebe-form.php"> <!-- adicionamos o method="GET" e uma action="recebe-form.php (precisamos criar esse arquivo) -->
        <div class="mb-3">
            <label for="nome" class="form-label">Digite seu nome?</label>
            <input type="text" class="form-control" id="nome" name="nome"> <!-- trocamos o id para "nome" e adicionamos o name="nome" -->
        </div>

        <div class="mb-3">
            <label for="ano_nascimento" class="form-label">Ano de Nascimento</label>
            <input type="number" class="form-control" id="ano_nascimento" name="ano_nascimento">
        </div>

        <div class="mb-3">
            <label for="cidade" class="form-label">Cidade</label>
            <input type="text" class="form-control" id="cidade" name="cidade">
        </div>

        <div class="mb-3">
            <label for="endereco" class="form-label">Endereço</label>
            <input type="text" class="form-control" id="endereco" name="endereco">
        </div>
        
        
        <a href="index.php" class="btn btn-info">VOLTAR</a>

        <button type="reset" class="btn btn-warning">LIMPAR</button>   <!-- warning limpa os campos -->

        <button type="submit" class="btn btn-success">ENVIAR PARA O PHP</button>
        
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
</body>
</html>