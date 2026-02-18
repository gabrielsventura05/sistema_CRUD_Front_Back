<?php

include_once("config.php");

if(!empty($_GET['id'])){
    $id = $_GET['id'];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="css/confirmDelete.css">
    <title>Document</title>
</head>
<body>
    <!--PARTE PHP-->

<!--PARTE HTML PARA EXIBIR AS MENSAGENS-->
<div class="confirm">
<h3>Tem certeza que quer excluir esse registro?</h3>
<br>

<div  class=" links-confirm">
<a class="btn btn-md btn-danger" href="Delete.php?id=<?php echo $id?>">Sim</a>
<a class="btn btn-md btn-success" href="Tabela.php">Não</a>
</div>

</div>
<?php
}

?>
</body>
</html>

