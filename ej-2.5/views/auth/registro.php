<?php ob_start(); ?>

<main class="auth-page">
    <section class="auth-card">
        <p class="eyebrow">Nuevo usuario</p>
        <h1>Crear cuenta</h1>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" minlength="8" required>

            <button class="btn full" type="submit">Registrarme</button>
        </form>

        <p class="switch">¿Ya tienes cuenta? <a href="index.php?accion=login">Inicia sesión</a></p>
    </section>
</main>

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>