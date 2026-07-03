<?php
require 'db.php';

$id = $_GET['id'] ?? null;

$stmt = getDB()->prepare('SELECT * FROM productos WHERE id = ?');
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    die('Producto no encontrado.');
}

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
        $errores[] = 'El precio debe ser mayor o igual a 0.';
    }

    if (!is_numeric($stock) || $stock < 0) {
        $errores[] = 'El stock debe ser mayor o igual a 0.';
    }

    if (empty($errores)) {
        $stmt = getDB()->prepare(
            'UPDATE productos
             SET nombre = ?, descripcion = ?, precio = ?, stock = ?
             WHERE id = ?'
        );

        $stmt->execute([$nombre, $descripcion, $precio, $stock, $id]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="contenedor formulario-page">
        <a class="volver" href="index.php">← Volver</a>
        <h1>Editar producto</h1>

        <?php if (!empty($errores)): ?>
            <div class="alerta">
                <?php foreach ($errores as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="formulario">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>

            <label>Descripción</label>
            <textarea name="descripcion"><?= htmlspecialchars($producto['descripcion']) ?></textarea>

            <label>Precio</label>
            <input type="number" name="precio" step="0.01" min="0" value="<?= $producto['precio'] ?>" required>

            <label>Stock</label>
            <input type="number" name="stock" min="0" value="<?= $producto['stock'] ?>" required>

            <button type="submit">Actualizar producto</button>
        </form>
    </main>
</body>
</html>