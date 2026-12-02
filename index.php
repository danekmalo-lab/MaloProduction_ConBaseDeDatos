<?php
session_start();
require_once 'config/conexion.php';

$serviciosDestacados = $pdo->query("SELECT * FROM servicios ORDER BY id DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaloProduction | Inicio</title>
    <link href="https://fonts.googleapis.com/css2?family=Monofett&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; font-family: 'Roboto', sans-serif; color: #fff; }
        .logo-font { font-family: 'Monofett', monospace; font-size: 2.3rem; }
        .btn-rojo { background-color: #e50914; color: #fff; font-weight: bold; }
        .btn-rojo:hover { background-color: #b80710; color: #fff; }
        .video-contorno-rojo {
            max-width: 850px;
            max-height: 480px;
            object-fit: cover;
            border: 3px solid #e50914;
            box-shadow: 0 0 25px rgba(229, 9, 20, 0.35);
        }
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
                <li class="nav-item"><a class="nav-link active fw-bold" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="servicios.php">Servicios</a></li>
                
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <?php if ($_SESSION['rol'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-warning fw-bold" href="admin/dashboard.php">⚙️ Panel Admin</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <span class="nav-link text-secondary small">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-danger" href="auth/logout.php">Salir</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light" href="auth/login.php">Iniciar Sesión</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-rojo" href="auth/registro.php">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5 flex-grow-1 text-center">
    <section class="mb-5">
        <h2 class="fw-bold display-6">Bienvenido a MaloProduction</h2>
        <p class="text-secondary lead">Especialistas en producción, grabación y edición de video profesional.</p>
        
        <div class="mt-4">
            <video autoplay muted loop playsinline class="w-100 rounded video-contorno-rojo">
                <source src="Videos/Dron.mp4" type="video/mp4">
                Tu navegador no soporta la reproducción de video.
            </video>
        </div>
    </section>

    <?php if (!empty($serviciosDestacados)): ?>
    <section class="mt-5 text-start">
        <h3 class="text-center fw-bold mb-4">Paquetes Destacados</h3>
        <div class="row g-4">
            <?php foreach ($serviciosDestacados as $s): ?>
            <div class="col-md-4">
                <div class="card bg-dark border-secondary h-100 shadow">
                    <img src="<?= htmlspecialchars($s['ruta_imagen']) ?>" class="card-img-top" alt="Portada" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-danger fw-bold"><?= htmlspecialchars($s['titulo']) ?></h5>
                        <p class="text-success fw-bold fs-5">$<?= number_format($s['precio'], 2) ?> MXN</p>
                        <div class="card-text text-secondary small flex-grow-1"><?= $s['descripcion'] ?></div>
                        <a href="servicios.php" class="btn btn-rojo btn-sm mt-3">Ver detalles y PDF</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<footer class="bg-black text-center text-secondary py-3 border-top border-secondary">
    <small>&copy; 2026 MaloProduction. Todos los derechos reservados.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>