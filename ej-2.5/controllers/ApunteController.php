<?php

class ApunteController
{
    private Apunte $apunte;

    public function __construct()
    {
        $this->apunte = new Apunte();
    }

    public function index(): void
    {
        requireLogin();

        $titulo = 'Mis apuntes';
        $user = currentUser();
        $apuntes = $this->apunte->todosPorUsuario((int) $user['id']);

        require 'views/apuntes/index.php';
    }

    public function crear(): void
    {
        requireLogin();

        $titulo = 'Nuevo apunte';
        $errores = [];
        $apunte = ['titulo' => '', 'materia' => '', 'contenido' => ''];
        $accionForm = 'guardar';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $user = currentUser();
                $this->apunte->crear((int) $user['id'], $datos);

                header('Location: index.php?accion=apuntes');
                exit;
            }

            $apunte = $datos;
        }

        require 'views/apuntes/form.php';
    }

    public function editar($id): void
    {
        requireLogin();

        $user = currentUser();
        $id = (int) $id;
        $apunte = $this->apunte->buscar($id, (int) $user['id']);

        if (!$apunte) {
            http_response_code(404);
            echo 'Apunte no encontrado.';
            return;
        }

        $titulo = 'Editar apunte';
        $errores = [];
        $accionForm = 'actualizar&id=' . $id;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $this->datosFormulario();
            $errores = $this->validar($datos);

            if (empty($errores)) {
                $this->apunte->actualizar($id, (int) $user['id'], $datos);

                header('Location: index.php?accion=apuntes');
                exit;
            }

            $apunte = array_merge($apunte, $datos);
        }

        require 'views/apuntes/form.php';
    }

    public function ver($id): void
    {
        requireLogin();

        $user = currentUser();
        $apunte = $this->apunte->buscar((int) $id, (int) $user['id']);

        if (!$apunte) {
            http_response_code(404);
            echo 'Apunte no encontrado.';
            return;
        }

        $titulo = $apunte['titulo'];
        require 'views/apuntes/ver.php';
    }

    public function eliminar($id): void
    {
        requireLogin();

        $user = currentUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->apunte->eliminar((int) $id, (int) $user['id']);
        }

        header('Location: index.php?accion=apuntes');
        exit;
    }

    private function datosFormulario(): array
    {
        return [
            'titulo' => trim($_POST['titulo'] ?? ''),
            'materia' => trim($_POST['materia'] ?? ''),
            'contenido' => trim($_POST['contenido'] ?? '')
        ];
    }

    private function validar(array $datos): array
    {
        $errores = [];

        if ($datos['titulo'] === '') {
            $errores[] = 'El título es obligatorio.';
        }

        if ($datos['contenido'] === '') {
            $errores[] = 'El contenido no puede estar vacío.';
        }

        return $errores;
    }
}