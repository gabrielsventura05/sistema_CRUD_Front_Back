<?php

session_start();
//print_r($_REQUEST);
if (isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['senha'])) {

    include_once("config.php");
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    /*print_r("Email: ".$email);
    echo "<br>";
    print_r("Senha: ".$senha);
*/
    $sql = "SELECT * FROM usuario WHERE email = '$email' and senha = '$senha'";

    $result = $conexao->query($sql);

    if (mysqli_num_rows($result) < 1) {

     $_SESSION['msgErroLogin'] = "Email ou senha incorretos";
        unset($_SESSION['email']);
        unset($_SESSION['senha']);
       
       

          header("Location: Login.php");
    } 
    else {
        $_SESSION['email'] = $email;
        $_SESSION['senha'] = $senha;

      header("Location: Tabela.php");
    }

} else {

    header("location: Login.php");
}


?>