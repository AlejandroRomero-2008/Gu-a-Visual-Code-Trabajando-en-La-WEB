<?php

class AuthController
{
    private Usuario $usuario;

    public function __construct()
    {
        $this->usuario = new Usuario();
    }

    public function login(): void
    {
        $titulo = 'Iniciar sesión';
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->usuario->buscarPorEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nombre'] = $user['nombre'];
                $_SESSION['email'] = $user['email'];

                $this->usuario->actualizarUltimoLogin((int) $user['id']);

                header('Location: index.php?accion=apuntes');
                exit;
            }

            $error = 'Email o contraseña incorrectos.';
        }

        require 'views/auth/login.php';
    }

    public function registro(): void
    {
        $titulo = 'Crear cuenta';
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($nombre === '') {
                $error = 'El nombre es obligatorio.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'El email no tiene un formato válido.';
            } elseif (strlen($password) < 8) {
                $error = 'La contraseña debe tener al menos 8 caracteres.';
            } else {
                try {
                    $this->usuario->crear($nombre, $email, $password);
                    header('Location: index.php?accion=login&registrado=1');
                    exit;
                } catch (PDOException $e) {
                    $error = 'Ese email ya está registrado.';
                }
            }
        }

        require 'views/auth/registro.php';
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?accion=login');
        exit;
    }
}