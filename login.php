<?php
session_start();
header('Content-Type: application/json');
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($usuario) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
        exit;
    }

    // Buscar usuario en tabla login
    $sql = "SELECT id, Usuario, Contraseña FROM login WHERE Usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verificar contraseña (usando password_verify porque guardamos con hash)
        if (password_verify($password, $user['Contraseña'])) {
            // Login exitoso
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['usuario'] = $user['Usuario'];

            echo json_encode([
                'success' => true,
                'message' => 'Login exitoso',
                'redirect' => 'asistencia.index.html'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
    }

    $stmt->close();
    $conn->close();
}
