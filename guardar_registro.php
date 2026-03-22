<?php
header('Content-Type: application/json');
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombres = $_POST['nombres'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $cedula = $_POST['cedula'] ?? '';
    $cargo = $_POST['cargo'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validar campos vacíos
    if (
        empty($nombres) || empty($apellidos) || empty($cedula) || empty($cargo) ||
        empty($telefono) || empty($correo) || empty($password) || empty($confirm_password)
    ) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
        exit;
    }

    // Validar que las contraseñas coincidan
    if ($password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Las contraseñas no coinciden']);
        exit;
    }

    // Verificar si la cédula ya existe
    $check_sql = "SELECT id FROM `registro personal` WHERE Cedula = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $cedula);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Ya existe un registro con esta cédula']);
        $check_stmt->close();
        $conn->close();
        exit;
    }
    $check_stmt->close();

    // Insertar en la tabla registro personal
    $sql = "INSERT INTO `registro personal` (Nombre, Apellido, Cedula, Cargo, telefono, correo, nueva_contraseña, confirmar_contraseña) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssss", $nombres, $apellidos, $cedula, $cargo, $telefono, $correo, $password, $confirm_password);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => '✅ Registro completado exitosamente',
            'id' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar: ' . $conn->error]);
    }

    $stmt->close();
    $conn->close();
}
