<?php
session_start();
include_once("config.php");


/*VALIDA AS SESSOES*/
if ((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']))) {

    unset($_SESSION['email']);
    unset($_SESSION['senha']);
    header('Location: Login.php');
}

$email = $_SESSION['email'];
$senha = $_SESSION['senha'];

$selectName = "SELECT nome FROM usuario WHERE email = '$email' and senha = '$senha'";



$resultName = $conexao->query($selectName);

 while($name = mysqli_fetch_assoc($resultName)) {

    $_SESSION['nome'] = $name['nome'];

    $nome = $_SESSION['nome'];


 }
 /*FIM VALIDACAO DAS SESSOES */



if(!empty($_GET['search'])){

    $data = $_GET['search'];
    
  
    $sql = "SELECT * FROM usuario WHERE nome LIKE '%$data%' or email LIKE '%$data%' ORDER BY id DESC";
}
else {
 

$sql= "SELECT * FROM usuario ORDER BY id DESC";



}



$result = $conexao->query($sql);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistemas | GV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/Tabela.css">
</head>
<body >
    <nav class=" nav navbar navbar-expand-lg fixed-top navbar-light ">
        <div class="container-fluid">
          <a class="navbar-brand" id="logo" href="index.php">Sistema | GV</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
              
              <li class="nav-item " id="link-logout">
                <a class="nav-link" href="Sair.php">Sair</a>
              </li>
              
            </ul>
          </div>
        </div>
      </nav>

      <?php

      /*NOTIFICACOES */

?>
    
      <div class="section">
    
     <?php 
     
     if(isset($_SESSION['msgEdicao'])) {
  ?>
<div class="container-alert container">
<div class=" alert alert-success alert-dismissible fade show" role="alert">
 <?php echo $_SESSION['msgEdicao']?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
</div>
<?php
unset($_SESSION['msgEdicao']);
}

else if (isset($_SESSION['msgDelete'])) {

?>
<div class="container-alert container">
<div class=" alert alert-success alert-dismissible fade show" role="alert">
 <?php echo $_SESSION['msgDelete']?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
</div>
<?php
unset($_SESSION['msgDelete']);
}


     
     echo "<h4>Bem vindo $nome</h4>"; ?>

<div class="box-search">
  <input type="search" class="form-control w-25" placeholder="Pesquisar" id="pesquisar">
  <button onclick="searchData()" class="btn btn-sm btn-primary">
   <svg xmlns="http://www.w3.org/2000/svg" width="25" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
</svg>
  </button>
</div>     
    

</div>
    <div style="margin-top: -5%;" class="mx-5 ">
        <table class="table text-white table-bg">
          <thead >
            <tr>
                
                <th scope="col">Nome</th>
              
                <th scope="col">Email</th>
                <th scope="col">Telefone</th>
                <th scope="col">Sexo</th>
                <th scope="col">Data de Nascimento</th>
                <th scope="col">Cidade</th>
                <th scope="col">Estado</th>
                <th style="width: 190px; " scope="col">Endereço</th>
                <th  scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
    
              <?php
                while($rows = mysqli_fetch_assoc($result)) {
<<<<<<< HEAD
              ?>
                <tr>
                 <td><?php echo $rows['nome'] ?></td>
                 <td><?php echo $rows['email'] ?></td>
                 <td><?php echo $rows['telefone']; ?></td>
                 <td><?php echo $rows['sexo']; ?></td>
                 <td><?php echo $rows['data_nasc']; ?></td>
                 <td><?php echo $rows['cidade']; ?></td>
                  <td><?php echo $rows['estado']; ?></td>
                   <td><?php echo $rows['endereco']; ?> </td>
                 <td>
                  <a class="btn btn-sm btn-primary" href="Editar.php?id=<?php echo $rows['id']?>">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                    <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                  </svg>
                </a>
                 <a class="btn btn-sm btn-danger" data-bs-toggle="modal"
                data-bs-target="#modalExcluir<?= $rows['id'] ?>">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                  </svg>
                </a>
                   </td> 

                  </tr>

  <div class="modal fade" id="modalExcluir<?= $rows['id'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Confirmar Exclusão</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Tem certeza que deseja excluir esse registro
       
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Cancelar
        </button>

        <a href="delete.php?id=<?= $rows['id'] ?>"
           class="btn btn-danger">
           Confirmar Exclusão
        </a>
      </div>

    </div>
  </div>
</div>

                  <?php
=======

                  echo "<tr>";
                    echo "<td>".$rows['nome']."</td>";
                    echo "<td>".$rows['email']."</td>";
                    echo "<td>".$rows['telefone']."</td>";
                    echo "<td>".$rows['sexo']."</td>";
                    echo "<td>".$rows['data_nasc']."</td>";
                    echo "<td>".$rows['cidade']."</td>";
                     echo "<td>".$rows['estado']."</td>";
                      echo "<td>".$rows['endereco']."</td>";
                    echo "<td>
                  <a class='btn btn-sm btn-primary' href='Editar.php?id=$rows[id]'>
                  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil' viewBox='0 0 16 16'>
                    <path d='M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325'/>
                  </svg>
                </a>
                 <a class='btn btn-sm btn-danger' href='confirmDelete.php?id=$rows[id]'>
                  <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash' viewBox='0 0 16 16'>
                    <path d='M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z'/>
                    <path d='M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z'/>
                  </svg>
                </a>
                   </td> ";

                  echo "</tr>";
>>>>>>> 96903ccf871612a0e52c837914a0b8e664a48058
                   }
              ?>

          </td>
          </tr>
         </tbody>

        </table>

      </div>
         
</body>

<script>
    var search = document.getElementById('pesquisar');

    search.addEventListener("keydown", function(event){

    if (event.key == "Enter"){
      
      searchData();

    }
    })

    /*Essa função pega o valor do input e manda para url */
    function searchData() {
        window.location = 'Tabela.php?search='+search.value;

    }
</script>
</html>