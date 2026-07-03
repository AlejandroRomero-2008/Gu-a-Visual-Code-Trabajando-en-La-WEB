<?php
$titulo = $titulo ?? 'Apunte';
$accionForm = $accionForm ?? 'guardar';
$errores = $errores ?? [];

$apunte = $apunte ?? [
    'id' => '',
    'titulo' => '',
    'materia' => '',
    'contenido' => ''
];

ob_start();
?>

<main class="form-page">
    <a class="back" href="index.php?accion=apuntes">← Volver</a>
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <?php if (!empty($errores)): ?>
        <div class="alert error">
            <?php foreach ($errores as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?accion=<?= htmlspecialchars($accionForm) ?>" class="note-form">
        <label>Título</label>
        <input type="text" name="titulo" value="<?= htmlspecialchars($apunte['titulo']) ?>" required>

        <label>Materia</label>
        <input type="text" name="materia" value="<?= htmlspecialchars($apunte['materia']) ?>">

        <label>Contenido</label>
        <textarea id="contenido" name="contenido" maxlength="2000" required><?= htmlspecialchars($apunte['contenido']) ?></textarea>

        <p class="counter"><span id="contador">0</span>/2000 caracteres</p>

        <button class="btn full" type="submit">Guardar apunte</button>
    </form>
</main>

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>