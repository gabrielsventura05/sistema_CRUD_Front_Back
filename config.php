<?php

$host = "localhost";
$username = "root";
$password = "segredo1@";
$dbname = "sistema_crud";

$conexao = new mysqli($host, $username, $password, $dbname);

if ($conexao->connect_errno) {

    echo "Erro ".mysqli_connect_error();
}

else {

    //echo "conectado";
}

?>