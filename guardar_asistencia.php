<?php
header('Content-Type: application/json');
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $cedula = $_POST['cedula'] ?? '';
    $cargo = $_POST['cargo'] ?? '';
    $password = $_POST['password'] ?? '';
    $foto = $_POST['foto'] ?? '';

    // Validar campos
    if (
        empty($nombre) || empty($apellido) || empty($cedula) ||
        empty($cargo) || empty($password) || empty($foto)
    ) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
        exit;
    }

    // Insertar en la tabla asistencia
    $sql = "INSERT INTO asistencia (Nombre, Apellido, Cedula, Cargo, contraseña, Foto) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisss", $nombre, $apellido, $cedula, $cargo, $password, $foto);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Asistencia registrada correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar: ' . $conn->error]);
    }

    $stmt->close();
    $conn->close();
}
