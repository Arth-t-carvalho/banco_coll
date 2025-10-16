<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">

        <label>Digite o nome do cliente</label>
        <input type="text" name="nome">

        <label>Digite o endereco do cliente</label>
        <input type="text" name="ende">


        <label>Digite o cpf do cliente</label>
        <input type="text" name="cpf">

        <label>Digite o telefone do cliente</label>
        <input type="text" name="telefone">

        <label>Digite a data de nascimento do cliente</label>
        <input type="date" name="nascimento">
        <button>clique</button>


    </form>

    </h1>
    <button onclick="window.location.href='./index2.php'">Voltar</button>
</body>

</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_cliente = $_POST["nome"];
    $endereco_cliente = $_POST["ende"];
    $cpf_cliente = $_POST["cpf"];
    $telefone = $_POST["telefone"];
    $nascimento = $_POST["nascimento"];



    $servername = "localhost";
    $database = "trabalhobanco";
    $username = "root";
    $password = "";
    // Cria conexão
    $conn = mysqli_connect($servername, $username, $password, $database);
    //verificar conexão
    if (!$conn) {
        die("falha na conexão: " . mysqli_connect_error());
    }
    echo "conectado com sucesso";


    $sql = "insert into cliente(
 nome,
 endereco,
 cpf,
 telefone,
 data_nascimento   
  )value(
 
'$nome_cliente',
'$endereco_cliente',
'$cpf_cliente',
'$telefone',
'$nascimento'

);    ";


    if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso";
    } else {
        echo "erro: " .  "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}

?>