<?php
$errores = [];
$enviado = false;

$valores = [
    'nombre' => '',
    'email' => '',
    'asunto' => '',
    'mensaje' => ''
];

$conexion = new mysqli('localhost', 'root', '123456789A', 'indel_web');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores['nombre'] = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $valores['email'] = htmlspecialchars(trim($_POST['email'] ?? ''));
    $valores['asunto'] = htmlspecialchars(trim($_POST['asunto'] ?? ''));
    $valores['mensaje'] = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

    if (strlen($valores['nombre']) < 2) {
        $errores[] = 'El nombre debe tener al menos 2 caracteres.';
    }

    if (!filter_var($valores['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato válido.';
    }

    if (empty($valores['asunto'])) {
        $errores[] = 'Debes seleccionar un asunto.';
    }

    if (empty($valores['mensaje'])) {
        $errores[] = 'El mensaje no puede estar vacío.';
    }

    if (empty($errores)) {
        $stmt = $conexion->prepare(
            'INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje) VALUES (?, ?, ?, ?)'
        );

        $stmt->bind_param(
            'ssss',
            $valores['nombre'],
            $valores['email'],
            $valores['asunto'],
            $valores['mensaje']
        );

        if ($stmt->execute()) {
            $enviado = true;

            $linea = date('Y-m-d H:i:s') . ' | ' . $valores['nombre']
                . ' <' . $valores['email'] . '> | '
                . $valores['asunto'] . ' | ' . $valores['mensaje'] . PHP_EOL;

            file_put_contents('mensajes.txt', $linea, FILE_APPEND);

            $valores = [
                'nombre' => '',
                'email' => '',
                'asunto' => '',
                'mensaje' => ''
            ];
        } else {
            $errores[] = 'No se pudo guardar el mensaje. Intenta nuevamente.';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contáctanos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:wght@800&display=swap');

        :root {
            --fondo: #f8f8f6;
            --texto: #1c1c1c;
            --azul: #10192f;
            --gris: #475569;
            --borde: #cbd5e1;
            --rojo: #ef4444;
            --rojo-suave: #fff1f2;
            --verde: #22c55e;
            --verde-suave: #ecfdf5;
            --blanco: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--fondo);
            color: var(--texto);
            font-family: 'Inter', sans-serif;
            border: 3px solid #111;
        }

        .contenedor {
            width: min(600px, calc(100% - 32px));
            margin: 0 auto;
            padding: 70px 0 40px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 6vw, 46px);
            margin-bottom: 24px;
        }

        .alerta {
            padding: 20px 24px;
            margin-bottom: 34px;
            border-left: 5px solid;
        }

        .alerta-error {
            color: #991b1b;
            background: var(--rojo-suave);
            border-color: var(--rojo);
        }

        .alerta-exito {
            color: #166534;
            background: var(--verde-suave);
            border-color: var(--verde);
        }

        .alerta strong {
            display: block;
            margin-bottom: 10px;
        }

        .alerta ul {
            padding-left: 22px;
        }

        .alerta li {
            margin: 10px 0;
            font-size: 18px;
        }

        .campo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--gris);
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid var(--borde);
            background: var(--blanco);
            padding: 13px 14px;
            font: inherit;
            outline: none;
        }

        input,
        select {
            height: 43px;
        }

        textarea {
            min-height: 92px;
            resize: vertical;
        }

        input.error,
        select.error,
        textarea.error {
            border-color: var(--rojo);
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--azul);
            box-shadow: 0 0 0 3px rgba(16, 25, 47, 0.12);
        }

        button {
            border: none;
            background: var(--azul);
            color: white;
            padding: 14px 25px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            transition: 0.25s ease;
        }

        button:hover {
            transform: translateY(-2px);
            background: #1c2744;
        }

        @media (max-width: 640px) {
            body {
                border-width: 2px;
            }

            .contenedor {
                padding-top: 42px;
            }
        }
    </style>
</head>
<body>
    <main class="contenedor">
        <h1>Contáctanos</h1>

        <?php if (!empty($errores)): ?>
            <div class="alerta alerta-error">
                <strong>Errores en el formulario:</strong>

                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($enviado): ?>
            <div class="alerta alerta-exito">
                <strong>Mensaje recibido</strong>
                Tu mensaje fue guardado correctamente en la base de datos.
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="<?php echo $valores['nombre']; ?>"
                    class="<?php echo strlen($valores['nombre']) > 0 && strlen($valores['nombre']) < 2 ? 'error' : ''; ?>"
                >
            </div>

            <div class="campo">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo $valores['email']; ?>"
                    class="<?php echo !empty($valores['email']) && !filter_var($valores['email'], FILTER_VALIDATE_EMAIL) ? 'error' : ''; ?>"
                >
            </div>

            <div class="campo">
                <label for="asunto">Asunto</label>
                <select
                    id="asunto"
                    name="asunto"
                    class="<?php echo $_SERVER['REQUEST_METHOD'] === 'POST' && empty($valores['asunto']) ? 'error' : ''; ?>"
                >
                    <option value="">Selecciona un asunto</option>
                    <option value="Consulta" <?php echo $valores['asunto'] === 'Consulta' ? 'selected' : ''; ?>>Consulta</option>
                    <option value="Soporte" <?php echo $valores['asunto'] === 'Soporte' ? 'selected' : ''; ?>>Soporte</option>
                    <option value="Proyecto" <?php echo $valores['asunto'] === 'Proyecto' ? 'selected' : ''; ?>>Proyecto</option>
                    <option value="Otro" <?php echo $valores['asunto'] === 'Otro' ? 'selected' : ''; ?>>Otro</option>
                </select>
            </div>

            <div class="campo">
                <label for="mensaje">Mensaje</label>
                <textarea
                    id="mensaje"
                    name="mensaje"
                    class="<?php echo $_SERVER['REQUEST_METHOD'] === 'POST' && empty($valores['mensaje']) ? 'error' : ''; ?>"
                ><?php echo $valores['mensaje']; ?></textarea>
            </div>

            <button type="submit">Enviar</button>
        </form>
    </main>
</body>
</html>