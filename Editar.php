
<?php

if (!empty($_GET['id'])) {

          include_once('config.php');

          $id = $_GET['id'];
        
      /*CONFIRMAÇÃO DE EDIÇÃO*/
     /*echo "<p style='text-align: center'>Tem certeza que deseja editar esse registro?</p>";
    echo "<br>";
    echo "<div style='text-align: center; justify-content: space-around;'>";
    echo "<a style='margin-right: 60px;' href='Editar.php?id=$id'>Sim</a>";
    echo "<a href='Tabela.php'>Não</a>";
    echo "</div>";*/


          $sqlSelect = "SELECT * FROM usuario WHERE id = $id";

          $result = $conexao->query($sqlSelect);
        
          if ($result->num_rows > 0) {

          while ($rows = mysqli_fetch_assoc($result)) {

          
        /*Os campos dentro de $rows devem ser exatamente como está no*/ 
        $nome = $rows['nome'];
          $email = $rows['email'];
          $senha = $rows['senha'];
          $telefone = $rows['telefone'];
          $sexo = $rows['sexo'];
          $data_nasc = $rows['data_nasc'];
          $cidade = $rows['cidade'];
          $estado = $rows['estado'];
          $endereco = $rows['endereco'];
          }

          }
          else {

          header('Location: Tabela.php');
          }

         

         
}
 

?>




<!DOCTYPE html>
<html lang="en">

<br><br><br>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     
    <title>Formulário | Gabriel Ventura</title>
    <link rel="stylesheet" href="css/Formulario.css">
</head>
<body>

 
    <div class="box">
        <form action="salvarEdicao.php"  method="POST">
            <fieldset>
                <legend><b>Cadastro de cliente</b></legend>
            
            <br>
            <div class="inputBox">
                <input type="text" name="nome" id="nome" class="inputUser" value="<?php echo $nome ?>" required>
                <label for="nome" class="labelInput">Nome</label>
                
            </div>
            <br><br>
            <div class="inputBox">
                <input type="text" name="email" id="email" class="inputUser" value="<?php echo $email ?>" required>
                <label for="email" class="labelInput">Email</label>

            </div>
             <br><br>
             <div class="inputBox">
                <input type="text" name="senha" id="senha" class="inputUser"  value="<?php echo $senha ?>" required>
                <label for="senha" class="labelInput">Senha</label>

            </div>
            <br><br>
                <div class="inputBox">
                    <input type="tel" name="telefone" id="telefone" class="inputUser" value="<?php echo $telefone ?>" required>
                    <label for="telefone" class="labelInput">Telefone</label>
                </div>
                <p>Sexo:</p>
                <input type="radio" id="feminino" name="genero" value="feminino" <?php echo $sexo == 'feminino' ? 'checked' : '' ?> required>
                <label for="feminino">Feminino</label>
                <br>
                <input type="radio" id="masculino" name="genero" value="masculino" <?php echo $sexo == 'masculino' ? 'checked' : '' ?> required>
                <label for="masculino">Masculino</label>
                <br>
                <input type="radio" id="outro" name="genero" value="outro" <?php echo $sexo == 'outro' ? 'checked' : '' ?> required>
                <label for="outro">Outro</label>
                <br><br>
                <label for="data_nascimento"><b>Data de Nascimento:</b></label>
                <input type="date" name="data_nascimento" id="data_nascimento" value="<?php echo $data_nasc ?>" required>
                <br><br><br>
                <div class="inputBox">
                    <input type="text" name="cidade" id="cidade" class="inputUser" value="<?php echo $cidade ?>" required>
                    <label for="cidade" class="labelInput">Cidade</label>
                </div>
                <br><br>
                <div class="inputBox">
                    <input type="text" name="estado" id="estado" class="inputUser" value="<?php echo $telefone ?>" required>
                    <label for="estado" class="labelInput">Estado</label>
                </div>
                <br><br>
                <div class="inputBox">
                    <input type="text" name="endereco" id="endereco" class="inputUser" value="<?php echo $endereco ?>" required>
                    <label for="endereco" class="labelInput">Endereço</label>
                </div>
                <br><br>
                <input type="hidden" name = "id" value = "<?php echo $id ?>">
                <input type="submit" name="update" id="update">
            </fieldset>
        </form>
    </div>
    
    
</body>
</html>