<?php
session_start();

mysqli_report(MYSQLI_REPORT_OFF);

$conexao = mysqli_connect("localhost", "root", "", "meusite");

if (!$conexao) {
    echo '<h1>Erro de conexão</h1><p>Verifique se o MySQL está iniciado no XAMPP e se o banco meusite foi importado.</p>';
    exit;
}

mysqli_set_charset($conexao, "utf8mb4");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = $_SESSION["login"] ?? "";
    $recomendacao = trim($_POST["recomendacao_uso"] ?? "");

    if ($login !== "" && $recomendacao !== "") {
        $sql = "UPDATE usuarios 
                SET recomendacao_uso = ? 
                WHERE login = ?";

        $consulta = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($consulta, "ss", $recomendacao, $login);
        mysqli_stmt_execute($consulta);
    }
}

$resultado = $conexao->query(
    "SELECT login, recomendacao_uso 
     FROM usuarios 
     ORDER BY login"
);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela de Distros</title>
</head>
<body>
    <h1>Distros cadastradas</h1>

    <?php if ($resultado && $resultado->num_rows > 0): ?>
        <table border="1">
            <tr>
                <th>Nome da distro</th>
                <th>Uso recomendado</th>
            </tr>
            <?php while ($linha = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($linha["login"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($linha["recomendacao_uso"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nenhuma distro cadastrada ainda.</p>
    <?php endif; ?>

    <p><a href="login.php">Voltar para o login</a></p>
</body>
</html>
