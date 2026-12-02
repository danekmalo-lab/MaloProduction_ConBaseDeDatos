<?php
session_start();
require_once '../config/conexion.php';

$alerta = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $pass   = $_POST['password'];

    if (!empty($nombre) && !empty($correo) && !empty($pass)) {
        try {
            // Verificar si el correo ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = :correo");
            $stmt->execute([':correo' => $correo]);

            if ($stmt->rowCount() > 0) {
                $alerta = "Swal.fire('Correo en uso', 'Ese correo ya está registrado.', 'warning');";
            } else {
                // Encriptar contraseña de forma segura
                $passHash = password_hash($pass, PASSWORD_DEFAULT);
                
                $insert = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password, rol) VALUES (:nombre, :correo, :password, 'cliente')");
                $insert->execute([
                    ':nombre'   => $nombre,
                    ':correo'   => $correo,
                    ':password' => $passHash
                ]);

                $alerta = "Swal.fire({
                    title: '¡Cuenta creada!',
                    text: 'Ahora puedes iniciar sesión.',
                    icon: 'success'
                }).then(() => { window.location = 'login.php'; });";
            }
        } catch (PDOException $e) {
            $alerta = "Swal.fire('Error', 'No se pudo completar el registro.', 'error');";
        }
    } else {
        $alerta = "Swal.fire('Campos vacíos', 'Por favor llena todos los datos.', 'warning');";
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaloProduction | Registro</title>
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
                <h4 class="text-center mb-3">Crear Cuenta</h4>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control bg-black text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control bg-black text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control bg-black text-white border-secondary" required minlength="6">
                    </div>
                    <button type="submit" class="btn btn-rojo w-100">Registrarme</button>
                </form>
                <div class="text-center mt-3">
                    <small class="text-secondary">¿Ya tienes cuenta? <a href="login.php" class="text-danger text-decoration-none">Inicia sesión</a></small>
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