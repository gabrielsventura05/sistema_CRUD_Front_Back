<?php

session_start();
print_r($_SESSION);

if ((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']))) {

    unset($_SESSION['email']);
    unset($_SESSION['senha']);
    header('Location: Login.php');
}

$logado = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEMA - GV</title>
</head>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand " href="#">SISTEMA - GV></a>

            <button class="navbar-toggler" type="button">
            <span class="navbar-toggler-icon"></span>
</button>
</div>
    
    <div class="d-flex">
        <a href="Sair.php" class="btn btn-danger me-5">Sair</a>

    </div>
    </nav>
<div class="text-center">
    <?php
        echo "<h4>Bem vindo <u>$logado</u></h4>"

    ?>
    </div>


    
</body>
</html>