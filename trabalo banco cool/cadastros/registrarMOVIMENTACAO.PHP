
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <form method="POST">
<label>Digite o id da conta</label>
<input type="text" name="idconta">

<label>Digiite a descrição da movimentção </label>
<input type="text" name="descricao">

<label >Digite o valor da transição</label>
<input type="number" name="valor">

<label>Digite o tipo da transção</label>
<select name="opcoes">
    <option name="debito" value="Débito">Debito</option>
    <option name="Credito" value="Crédito">Credito</option>
</select>

<label>Data e hora da movimentações</label>
<input type="datetime" name="data" id="">

<label>Tipo movimento</label>
<select name="tipo"> 
 <option value="entrada">entrada</option>
 <option value="saida">saida</option>
</select>

<label>Digite o id da conta</label>
<input type="text" name="idconta">

<label>Digite o id da agencia</label>
<input type="text" name="idagencia">

<button>clica</button>
 </form>
    <button onclick="window.location.href='index.php'">Voltar</button>

</body>
</html>




<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $descricao = $_POST["descricao"];
    $valor = $_POST["valor"];
    $opcao = $_POST["opcoes"];
    $data = $_POST["data"];
    $tipo = $_POST["tipo"];
    $id_conta = $_POST["idconta"];
    $id_agencia = $_POST["idagencia"];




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


    $sql = "insert into movimentos(

 descricao, valor, 
 debito_credito, 
 data_hora, tipo_mov, 
 conta_id_conta, 
 agencia_id_agencia  
  )value(

'$descricao',
'$valor',
'$opcao',
'$data',
'$tipo',
'$id_conta',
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