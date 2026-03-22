<?php
header('Content-Type: application/json');
require_once 'conexion.php';

$sql = "SELECT Nombre, Apellido, Cedula, Cargo, telefono, correo FROM `registro personal` ORDER BY id DESC";
$result = $conn->query($sql);

$registros = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $registros[] = $row;
    }
}

echo json_encode($registros);
$conn->close();
