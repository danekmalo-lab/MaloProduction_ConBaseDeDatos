<?php
session_start();
header('Content-Type: application/json');
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$datos = json_decode(file_get_contents("php://input"), true);
$id = $datos['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT ruta_imagen, ruta_pdf FROM servicios WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $servicio = $stmt->fetch();

    if ($servicio) {
        if (!empty($servicio['ruta_imagen']) && file_exists('../' . $servicio['ruta_imagen'])) {
            unlink('../' . $servicio['ruta_imagen']);
        }
        if (!empty($servicio['ruta_pdf']) && file_exists('../' . $servicio['ruta_pdf'])) {
            unlink('../' . $servicio['ruta_pdf']);
        }

        $del = $pdo->prepare("DELETE FROM servicios WHERE id = :id");
        $del->execute([':id' => $id]);

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Servicio no encontrado']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar']);
}
?>