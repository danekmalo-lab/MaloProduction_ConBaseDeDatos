<?php
session_start();
require_once 'config/conexion.php';

$servicios = $pdo->query("SELECT * FROM servicios ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaloProduction | Servicios</title>
    <link href="https://fonts.googleapis.com/css2?family=Monofett&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #111; font-family: 'Roboto', sans-serif; color: #fff; }
        .logo-font { font-family: 'Monofett', monospace; font-size: 2.3rem; }
        .btn-rojo { background-color: #e50914; color: #fff; font-weight: bold; }
        .btn-rojo:hover { background-color: #b80710; color: #fff; }
        .promo-card { background-color: #1e1e1e; border: none; border-radius: 8px; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary px-3">
    <div class="container">
        <a class="navbar-brand logo-font" href="index.php">
            MALO <span style="color: #e50914;">PRODUCTION</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item"><a class="nav-link fw-bold" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="servicios.php">Servicios</a></li>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <?php if ($_SESSION['rol'] === 'admin'): ?>
                        <li class="nav-item"><a class="btn btn-sm btn-warning fw-bold" href="admin/dashboard.php">⚙️ Panel Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><span class="nav-link text-secondary small">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-danger" href="auth/logout.php">Salir</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light" href="auth/login.php">Iniciar Sesión</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-rojo" href="auth/registro.php">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container-fluid px-4 my-4 flex-grow-1">
    <div class="row g-4">
        
        <div class="col-lg-3">
            <div class="promo-card p-4 text-center shadow">
                <h5 class="text-danger fw-bold">🔥 PROMO 20%</h5>
                <p class="small text-secondary mb-0">Descuento especial en la grabación de tu primer video musical.</p>
            </div>
        </div>

        <div class="col-lg-6">
            <h2 class="text-center fw-bold mb-4">Nuestros Servicios y Paquetes</h2>
            
            <div class="row g-4 mb-5">
                <?php foreach ($servicios as $s): ?>
                <div class="col-md-6">
                    <div class="card bg-dark border-secondary h-100 shadow">
                        <img src="<?= htmlspecialchars($s['ruta_imagen']) ?>" class="card-img-top" alt="Servicio" style="height: 190px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-danger fw-bold"><?= htmlspecialchars($s['titulo']) ?></h5>
                            <span class="badge bg-success fs-6 mb-2 align-self-start">$<?= number_format($s['precio'], 2) ?> MXN</span>
                            <div class="card-text text-light small flex-grow-1 mb-3"><?= $s['descripcion'] ?></div>
                            <a href="<?= htmlspecialchars($s['ruta_pdf']) ?>" target="_blank" class="btn btn-outline-info btn-sm w-100">
                                📄 Descargar Cotización PDF
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if (empty($servicios)): ?>
                <div class="col-12 text-center text-secondary py-4">
                    <p>No hay servicios publicados aún. Inicia sesión como administrador para agregar paquetes.</p>
                </div>
                <?php endif; ?>
            </div>

            <div class="card bg-dark border-secondary p-4 shadow">
                <h4 class="text-center fw-bold mb-3">Puedes contactarnos por...</h4>
                <form id="formContacto">
                    <div class="mb-3">
                        <input type="text" id="nombre" class="form-control bg-black text-white border-secondary" placeholder="Tu Nombre" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" id="correo" class="form-control bg-black text-white border-secondary" placeholder="Tu Correo" required>
                    </div>
                    <div class="mb-3">
                        <textarea id="mensaje" rows="3" class="form-control bg-black text-white border-secondary" placeholder="Cuéntanos sobre tu proyecto o evento..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-rojo w-100">Enviar Solicitud</button>
                </form>
            </div>
        </div>

       
        <div class="col-lg-3">
            <div class="promo-card p-4 text-center shadow">
                <h5 class="text-danger fw-bold">🎬 PACK EXPRESS</h5>
                <p class="small text-secondary mb-0">Edición y renderizado en alta definición en menos de 48 horas.</p>
            </div>
        </div>

    </div>
</main>

<footer class="bg-black text-center text-secondary py-3 border-top border-secondary mt-4">
    <small>&copy; 2026 MaloProduction</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('formContacto').addEventListener('submit', function(e) {
    e.preventDefault();
    const payload = {
        nombre: document.getElementById('nombre').value,
        correo: document.getElementById('correo').value,
        mensaje: document.getElementById('mensaje').value
    };

    fetch('guardar_mensaje.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire('¡Mensaje enviado!', 'Nos pondremos en contacto contigo pronto.', 'success');
            document.getElementById('formContacto').reset();
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(() => Swal.fire('Error', 'No se pudo enviar el mensaje.', 'error'));
});
</script>
</body>
</html>