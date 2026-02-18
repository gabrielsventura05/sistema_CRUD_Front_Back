<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1BVTrB47erypG3tevi1U9Fv6BbNUBEiuiX" crossorigin="anonymous">
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
 <link rel="stylesheet" href="css/recoverPassword.css">
    <title>Recupera senha</title>
</head>
<body>
    
<nav class="navbar navbar-expand-lg fixed-top navbar-light ">
        <div class="container-fluid">
          <a class="navbar-brand" id="logo" href="#">Sistema | GV</a>
          
          <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
           
          </div>
        </div>
      </nav>

       <form action="validaLogin.php" method="POST">
        <h1>Recuperar senha</h1>
        <div style="margin-top: 20%;">
        <label for="">Email</label>
        
        <br>
        <input type="text" name="email" placeholder="Insira seu email " >
        <br><br>
        
        <input class="submit" type="submit" name="submit" value="Enviar" >
        </div>
    </form>

</body>
</html>