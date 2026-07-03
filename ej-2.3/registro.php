<?php
require 'db.php';

$error = null;
$nombre = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';

    if ($nombre === '') {
        $error = 'El nombre es obligatorio.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El email no tiene un formato válido.';
    } elseif (strlen($pwd) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres.';
    } else {
        try {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);

            getDB()->prepare(
                'INSERT INTO usuarios (email, password_hash, nombre)
                 VALUES (?, ?, ?)'
            )->execute([$email, $hash, $nombre]);

            header('Location: login.php?registrado=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Ese email ya está registrado.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="auth-card">
        <p class="etiqueta">Sistema privado</p>
        <h1>Crear cuenta</h1>

        <?php if ($error): ?>
            <div class="alerta error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <label>Contraseña</label>
            <input type="password" name="password" minlength="8" required>

            <button type="submit">Registrarme</button>
        </form>

        <p class="texto-link">
            ¿Ya tienes cuenta?
            <a href="login.php">Inicia sesión</a>
        </p>
    </main>
</body>
</html>