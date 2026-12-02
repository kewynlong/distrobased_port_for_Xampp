<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo '<h1>Login necessário</h1><p>Preencha o formulário de login. <a href="./login.php">Voltar</a></p>';
    exit;
}

$login_digitado = trim($_POST["login"] ?? "");
$senha_digitada = $_POST["senha"] ?? "";

if ($login_digitado === "" || $senha_digitada === "") {
    echo '<h1>Erro de login!</h1><p>Informe o login e a senha. <a href="./login.php">Voltar</a></p>';
    exit;
}

$_SESSION["login"] = $login_digitado;
$_SESSION["senha"] = $senha_digitada;

$server = "localhost";
$usuario_banco = "root";
$senha_banco = "";
$banco = "meusite";

$conexao = mysqli_connect($server, $usuario_banco, $senha_banco, $banco);

if (!$conexao) {
    echo '<h1>Erro de conexão</h1><p>Verifique se o MySQL está iniciado no XAMPP e se o banco meusite foi importado. <a href="./index.php">Voltar</a></p>';
    exit;
}

mysqli_set_charset($conexao, "utf8mb4");

$sql = "SELECT data_lancamento,
               gerenciador_sistemas,
               ambiente_desktop,
               arquiteturas,
               recomendacao_uso,
               requisitos_hardware,
               nivel_dificuldade
        FROM usuarios
        WHERE login = ? AND senha = ?";

$consulta = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($consulta, "ss", $login_digitado, $senha_digitada);
mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);
$dados = mysqli_fetch_assoc($resultado);

if (!$dados) {
    echo '<h1>Erro de login!</h1><p>Login ou senha inválidos. <a href="./login.php">Tentar novamente</a></p>';
    exit;
}

function escapar($valor)
{
    return htmlspecialchars($valor ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conta - <?= escapar($login_digitado) ?></title>
</head>
<body>
    <h1>Informações da conta</h1>
    <p>Distro: <strong><?= escapar($login_digitado) ?></strong></p>

    <form method="post" action="tabela.php">
        Gerenciador de sistemas:
        <input type="text" name="gerenciador_sistemas" value="<?= escapar($dados["gerenciador_sistemas"]) ?>"><br>
        Ambiente de desktop:
        <input type="text" name="ambiente_desktop" value="<?= escapar($dados["ambiente_desktop"]) ?>"><br>
        Arquiteturas de software:
        <input type="text" name="arquiteturas" value="<?= escapar($dados["arquiteturas"]) ?>"><br>
        Recomendação de uso:
        <input type="text" name="recomendacao_uso" value="<?= escapar($dados["recomendacao_uso"]) ?>"><br>
        Requisitos de hardware:
        <input type="text" name="requisitos_hardware" value="<?= escapar($dados["requisitos_hardware"]) ?>"><br>
        Nível de dificuldade:
        <input type="text" name="nivel_dificuldade" value="<?= escapar($dados["nivel_dificuldade"]) ?>"><br>
        <input type="submit" value="Visualizar tabela">
    </form>

    <p><a href="./index.php">Voltar para a página inicial</a></p>
</body>
</html>
