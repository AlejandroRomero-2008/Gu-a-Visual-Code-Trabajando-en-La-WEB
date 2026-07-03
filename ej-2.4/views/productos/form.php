<?php
$titulo = $titulo ?? 'Producto';
$accion = $accion ?? 'crear';
$errores = $errores ?? [];

$producto = $producto ?? [
    'id' => '',
    'nombre' => '',
    'descripcion' => '',
    'precio' => '',
    'stock' => ''
];

$esEliminar = ($_GET['accion'] ?? '') === 'eliminar';

ob_start();
?>

<main class="contenedor formulario-page">
    <a class="volver" href="index.php">← Volver</a>

    <h1><?= htmlspecialchars($titulo) ?></h1>

    <?php if (!empty($errores)): ?>
        <div class="alerta">
            <?php foreach ($errores as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($esEliminar): ?>
        <section class="confirmar">
            <p>
                ¿Seguro que quieres eliminar
                <strong><?= htmlspecialchars($producto['nombre']) ?></strong>?
            </p>

            <form method="POST" action="index.php?accion=eliminar&id=<?= htmlspecialchars($producto['id']) ?>">
                <button class="danger" type="submit">Sí, eliminar</button>
                <a class="btn secundario" href="index.php">Cancelar</a>
            </form>
        </section>
    <?php else: ?>
        <form
            method="POST"
            class="formulario"
            action="index.php?accion=<?= htmlspecialchars($accion) ?>"
        >
            <label>Nombre</label>
            <input
                type="text"
                name="nombre"
                value="<?= htmlspecialchars($producto['nombre']) ?>"
                required
            >

            <label>Descripción</label>
            <textarea name="descripcion"><?= htmlspecialchars($producto['descripcion']) ?></textarea>

            <label>Precio</label>
            <input
                type="number"
                name="precio"
                step="0.01"
                min="0"
                value="<?= htmlspecialchars($producto['precio']) ?>"
                required
            >

            <label>Stock</label>
            <input
                type="number"
                name="stock"
                min="0"
                value="<?= htmlspecialchars($producto['stock']) ?>"
                required
            >

            <button type="submit">Guardar producto</button>
        </form>
    <?php endif; ?>
</main>

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>