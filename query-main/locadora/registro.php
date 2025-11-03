<?php
 include 'conexão.php';

//$id_usuario = 3; // ou $_POST['id_usuario'] se vier de um formulário

$stmt = $conn->prepare("
    SELECT u.nome AS usuario, f.nome AS filme, f.genero, f.ano_lancamento
    FROM filmes_locados fl
    JOIN usuarios u ON fl.id_usuario = u.id
    JOIN filmes f ON fl.id_filme = f.id
");


$result = $stmt->execute() ? $stmt->get_result() : false;

if ($result && $result->num_rows > 0) {
    echo "<h2>Filmes locados por todos os usuários</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>
            <th>Usuário</th>
            <th>Filme</th>
            <th>Gênero</th>
            <th>Ano de Lançamento</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['usuario']}</td>
                <td>{$row['filme']}</td>
                <td>{$row['genero']}</td>
                <td>{$row['ano_lancamento']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>Nenhuma locação encontrada.</p>";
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
    <a href="inicio.php">
    <button>Voltar à tela inicial</button>
</a>
</body>
</html>
