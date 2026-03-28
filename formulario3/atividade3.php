<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION["nome"] = $_POST['nome'];
    $_SESSION["telefone"] = $_POST['telefone'];

    echo "<h2>Dados armazenados na sessão</h2>";
    echo "<p>Nome: " . $_SESSION["nome"] . "</p>";
    echo "<p>Telefone: " . $_SESSION["telefone"] . "</p>";

} else {
    echo "Acesse pelo formulário!";
}
?>