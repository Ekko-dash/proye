<?php
$host = "localhost";
$user = "root";      // tu usuario de MySQL
$pass = "";          // tu contraseña de MySQL
$db = "unermb";      // nombre de tu base de datos

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
