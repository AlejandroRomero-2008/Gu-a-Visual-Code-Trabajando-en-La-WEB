<?php
$apunte = $apunte ?? [
    'id' => '',
    'titulo' => 'Apunte',
    'materia' => '',
    'contenido' => '',
    'actualizado' => date('Y-m-d H:i:s')
];

ob_start();
?>

<main class="form-page">
    <a class="back" href="index.php?accion=apuntes">← Volver</a>

    <article class="detail-card">
        <p class="eyebrow"><?= htmlspecialchars($apunte['materia'] ?: 'Sin materia') ?></p>
        <h1><?= htmlspecialchars($apunte['titulo']) ?></h1>

        <p class="date">
            Actualizado: <?= date('d/m/Y H:i', strtotime($apunte['actualizado'])) ?>
        </p>

        <div class="content">
            <?= nl2br(htmlspecialchars($apunte['contenido'])) ?>
        </div>

        <div class="hero-actions">
            <a class="btn" href="index.php?accion=editar_apunte&id=<?= $apunte['id'] ?>">Editar</a>
            <a class="btn ghost" href="index.php?accion=apuntes">Volver</a>
        </div>
    </article>
</main>

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>