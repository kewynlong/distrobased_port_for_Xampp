<?php
   session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1 style="text-align: center;">Fazer cadastro/login</h1>

    <p>
        Ainda não possui cadastro?
        <a href="cadastro.php">Criar usuário</a>
    </p>

    <form method="post" action="./conta.php">
        Login: <input type="text" name="login" required><br>
        Senha: <input type="password" name="senha" required><br>
        <input type="submit" value="Entrar">
    </form>
</body>
</html>
