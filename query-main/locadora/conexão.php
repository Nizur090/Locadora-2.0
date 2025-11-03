<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "locadoraaa";

// Conecta ao MySQL sem especificar o banco
$conn = new mysqli($servername, $username, $password);

// Checa conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Cria o banco de dados se não existir
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
} else {
    die("Erro ao criar banco de dados: " . $conn->error);
}

// Seleciona o banco
$conn->select_db($dbname);

// Cria a tabela 'usuarios' se não existir
$sql = "
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    data_nascimento DATE,
    endereco VARCHAR(150),
    telefone VARCHAR(20)
)";
if ($conn->query($sql) === FALSE) {
    die("Erro ao criar tabela 'usuarios': " . $conn->error);
}

// Cria a tabela 'filmes' se não existir
$sql = "
CREATE TABLE IF NOT EXISTS filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    genero VARCHAR(50),
    ano_lancamento YEAR
)";
if ($conn->query($sql) === FALSE) {
    die("Erro ao criar tabela 'filmes': " . $conn->error);
}

// Cria a tabela 'filmes_locados' se não existir
$sql = "
CREATE TABLE IF NOT EXISTS filmes_locados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    id_filme INT,
    data_locacao DATE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
    FOREIGN KEY (id_filme) REFERENCES filmes(id)
)";
if ($conn->query($sql) === FALSE) {
    die("Erro ao criar tabela 'filmes_locados': " . $conn->error);
}

?>
