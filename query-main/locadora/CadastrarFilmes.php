<?php
    include 'conexão.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($conn->connect_error) {
        die("Falha na conexão: " . $conn->connect_error);
    }

    $nome = $_POST["nome"];
    $genero = $_POST["genero"];
    $ano = $_POST["ano_lancamento"];

  $stmt = $conn->prepare("INSERT INTO filmes (nome, genero, ano_lancamento) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nome, $genero, $ano); // s = string, i = inteiro

    if ($stmt->execute()) {
        echo "<p>Filme cadastrado com sucesso!</p>";
    } else {
        echo " Erro: " . $stmt->error;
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
    <form action="CadastrarFilmes.php" method="POST">
        Nome: <input type="text" name="nome" required><br><br>
        Genero: <input type="text" name="genero" required><br><br>
        Ano_Lançamento: <input type="number" name="ano_lancamento" required><br><br>
        <input type="submit" value="Cadastrar">
    </form>

    <a href="inicio.php">
    <button>Voltar à tela inicial</button>
</a>

</body>
</html>