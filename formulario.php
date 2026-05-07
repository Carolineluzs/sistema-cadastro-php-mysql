<?php 
include_once('config.php');

if (isset($_POST['submit'])){

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];

    $result = mysqli_query($conexao, 
        "INSERT INTO usuarios(nome, email, telefone) 
         VALUES ('$nome', '$email', '$telefone')"
    );

    if($result){
        echo "Salvo com sucesso!";
    } else {
        echo "Erro ao salvar";
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <form action="formulario.php" method="POST">
            <fieldset>
                <legend><b>Formulário de Clientes</b></legend>
                <br>
                <div class="inputBox">
                    <input type="text" name="nome" id="nome" class="inputUser" required>
                    <label for="nome">Nome Completo</label>
                </div>
                <br><br>
                <div class="inputBox">
                    <input type="text" name="email" id="email" class="inputUser" required>
                    <label for="email">Email</label>
                </div>
                <br><br>
                <div class="inputBox">
                    <input type="text" name="telefone" id="telefone" class="inputUser" required>
                    <label for="nome">Telefone</label>
                </div>  
                <br><br>
               
                <input type="submit" name="submit" value="Enviar" id="submit">
                
                

            </fieldset>
        </form>

    </div>
</body>
</html>