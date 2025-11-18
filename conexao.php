<?php
$servername = "localhost:3306";
$username = "root";
$password = "root";
$dbname = "maison_depoque";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão    
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Definir charset e collation para evitar erros de conversão
$conn->set_charset("utf8mb4");
$conn->query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

// Alias para compatibilidade com arquivos que usam $conexao
$conexao = $conn;