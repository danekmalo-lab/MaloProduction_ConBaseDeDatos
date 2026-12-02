<?php
session_start();
require_once '../config/conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$servicioEditar = null;
if (isset($_GET['editar'])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM servicios WHERE id = :id");
    $stmtEdit->execute([':id' => $_GET['editar']]);
    $servicioEditar = $stmtEdit->fetch();
}

$servicios = $pdo->query("SELECT * FROM servicios ORDER BY id DESC")->fetchAll();

$mensajes = $pdo->query("SELECT * FROM mensajes ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaloProduction | Panel Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Monofett&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #111; font-family: 'Roboto', sans-serif; }
        .logo-font { font-family: 'Monofett', monospace; font-size: 2rem; }
        .btn-rojo { background-color: #e50914; color: #fff; font-weight: bold; }
        .btn-rojo:hover { background-color: #b80710; color: #fff; }
        .note-editor.note-frame { border-color: #444; background: #1a1a1a; }
        .note-editable { background-color: #1a1a1a !important; color: #fff !important; }
        .note-toolbar { background-color: #252525 !important; border-bottom: 1px solid #444 !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary px-4">
    <div class="container-fluid">
        <a class="navbar-brand logo-font" href="../index.php">
            MALO <span style="color: #e50914;">PRODUCTION</span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-danger">ADMIN: <?= htmlspecialchars($_SESSION['nombre']) ?></span>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Ver Sitio Público</a>
            <a href="../auth/logout.php" class="btn btn-sm btn-secondary">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="row g-4">
        
        <div class="col-lg-5">
            <div class="card bg-dark border-secondary shadow">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-danger fw-bold">
                        <?= $servicioEditar ? '✏️ Editar Servicio' : '➕ Nuevo Servicio Audiovisual' ?>
                    </h5>
                    <?php if ($servicioEditar): ?>
                        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <form action="guardar_servicio.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $servicioEditar['id'] ?? '' ?>">
                        <input type="hidden" name="imagen_actual" value="<?= $servicioEditar['ruta_imagen'] ?? '' ?>">
                        <input type="hidden" name="pdf_actual" value="<?= $servicioEditar['ruta_pdf'] ?? '' ?>">

                        <div class="mb-3">
                            <label class="form-label">Título del Paquete / Servicio</label>
                            <input type="text" name="titulo" class="form-control bg-black text-white border-secondary" 
                                   value="<?= htmlspecialchars($servicioEditar['titulo'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio ($ MXN)</label>
                            <input type="number" step="0.01" name="precio" class="form-control bg-black text-white border-secondary" 
                                   value="<?= htmlspecialchars($servicioEditar['precio'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción Detallada (Texto Enriquecido)</label>
                            <textarea id="summernote" name="descripcion" required><?= $servicioEditar['descripcion'] ?? '' ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Imagen de Portada (JPG, PNG, WEBP)</label>
                            <input type="file" name="imagen" accept=".jpg,.jpeg,.png,.webp" class="form-control bg-black text-white border-secondary" <?= $servicioEditar ? '' : 'required' ?>>
                            <?php if (!empty($servicioEditar['ruta_imagen'])): ?>
                                <small class="text-info d-block mt-1">Actual: <?= basename($servicioEditar['ruta_imagen']) ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cotización / Brochure (PDF)</label>
                            <input type="file" name="pdf" accept=".pdf" class="form-control bg-black text-white border-secondary" <?= $servicioEditar ? '' : 'required' ?>>
                            <?php if (!empty($servicioEditar['ruta_pdf'])): ?>
                                <small class="text-info d-block mt-1">Actual: <?= basename($servicioEditar['ruta_pdf']) ?></small>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-rojo w-100">
                            <?= $servicioEditar ? 'Actualizar Servicio' : 'Guardar Servicio' ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card bg-dark border-secondary shadow mb-4">
                <div class="card-header border-secondary">
                    <h5 class="mb-0 fw-bold">🎬 Servicios Publicados (<?= count($servicios) ?>)</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-dark table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Portada</th>
                                <th>Servicio</th>
                                <th>Precio</th>
                                <th>PDF</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($servicios as $s): ?>
                            <tr id="fila-<?= $s['id'] ?>">
                                <td>
                                    <img src="../<?= htmlspecialchars($s['ruta_imagen']) ?>" alt="Portada" class="rounded" style="width: 65px; height: 45px; object-fit: cover;">
                                </td>
                                <td class="fw-bold"><?= htmlspecialchars($s['titulo']) ?></td>
                                <td class="text-success fw-bold">$<?= number_format($s['precio'], 2) ?></td>
                                <td>
                                    <a href="../<?= htmlspecialchars($s['ruta_pdf']) ?>" target="_blank" class="btn btn-sm btn-outline-info">📄 PDF</a>
                                </td>
                                <td>
                                    <a href="dashboard.php?editar=<?= $s['id'] ?>" class="btn btn-sm btn-warning">✏️</a>
                                    <button onclick="eliminarServicio(<?= $s['id'] ?>)" class="btn btn-sm btn-danger">🗑️</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($servicios)): ?>
                            <tr><td colspan="5" class="text-center text-secondary py-3">Aún no hay servicios registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card bg-dark border-secondary shadow">
                <div class="card-header border-secondary">
                    <h5 class="mb-0 fw-bold">📩 Solicitudes y Cotizaciones Recibidas (<?= count($mensajes) ?>)</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-dark table-sm align-middle">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Correo</th>
                                <th>Mensaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mensajes as $m): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($m['nombre']) ?></td>
                                <td><a href="mailto:<?= htmlspecialchars($m['correo']) ?>" class="text-danger"><?= htmlspecialchars($m['correo']) ?></a></td>
                                <td class="small text-secondary"><?= htmlspecialchars($m['mensaje']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($mensajes)): ?>
                            <tr><td colspan="3" class="text-center text-secondary py-2">Sin mensajes todavía.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function() {
    $('#summernote').summernote({
        placeholder: 'Escribe los detalles, equipo incluido, duración del video...',
        tabsize: 2,
        height: 150,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['color', ['color']]
        ]
    });
});

function eliminarServicio(id) {
    Swal.fire({
        title: '¿Eliminar servicio?',
        text: "Se borrarán también su imagen y PDF del servidor.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e50914',
        cancelButtonColor: '#555',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('eliminar_servicio.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('fila-' + id).remove();
                    Swal.fire('¡Eliminado!', 'El servicio fue borrado.', 'success');
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(() => Swal.fire('Error', 'Fallo de conexión AJAX.', 'error'));
        }
    });
}

const params = new URLSearchParams(window.location.search);
if (params.get('status') === 'created') {
    Swal.fire('¡Guardado!', 'Servicio publicado correctamente.', 'success');
} else if (params.get('status') === 'updated') {
    Swal.fire('¡Actualizado!', 'Los cambios se guardaron.', 'success');
} else if (params.get('status') === 'error') {
    Swal.fire('Atención', params.get('msg') || 'Ocurrió un error.', 'error');
}
</script>

</body>
</html>