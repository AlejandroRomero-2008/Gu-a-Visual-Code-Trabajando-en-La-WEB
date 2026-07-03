<?php
session_start();

require 'db.php';

$error = null;
$registrado = isset($_GET['registrado']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';

    $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pwd, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['ultimo_login'] = $user['ultimo_login'];

        getDB()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
            ->execute([$user['id']]);

        header('Location: panel.php');
        exit;
    } else {
        $error = 'Email o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="auth-card">
        <p class="etiqueta">Bienvenido</p>
        <h1>Iniciar sesión</h1>

        <?php if ($registrado): ?>
            <div class="alerta exito">Registro completado. Ahora puedes iniciar sesión.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alerta error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <button type="submit">Entrar</button>
        </form>

        <p class="texto-link">
            ¿No tienes cuenta?
            <a href="registro.php">Regístrate</a>
        </p>
    </main>
</body>
</html>