<?php ob_start(); ?>

<main class="auth-page">
    <section class="auth-card">
        <p class="eyebrow">Bienvenido de vuelta</p>
        <h1>Iniciar sesión</h1>

        <?php if (isset($_GET['registrado'])): ?>
            <div class="alert success">Cuenta creada correctamente. Ahora inicia sesión.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <button class="btn full" type="submit">Entrar</button>
        </form>

        <p class="switch">¿No tienes cuenta? <a href="index.php?accion=registro">Regístrate</a></p>
    </section>
</main>

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>