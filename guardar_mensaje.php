<?php
header('Content-Type: application/json');
require_once 'config/conexion.php';

$datos = json_decode(file_get_contents("php://input"), true);
$nombre  = trim($datos['nombre'] ?? '');
$correo  = trim($datos['correo'] ?? '');
$mensaje = trim($datos['mensaje'] ?? '');

if (empty($nombre) || empty($correo) || empty($mensaje)) {
    echo json_encode(['success' => false, 'message' => 'Completa todos los campos.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO mensajes (nombre, correo, mensaje) VALUES (:nombre, :correo, :mensaje)");
    $stmt->execute([':nombre' => $nombre, ':correo' => $correo, ':mensaje' => $mensaje]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al guardar tu solicitud.']);
}
?>