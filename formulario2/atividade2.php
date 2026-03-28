<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $contato1 = [
        "Nome" => $_POST['nome1'],
        "Telefone" => $_POST['telefone1'],
        "Email" => $_POST['email1']
    ];

    $contato2 = [
        "Nome" => $_POST['nome2'],
        "Telefone" => $_POST['telefone2'],
        "Email" => $_POST['email2']
    ];

    echo "<h2>Contato 1</h2>";
    echo "<p>Nome: {$contato1["Nome"]}</p>";
    echo "<p>Telefone: {$contato1["Telefone"]}</p>";
    echo "<p>Email: {$contato1["Email"]}</p>";

    echo "<h2>Contato 2</h2>";
    echo "<p>Nome: {$contato2["Nome"]}</p>";
    echo "<p>Telefone: {$contato2["Telefone"]}</p>";
    echo "<p>Email: {$contato2["Email"]}</p>";

} else {
    echo "Acesse pelo formulário!";
}

?>