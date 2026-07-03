<?php
require 'db.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $stock = $_POST['stock'] ?? '';

    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    if (!is_numeric($precio) || $precio < 0) {
        $errores[] = 'El precio debe ser un número mayor o igual a 0.';
    }

    if (!is_numeric($stock) || $stock < 0) {
        $errores[] = 'El stock debe ser un número mayor o igual a 0.';
    }

    if (empty($errores)) {
        $stmt = getDB()->prepare(
            'INSERT INTO productos (nombre, descripcion, precio, stock)
             VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([$nombre, $descripcion, $precio, $stock]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear producto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="contenedor formulario-page">
        <a class="volver" href="index.php">← Volver</a>
        <h1>Nuevo producto</h1>

        <?php if (!empty($errores)): ?>
            <div class="alerta">
                <?php foreach ($errores as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="formulario">
            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Descripción</label>
            <textarea name="descripcion"></textarea>

            <label>Precio</label>
            <input type="number" name="precio" step="0.01" min="0" required>

            <label>Stock</label>
            <input type="number" name="stock" min="0" required>

            <button type="submit">Guardar producto</button>
        </form>
    </main>
</body>
</html>