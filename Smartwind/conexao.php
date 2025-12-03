<?php
$servername = "localhost";
$username = "root";
$password = ""; // se estiver vazio, deixe vazio mesmo
$database = "sistema_usuarios";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>

