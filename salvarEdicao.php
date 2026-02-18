<?php

session_start();

include_once('config.php');

if (isset($_POST['update'])) {


  

$id = $_POST['id'];
 $nome = $_POST['nome'];
$email = $_POST['email'];
  $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
$sexo = $_POST['genero'];
 $data_nasc = $_POST['data_nascimento'];
$cidade = $_POST['cidade'];
  $estado = $_POST['estado'];
 $endereco = $_POST['endereco'];

 $sqlUpdate = "UPDATE usuario SET nome = '$nome', email = '$email', senha  = '$senha', telefone = '$telefone', 
sexo = '$sexo', data_nasc = '$data_nasc', cidade = '$cidade', estado = '$estado', endereco = '$endereco'
WHERE id = '$id'";

$result = mysqli_query($conexao, $sqlUpdate);

$_SESSION['msgEdicao'] = "Registro editado com sucesso";


}

header("location: Tabela.php");
exit;
?>