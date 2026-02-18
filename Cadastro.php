<?php

include_once("config.php");

session_start();

if (isset($_POST['submit'])) {

   /* print_r($_POST['nome']);
    echo "<br>";
    print_r($_POST['email']);
       echo "<br>";
    print_r($_POST['telefone']);
       echo "<br>";
       print_r($_POST['data_nascimento']);
         echo "<br>";
        print_r($_POST['cidade']);
          echo "<br>";
         print_r($_POST['estado']);
           echo "<br>";
             print_r($_POST['endereco']);
 */
 
          echo "<br>";

         

          $nome = $_POST['nome'];
          $email = $_POST['email'];
          $senha =  md5($_POST['senha']);
          $telefone = $_POST['telefone'];
          $sexo = $_POST['genero'];
          $data_nasc = $_POST['data_nascimento'];
          $cidade = $_POST['cidade'];
          $estado = $_POST['estado'];
          $endereco = $_POST['endereco'];

          $result = mysqli_query($conexao, "INSERT INTO usuario(nome, email, senha, telefone, sexo, data_nasc, cidade, estado, endereco) 
          VALUES ('$nome', '$email', '$senha','$telefone', '$sexo', '$data_nasc', '$cidade', '$estado', '$endereco' )");

        $result = $conexao->query($result);

        $_SESSION['cadastroSucesso'] = "Registro cadastro com sucesso !";

 header("Location: Formulario.php");
exit;
 
   

}




?>
