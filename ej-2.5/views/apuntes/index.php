<?php
if (!isset($apuntes) || !is_array($apuntes)) {
    $apuntes = [];
}

ob_start();
?>

<main class="page">
    <section class="page-head">
        <div>
            <h1>Mis apuntes <span>· <?= count($apuntes ?? []) ?> entradas</span></h1>
        </div>

        <a class="btn" href="index.php?accion=crear_apunte">+ Nuevo apunte</a>
    </section>

    <input
        id="buscador"
        class="search"
        type="search"
        placeholder="🔎 Buscar en mis apuntes..."
    >

    <section class="notes-list">
        <?php foreach (($apuntes ?? []) as $apunte): ?>
            <article class="note-card" data-note>
                <a href="index.php?accion=ver_apunte&id=<?= htmlspecialchars($apunte['id']) ?>">
                    <h2><?= htmlspecialchars($apunte['titulo']) ?></h2>
                    <p>
                        <?= htmlspecialchars($apunte['materia'] ?: 'Sin materia') ?>
                        · actualizado <?= date('d/m/Y H:i', strtotime($apunte['actualizado'])) ?>
                    </p>
                </a>

                <div class="note-actions">
                    <a href="index.php?accion=editar_apunte&id=<?= htmlspecialchars($apunte['id']) ?>">
                        Editar
                    </a>

                    <form
                        method="POST"
                        action="index.php?accion=eliminar_apunte&id=<?= htmlspecialchars($apunte['id']) ?>"
                        data-delete-form
                    >
                        <button type="submit">Eliminar</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (empty($apuntes)): ?>
            <div class="empty">
                <h2>No tienes apuntes todavía</h2>
                <p>Crea tu primer apunte para empezar a organizar tus clases.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>