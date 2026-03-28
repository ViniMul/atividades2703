<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];

    $formulario = [
        "Nome" => $nome,
        "Telefone" => $telefone,
        "Email" => $email
    ];

    echo "<h2>Dados do Formulário</h2>";
    echo "Nome: " . $formulario["Nome"] . "<br>";
    echo "Telefone: " . $formulario["Telefone"] . "<br>";  
    echo "Email: " . $formulario["Email"] . "<br>";
}

?>