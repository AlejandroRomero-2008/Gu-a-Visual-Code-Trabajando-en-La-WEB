<?php

class Producto
{
    public function todos(): array
    {
        return getDB()
            ->query('SELECT * FROM productos ORDER BY id DESC')
            ->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM productos WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public function crear(array $datos): int
    {
        $stmt = getDB()->prepare(
            'INSERT INTO productos (nombre, descripcion, precio, stock)
             VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['stock']
        ]);

        return (int) getDB()->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = getDB()->prepare(
            'UPDATE productos
             SET nombre = ?, descripcion = ?, precio = ?, stock = ?
             WHERE id = ?'
        );

        return $stmt->execute([
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['stock'],
            $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = getDB()->prepare('DELETE FROM productos WHERE id = ?');

        return $stmt->execute([$id]);
    }
}