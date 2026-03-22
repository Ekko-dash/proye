<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$sql = "SELECT Nombre, Apellido, Cargo, Foto FROM asistencia ORDER BY ID DESC LIMIT 20";
$result = $conn->query($sql);

$asistencias = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $asistencias[] = $row;
    }
}

echo json_encode($asistencias);
$conn->close();
