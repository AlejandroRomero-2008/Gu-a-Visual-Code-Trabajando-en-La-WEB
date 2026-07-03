<?php ob_start(); ?>

<main class="contenedor">
    <div class="encabezado">
        <div>
            <p class="etiqueta">CRUD ordenado con MVC</p>
            <h1>Inventario INDEL</h1>
        </div>

        <a class="btn" href="index.php?accion=crear">+ Nuevo producto</a>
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
                            <a href="index.php?accion=editar&id=<?= $p['id'] ?>">Editar</a>
                            <a class="borrar" href="index.php?accion=eliminar&id=<?= $p['id'] ?>">Eliminar</a>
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

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>