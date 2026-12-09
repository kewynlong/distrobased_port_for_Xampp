<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $conexao = mysqli_connect("localhost", "root", "", "meusite");
    mysqli_set_charset($conexao, "utf8mb4");

    $sql = "INSERT INTO usuarios
        (login, senha, data_lancamento, gerenciador_sistemas,
         ambiente_desktop, arquiteturas, recomendacao_uso,
         requisitos_hardware, nivel_dificuldade)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $consulta = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $consulta,
        "sssssssss",
        $_POST["login"],
        $_POST["senha"],
        $_POST["data_lancamento"],
        $_POST["gerenciador_sistemas"],
        $_POST["ambiente_desktop"],
        $_POST["arquiteturas"],
        $_POST["recomendacao_uso"],
        $_POST["requisitos_hardware"],
        $_POST["nivel_dificuldade"]
    );

    if (mysqli_stmt_execute($consulta)) {
        echo "Usuário criado com sucesso!";
        echo '<br><a href="login.php">Fazer login</a>';
    } else {
        echo "Erro: esse login talvez já exista.";
    }

    exit;
}
?>

<h1>Criar usuário</h1>

<form method="post">
    Login:
    <input type="text" name="login" required><br>

    Senha:
    <input type="password" name="senha" required><br>

    Data de lançamento:
    <input type="date" name="data_lancamento" required><br>

    Gerenciador de sistemas:
    <input type="text" name="gerenciador_sistemas" required><br>

    Ambiente desktop:
    <input type="text" name="ambiente_desktop" required><br>

    Arquiteturas:
    <input type="text" name="arquiteturas" required><br>

    Recomendação de uso:
    <input type="text" name="recomendacao_uso" required><br>

    Requisitos de hardware:
    <select name="requisitos_hardware" required>
        <option value="Retro">Retro</option>
        <option value="Fraco">Fraco</option>
        <option value="Padrão">Padrão</option>
        <option value="Pesado">Pesado</option>
    </select><br>

    Nível de dificuldade:
    <select name="nivel_dificuldade" required>
        <option value="Iniciante">Iniciante</option>
        <option value="Intermediário">Intermediário</option>
        <option value="Avançado">Avançado</option>
    </select><br>

    <button type="submit">Criar usuário</button>
</form>