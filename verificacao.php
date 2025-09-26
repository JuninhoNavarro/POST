<?php
// $_POST guarda os dados quando enviados por POST
// $_SERVER guarda dados do servidor e da requisição
// Verificar se os dados foram enviados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
echo "<h1> Campo enviados por POST </h1>";

// valor que o usuario vai inserir
$numero = $_POST['numero'];

// variavel que vai testar o numero inserido pelo usuario
$resultado = "";

if (numero > 0) {
$resultado = "valor positivo";
} 
elseif (numero < 0) {
    $resultado = "valor negativo";
} 
else (numero == 0) {
    $resultado = "valor igual a zero";
}
 echo $resultado;
}

?>