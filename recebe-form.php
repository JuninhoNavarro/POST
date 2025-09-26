<?php
echo "Funcionou!";

// O isset() verifica se uma variavel existe*/
// $_GET guarda os dados qunado enviados por GET */
// Dentro dos [] colocamos o Name de um input para obter seu valor
// Esse IF verifica se o campo nome foi enviado por GET.

if (isset($_GET['nome'])) {          // se (alguma coisa acontecer) {faça isso} */
    echo "<h1>Campo Enviados por GET</h1>";
    echo "Nome: " . $_GET['nome'] . "<br>";
    // Podemos colocar o valor que veio por GET em outra variavel
    $ano = $_GET['ano_nascimento'];
    // date("Y") retorna o ano atual do SERVIDOR
    $idade = date("Y") - $ano;
    echo "<p>Nasceu em: $ano e tem $idade anos.</p>";

    echo "Sua cidade: " . $_GET['cidade'] . "<br>";
    echo "Seu endereço: " . $_GET['endereco'] . "<br>";


} else {         // se não {faça isso} */
    echo "<p style='color: red'> Não veio nada por GET!</p>";
}


// $_POST guarda os dados quando enviados por POST
// $_SERVER guarda dados do servidor e da requisição
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    echo "<h1>Campo Enviados por POST</h1>";
    echo "Nome: " . $_POST['nome'] . "<br>";
    // Podemos colocar o valor que veio por GET em outra variavel
    $ano = $_POST['ano_nascimento'];
    // date("Y") retorna o ano atual do SERVIDOR
    $idade = date("Y") - $ano;
    echo "<p>Nasceu em: $ano e tem $idade anos.</p>";
    echo "Sua cidade: " . $_POST['cidade'] . "<br>";
    echo "Seu endereço: " . $_POST['endereco'] . "<br>";

} else {
    echo "<p style= 'color: red;'> Não veio nada por POST!</p>";
}



?>
<pre>
    <?php 
    //Olha o resultado na página e descreva aqui o que aconteceu...
    print_r($_SERVER);
    ?>
</pre>