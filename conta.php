<?php
    session_start();

    $_SESSION["login"] = $_POST["login"]; //whats this ???
    $_SESSION["senha"] = $_POST["senha"]; // i am goku 

    if ($_SESSION["login"] != true){
        echo "<h1>Erro de login!</h1><p>Parece que você não fez login. Clique <a href=\"./login.php\">aqui</a> para fazer login.</p>";
        return;
    }
?>



<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <?php

        $server = "localhost";
        $login = $_SESSION["login"];
        $senha = $_SESSION["senha"];
        $banco = "meusite";

        $conexao = mysqli_connect($server, $login, $senha, $banco);

        if (!$conexao){
            echo "<h1>Erro de conexão</h1><p>Clique <a href=\"./index.php\">aqui</a> para voltar para a página principal.</p>";
            return;
        }

        $sql = "SELECT data_lancamento, gerenciador_sistemas, ambiente_desktop, arquiteturas, recomendacao_uso, requisitos_hardware, nivel_dificuldade
                FROM usuarios WHERE login = \"$_SESSION[login]\";";

        $res = mysqli_query($conexao, $sql);

        $res = mysqli_fetch_assoc($res);

        echo "<form method=\"post\" action=\"tabela.php\">
            Gerenciador de sistemas: <input type=\"text\" name=\"gerenciador_sistemas\" value=\"$res[gerenciador_sistemas]\"></input><br/>
            Ambiente de desktop: <input type=\"text\" name=\"ambiente_desktop\" value=\"$res[ambiente_desktop]\"></input><br/>
            Arquiteturas de software: <input type=\"text\" name=\"arquiteturas\" value=\"$res[arquiteturas]\"></input><br/>
            Recomendação de uso: <input type=\"text\" name=\"recomendacao_uso\" value=\"$res[recomendacao_uso]\"></input><br/>
            Requisitos de hardware: <input type=\"text\" name=\"requisitos_hardware\" value=\"$res[requisitos_hardware]\"></input><br/>
            Nível de dificuldade: <input type=\"text\" name=\"nivel_dificuldade\" value=\"$res[nivel_dificuldade]\"></input><br/>
            <input type=\"submit\"/>
        </form>";

        ?>

    </body>
</html>