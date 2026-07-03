<?php
require 'db.php';

$id = $_GET['id'] ?? null;

$stmt = getDB()->prepare('SELECT * FROM productos WHERE id = ?');
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    die('Producto no encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = getDB()->prepare('DELETE FROM productos WHERE id = ?');
    $stmt->execute([$id]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar producto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="contenedor formulario-page">
        <a class="volver" href="index.php">← Volver</a>

        <section class="confirmar">
            <h1>Eliminar producto</h1>

            <p>
                ¿Seguro que quieres eliminar
                <strong><?= htmlspecialchars($producto['nombre']) ?></strong>?
            </p>

            <form method="POST">
                <button class="danger" type="submit">Sí, eliminar</button>
                <a class="btn secundario" href="index.php">Cancelar</a>
            </form>
        </section>
    </main>
</body>
</html>