<?php
include 'conexão.php';

// Quando o formulário for enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_POST["id_usuario"];
    $id_filme = $_POST["id_filme"];

    $stmt = $conn->prepare("INSERT INTO filmes_locados (id_usuario, id_filme) VALUES (?, ?)");
    $stmt->bind_param("ii", $id_usuario, $id_filme);

    if ($stmt->execute()) {
        echo "<p>Filme locado com sucesso!</p>";
    } else {
        echo "Erro: " . $stmt->error;
    }

    $stmt->close();
}

// Pegar lista de usuários
$usuarios = $conn->query("SELECT id, nome FROM usuarios");
$filmes = $conn->query("SELECT id, nome FROM filmes");

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Locação de Filmes</title>
</head>
<body>
    <h2>Locar Filme</h2>

    <form method="post">
    Usuário: 
    <select name="id_usuario" required>
        <option value="">Selecione...</option>
        <?php 
        foreach ($usuarios->fetch_all(MYSQLI_ASSOC) as $u) {
            echo "<option value='{$u['id']}'>{$u['nome']}</option>";
        }
        ?>
    </select>
    <br><br>

    Filme: 
    <select name="id_filme" required>
        <option value="">Selecione...</option>
        <?php 
        foreach ($filmes->fetch_all(MYSQLI_ASSOC) as $f) {
            echo "<option value='{$f['id']}'>{$f['nome']}</option>";
        }
        ?>
    </select>
    <br><br>

    <button type="submit">Locar Filme</button>
</form>

<a href="inicio.php">
    <button>Voltar à tela inicial</button>
</a>
</body>
</html>
