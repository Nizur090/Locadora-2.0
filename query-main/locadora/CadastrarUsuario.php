<?php
    include 'conexão.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $data_nasc = $_POST["data_nascimento"];
    $endereco = $_POST["endereco"];
    $telefone = $_POST["telefone"];

    $stmt = $conn->prepare("INSERT INTO usuarios (nome, data_nascimento, endereco, telefone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $data_nasc, $endereco, $telefone);

    if ($stmt->execute()) {
        echo "<p> Usuário cadastrado com sucesso!</p>";
    } else {
        echo "<p> Erro: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Cadratar Usuarios</h2>

    <form action="CadastrarUsuario.php" method="post">
        Nome :<input type="text" name="nome" required><br><br>
        Data_Nascimento: <input type="date" name="data_nascimento" required><br><br>
        Endereço: <input type="text" name="endereco" required><br><br>
        Telefone: <input type="text" name="telefone" required><br><br>
        <input type="submit" value="Cadastrar">
    </form>

    <a href="inicio.php">
    <button>Voltar à tela inicial</button>
</a>
</body>
</html>