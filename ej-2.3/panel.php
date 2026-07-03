<?php
require 'auth.php';
require 'db.php';

requireLogin();

$user = currentUser();

$stmt = getDB()->prepare('SELECT nombre, email, ultimo_login, creado_en FROM usuarios WHERE id = ?');
$stmt->execute([$user['id']]);
$usuario = $stmt->fetch();

$ultimoLogin = $usuario['ultimo_login']
    ? date('d/m/Y H:i', strtotime($usuario['ultimo_login']))
    : 'Este es tu primer inicio de sesión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel privado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="panel">
        <section class="panel-card">
            <p class="etiqueta">Zona privada</p>

            <h1>Hola, <?= htmlspecialchars($usuario['nombre']) ?></h1>

            <p class="descripcion">
                Has iniciado sesión correctamente. Esta página está protegida
                y solo se puede ver si existe una sesión activa.
            </p>

            <div class="datos">
                <div>
                    <span>Email</span>
                    <strong><?= htmlspecialchars($usuario['email']) ?></strong>
                </div>

                <div>
                    <span>Último login</span>
                    <strong><?= htmlspecialchars($ultimoLogin) ?></strong>
                </div>

                <div>
                    <span>Cuenta creada</span>
                    <strong><?= date('d/m/Y H:i', strtotime($usuario['creado_en'])) ?></strong>
                </div>
            </div>

            <a class="logout" href="logout.php">Cerrar sesión</a>
        </section>
    </main>
</body>
</html>