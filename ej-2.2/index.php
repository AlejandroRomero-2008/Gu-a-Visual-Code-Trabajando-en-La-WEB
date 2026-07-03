<?php
require 'db.php';

$productos = getDB()
    ->query('SELECT * FROM productos ORDER BY id DESC')
    ->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario INDEL</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="contenedor">
        <div class="encabezado">
            <div>
                <p class="etiqueta">CRUD con PHP + MySQL</p>
                <h1>Inventario INDEL</h1>
            </div>

            <a class="btn" href="crear.php">+ Nuevo producto</a>
        </div>

        <section class="tabla-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['descripcion']) ?></td>
                            <td>$<?= number_format($p['precio'], 2) ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td class="acciones">
                                <a href="editar.php?id=<?= $p['id'] ?>">Editar</a>
                                <a class="borrar" href="eliminar.php?id=<?= $p['id'] ?>">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($productos)): ?>
                        <tr>
                            <td colspan="6">No hay productos registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>