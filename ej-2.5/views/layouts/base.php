<?php
$titulo = $titulo ?? 'Apuntes INDEL';
$contenido = $contenido ?? '';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?> | INDEL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">Apuntes INDEL</a>

        <nav>
            <?php if ($user): ?>
                <span class="user">👤 <?= htmlspecialchars($user['nombre']) ?></span>
                <a class="btn danger" href="index.php?accion=logout">Cerrar sesión</a>
            <?php else: ?>
                <a href="index.php?accion=login">Login</a>
                <a class="btn" href="index.php?accion=registro">Registro</a>
            <?php endif; ?>
        </nav>
    </header>

    <?= $contenido ?>

    <script src="public/js/app.js"></script>
</body>
</html>