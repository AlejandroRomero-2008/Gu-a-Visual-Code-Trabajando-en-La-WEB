<?php

class Usuario
{
    public function crear(string $nombre, string $email, string $password): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = getDB()->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)'
        );

        return $stmt->execute([$nombre, $email, $hash]);
    }

    public function buscarPorEmail(string $email): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch() ?: null;
    }

    public function actualizarUltimoLogin(int $id): void
    {
        $stmt = getDB()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }
}