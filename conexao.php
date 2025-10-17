<?php
$servername = "localhost :3306";
$username = "root";
$password = "root";
$dbname = "maison_depoque";
// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);
// Verificar conexão    
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
$conexao->set_charset("utf8");
?>