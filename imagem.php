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
$sql = "SELECT imagem FROM produtos WHERE id = $id LIMIT 6";
$result = $connection->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    header("Content-Type: image/jpg");
    echo $row['imagem'];
} else {
    header("Content-Type: image/png");
    readfile("img\imagemdefundo.jpg");
}
$connection->close();
