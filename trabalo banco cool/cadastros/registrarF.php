
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form method="POST">
    
   <LABEL>Digite o nome da sua instituição</LABEL>
   <input type="text" name="agencia">

   <label>Digite o codigo do seu banco</label>
   <input type="text" name="codigo">

   <button>clique</button>

   </form>
    <button onclick="window.location.href='./index2.php'">Voltar</button>

</body>
</html>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome_Agencia = $_POST["agencia"];
    $codigo_banco = $_POST["codigo"];
   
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


    $sql = "insert into instituicao_financeira(
 nome_instituicao, codigo_instituicao

)value(
'$nome_Agencia',
'$codigo_banco'

);    ";


    if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso";
    } else {
        echo "erro: " .  "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
}

?>