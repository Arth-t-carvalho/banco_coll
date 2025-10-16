<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">



        <label for="">digite o endereço da agencia</label>
        <input type="text" name="ende">

        <label>Digite a insituição</label>
        <input type="text" name="instituicao">

      <label>Digite o id da istituição</label>
     <input type="text" name="idisti">

        <button>clique</button>

    </form>

    <button onclick="window.location.href='./index2.php'">Voltar</button>

</body>

</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $endereco_agencia = $_POST["ende"];
    $instituicao = $_POST["instituicao"];
    $id_agencia = $_POST["idisti"];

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


    $sql = "insert into agencia(
 numero_agencia,
 endereco_agencia, 
 instituicao_id_instituicao

)value(
'$endereco_agencia',
'$instituicao',
'$id_agencia'

);    ";


    if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso";
    } else {
        echo "erro: " .  "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}

?>