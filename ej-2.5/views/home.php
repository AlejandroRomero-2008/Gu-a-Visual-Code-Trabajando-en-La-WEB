<?php ob_start(); ?>

<main class="landing">
    <section class="hero">
        <p class="eyebrow">Sistema académico privado</p>
        <h1>Organiza tus apuntes de clase en un solo lugar.</h1>
        <p>
            Apuntes INDEL te permite guardar, buscar, editar y eliminar tus notas
            personales de forma segura. Cada usuario solo puede ver sus propios apuntes.
        </p>

        <div class="hero-actions">
            <a class="btn grande" href="index.php?accion=registro">Crear cuenta</a>
            <a class="btn ghost grande" href="index.php?accion=login">Iniciar sesión</a>
        </div>
    </section>

    <section class="features">
        <article>
            <span>01</span>
            <h3>Login seguro</h3>
            <p>Contraseñas protegidas con password_hash y sesiones privadas.</p>
        </article>

        <article>
            <span>02</span>
            <h3>CRUD personal</h3>
            <p>Cada consulta filtra por usuario para proteger tus apuntes.</p>
        </article>

        <article>
            <span>03</span>
            <h3>Búsqueda en vivo</h3>
            <p>Encuentra tus apuntes al instante con JavaScript.</p>
        </article>
    </section>
</main>

<?php
$contenido = ob_get_clean();
require 'views/layouts/base.php';
?>