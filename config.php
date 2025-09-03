<?php
$host = "127.0.0.1"; // o "127.0.0.1:3306"
$usuario = "root";
$contrasena = "";
$bd = "asistcontrol";

$conn = new mysqli($host, $usuario, $contrasena, $bd);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {
    echo "Conexión exitosa";
}
?>
