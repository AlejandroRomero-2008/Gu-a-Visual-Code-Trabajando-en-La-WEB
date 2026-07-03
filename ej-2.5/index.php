<?php
require_once 'config/database.php';
require_once 'helpers/auth.php';

require_once 'models/Usuario.php';
require_once 'models/Apunte.php';

require_once 'controllers/AuthController.php';
require_once 'controllers/ApunteController.php';

$accion = $_GET['accion'] ?? 'home';

$auth = new AuthController();
$apuntes = new ApunteController();

match ($accion) {
    'home' => require 'views/home.php',

    'login' => $auth->login(),
    'registro' => $auth->registro(),
    'logout' => $auth->logout(),

    'apuntes' => $apuntes->index(),
    'crear_apunte' => $apuntes->crear(),
    'guardar' => $apuntes->crear(),
    'editar_apunte' => $apuntes->editar($_GET['id'] ?? 0),
    'actualizar' => $apuntes->editar($_GET['id'] ?? 0),
    'ver_apunte' => $apuntes->ver($_GET['id'] ?? 0),
    'eliminar_apunte' => $apuntes->eliminar($_GET['id'] ?? 0),

    default => http_response_code(404),
};