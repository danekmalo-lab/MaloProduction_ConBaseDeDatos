<?php
session_start();
require_once '../config/conexion.php';

if (isset($_SESSION['usuario_id'])) {
    header("Location: " . ($_SESSION['rol'] === 'admin' ? '../admin/dashboard.php' : '../index.php'));
    exit;
}

$alerta = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST['correo']);
    $pass   = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($pass, $usuario['password'])) {
            // Guardar variables de sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre']     = $usuario['nombre'];
            $_SESSION['rol']        = $usuario['rol'];

            $destino = ($usuario['rol'] === 'admin') ? '../admin/dashboard.php' : '../index.php';
            header("Location: $destino");
            exit;
        } else {
            $alerta = "Swal.fire('Acceso denegado', 'Correo o contraseña incorrectos.', 'error');";
        }
    } catch (PDOException $e) {
        $alerta = "Swal.fire('Error', 'Ocurrió un problema al iniciar sesión.', 'error');";
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaloProduction | Iniciar Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Monofett&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #111; font-family: 'Roboto', sans-serif; }
        .logo-font { font-family: 'Monofett', monospace; font-size: 2.5rem; }
        .btn-rojo { background-color: #e50914; color: #fff; font-weight: bold; }
        .btn-rojo:hover { background-color: #b80710; color: #fff; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-3">
                <a href="../index.php" class="text-decoration-none text-white logo-font">
                    MALO <span style="color: #e50914;">PRODUCTION</span>
                </a>
            </div>
            <div class="card bg-dark border-secondary shadow p-4">
                <h4 class="text-center mb-3">Iniciar Sesión</h4>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control bg-black text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control bg-black text-white border-secondary" required>
                    </div>
                    <button type="submit" class="btn btn-rojo w-100">Entrar</button>
                </form>
                <div class="text-center mt-3">
                    <small class="text-secondary">¿No tienes cuenta? <a href="registro.php" class="text-danger text-decoration-none">Regístrate aquí</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($alerta)): ?>
<script><?= $alerta ?></script>
<?php endif; ?>

</body>
</html>