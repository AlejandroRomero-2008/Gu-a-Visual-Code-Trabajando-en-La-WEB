<?php
require_once 'config/database.php';
require_once 'models/Producto.php';
require_once 'controllers/ProductoController.php';

$accion = $_GET['accion'] ?? 'index';
$ctrl = new ProductoController();

match ($accion) {
    'index' => $ctrl->index(),
    'crear' => $ctrl->crear(),
    'editar' => $ctrl->editar($_GET['id'] ?? 0),
    'eliminar' => $ctrl->eliminar($_GET['id'] ?? 0),
    default => http_response_code(404),
};