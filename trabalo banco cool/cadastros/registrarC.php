<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <form method="POST">  
  
  <LABEL>Digite o numero da conta</LABEL>
  <input type="text" name="conta">

  <label>Digite o id do cliente</label>
  <input type="text" name="id">

  <label>Digite a agencia do cliente</label>
  <input type="agencia" name="agencia">
  <button>pirra</button>




  </form>   

    <button onclick="window.location.href='./index2.php'">Voltar</button>

</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_conta = $_POST["conta"];
    $id_cliente = $_POST["id"];
    $agencia_cliente = $_POST["agencia"];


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


    $sql = "insert into conta(
numero_conta,
 cliente_id_cliente, 
 agencia_id_agencia

)value(
'$numero_conta',
'$id_cliente',
'$agencia_cliente'

);    ";


    if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso";
    } else {
        echo "erro: " .  "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}

?>