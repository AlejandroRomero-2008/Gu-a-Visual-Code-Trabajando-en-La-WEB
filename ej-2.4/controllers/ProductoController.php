<?php


class ProductoController
{
    private Producto $producto;

    public function __construct()
    {
        $this->producto = new Producto();
    }

    public function index(): void
    {
        $productos = $this->producto->todos();
        $titulo = 'Inventario INDEL';

        require 'views/productos/index.php';
    }

    public function crear(): void
    {
        $titulo = 'Nuevo producto';
        $accion = 'crear';
        $errores = [];
        $producto = [
            'nombre' => '',
            'descripcion' => '',
            'precio' => '',
            'stock' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->obtenerDatosFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $this->producto->crear($datos);
                header('Location: index.php');
                exit;
            }

            $producto = $datos;
        }

        require 'views/productos/form.php';
    }

    public function editar($id): void
    {
        $id = (int) $id;
        $producto = $this->producto->buscar($id);

        if (!$producto) {
            http_response_code(404);
            echo 'Producto no encontrado.';
            return;
        }

        $titulo = 'Editar producto';
        $accion = 'editar&id=' . $id;
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->obtenerDatosFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $this->producto->actualizar($id, $datos);
                header('Location: index.php');
                exit;
            }

            $producto = array_merge($producto, $datos);
        }

        require 'views/productos/form.php';
    }

    public function eliminar($id): void
    {
        $id = (int) $id;
        $producto = $this->producto->buscar($id);

        if (!$producto) {
            http_response_code(404);
            echo 'Producto no encontrado.';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->producto->eliminar($id);
            header('Location: index.php');
            exit;
        }

        $titulo = 'Eliminar producto';

        require 'views/productos/form.php';
    }

    private function obtenerDatosFormulario(): array
    {
        return [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => $_POST['precio'] ?? '',
            'stock' => $_POST['stock'] ?? ''
        ];
    }

    private function validar(array $datos): array
    {
        $errores = [];

        if ($datos['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }

        if (!is_numeric($datos['precio']) || $datos['precio'] < 0) {
            $errores[] = 'El precio debe ser mayor o igual a 0.';
        }

        if (!is_numeric($datos['stock']) || $datos['stock'] < 0) {
            $errores[] = 'El stock debe ser mayor o igual a 0.';
        }

        return $errores;
    }
}