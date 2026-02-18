<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
 
    <title>Login | Gabriel Ventura</title>
    <link rel="stylesheet" href="css/Login.css">
</head>
<body>

 <nav class="navbar navbar-expand-lg fixed-top navbar-light ">
        <div class="container-fluid">
          <a class="navbar-brand" id="logo" href="index.php">Sistema | GV</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
           
          </div>
        </div>
      </nav>

      <?php

      session_start();
        if(isset($_SESSION['msgErroLogin'])) {
          ?>
        <div class="alert-login container-alert container">
        <div class=" alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['msgErroLogin']?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        </div>
      

        <?php
         unset($_SESSION['msgErroLogin']);
        }
      ?>

      
    <form action="validaLogin.php" method="POST">
        <h1>Login</h1>
        <label for="">Email</label>
        <br>
        <input type="text" name="email" >
        <br><br>
        <label>Senha</label>
        <br>
        <input type="password" name="senha" >
        <br><br>
        <input class="submit" type="submit" name="submit" value="Enviar" >
    </form>

    <div class="recover text-center">
      <a  href="">Recuperar senha</a>
      
    </div>
    <div class="register text-center">
      <p>Não tem cadastro ?<a href="Formulario.php"> Cadastre-se aqui</a></p>
    </div>
    
</body>
</html>