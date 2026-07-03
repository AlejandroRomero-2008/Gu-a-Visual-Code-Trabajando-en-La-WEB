<?php
$titulo = $titulo ?? 'Inventario INDEL';
$contenido = $contenido ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <link rel="stylesheet" href="public/styles.css">
</head>
<body>
    <?= $contenido ?>
</body>
</html>