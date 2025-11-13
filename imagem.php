<?php
$servername = "localhost";
$username = "root";
$password = "root";
$database = "maison_depoque";

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Falha na conexão: " . $connection->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// PEQUENA MELHORIA: Usar prepared statement para segurança
$sql = "SELECT imagem FROM produtos WHERE id = ? LIMIT 1";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    header("Content-Type: image/jpg");
    echo $row['imagem'];
} else {
    header("Content-Type: image/jpg");
    readfile("img/imagemdefundo.jpg");
}

$stmt->close();
$connection->close();
?>