<?php
// Conexão com o banco
$conn = new mysqli('localhost', 'root', '', 'locadoraa');

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// Pega o termo digitado (se houver)
$busca = isset($_POST['buscar']) ? $_POST['buscar'] : '';

// Monta a consulta
$res = false; // valor padrão
if (!empty($busca)) {
    $sql = "SELECT nome, cpf, mae, ano_nascimento FROM alunos WHERE nome LIKE '%$busca%'";
    $res = $conn->query($sql);
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Buscar Alunos</title>
</head>
<body>

<h2>Buscar Alunos</h2>

<!-- 4️ Formulário -->
<form method="post">
    <input type="text" name="buscar" placeholder="Digite o nome" value="<?php echo htmlspecialchars($busca); ?>">
    <button type="submit">Buscar</button>
</form>

<hr>

<!-- 5️ Mostra resultados -->
<?php
if ($res && $res->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Mãe</th>
            <th>Nascimento</th>
          </tr>";

    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['nome']}</td>
                <td>{$row['cpf']}</td>
                <td>{$row['mae']}</td>
                <td>{$row['ano_nascimento']}</td>
              </tr>";
    }

    echo "</table>";
} elseif (!empty($busca)) {
    echo "<p>Nenhum aluno encontrado.</p>";
}
?>


</body>
</html>
