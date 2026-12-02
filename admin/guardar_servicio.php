<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id          = $_POST['id'] ?? '';
    $titulo      = trim($_POST['titulo']);
    $precio      = floatval($_POST['precio']);
    $descripcion = $_POST['descripcion']; 

    if (empty($titulo) || empty($descripcion) || $precio < 0) {
        header("Location: dashboard.php?status=error&msg=Campos+inválidos");
        exit;
    }

    try {
        $rutaImagenFinal = $_POST['imagen_actual'] ?? '';
        $rutaPdfFinal    = $_POST['pdf_actual'] ?? '';

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extImg = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $permitidasImg = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($extImg, $permitidasImg)) {
                header("Location: dashboard.php?status=error&msg=Formato+de+imagen+no+permitido");
                exit;
            }

            $nombreImg = uniqid('img_') . '.' . $extImg;
            $destinoImg = '../uploads/imagenes/' . $nombreImg;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destinoImg)) {
                if (!empty($rutaImagenFinal) && file_exists('../' . $rutaImagenFinal)) {
                    unlink('../' . $rutaImagenFinal);
                }
                $rutaImagenFinal = 'uploads/imagenes/' . $nombreImg;
            }
        }

        if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
            $extPdf = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));

            if ($extPdf !== 'pdf') {
                header("Location: dashboard.php?status=error&msg=El+documento+debe+ser+PDF");
                exit;
            }

            $nombrePdf = uniqid('doc_') . '.pdf';
            $destinoPdf = '../uploads/pdfs/' . $nombrePdf;

            if (move_uploaded_file($_FILES['pdf']['tmp_name'], $destinoPdf)) {
                if (!empty($rutaPdfFinal) && file_exists('../' . $rutaPdfFinal)) {
                    unlink('../' . $rutaPdfFinal);
                }
                $rutaPdfFinal = 'uploads/pdfs/' . $nombrePdf;
            }
        }

        if (empty($id) && (empty($rutaImagenFinal) || empty($rutaPdfFinal))) {
            header("Location: dashboard.php?status=error&msg=Debes+subir+imagen+y+PDF");
            exit;
        }

        if (empty($id)) {
            $sql = "INSERT INTO servicios (titulo, descripcion, precio, ruta_imagen, ruta_pdf) 
                    VALUES (:titulo, :descripcion, :precio, :imagen, :pdf)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo'      => $titulo,
                ':descripcion' => $descripcion,
                ':precio'      => $precio,
                ':imagen'      => $rutaImagenFinal,
                ':pdf'         => $rutaPdfFinal
            ]);
            header("Location: dashboard.php?status=created");
        } else {
            $sql = "UPDATE servicios 
                    SET titulo = :titulo, descripcion = :descripcion, precio = :precio, 
                        ruta_imagen = :imagen, ruta_pdf = :pdf 
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo'      => $titulo,
                ':descripcion' => $descripcion,
                ':precio'      => $precio,
                ':imagen'      => $rutaImagenFinal,
                ':pdf'         => $rutaPdfFinal,
                ':id'          => $id
            ]);
            header("Location: dashboard.php?status=updated");
        }
        exit;

    } catch (PDOException $e) {
        header("Location: dashboard.php?status=error&msg=Error+en+base+de+datos");
        exit;
    }
}
?>