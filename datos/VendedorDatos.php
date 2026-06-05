<?php

require_once __DIR__ . '/Conexion.php';

class VendedorDatos {

    public function listarVendedores() {
        $conexion = new Conexion();
        $conexion->query = "SELECT IdUsuario, NombreCompleto, Usuario, TipoCuenta
                            FROM tbl_usuarios
                            WHERE TipoCuenta = 'VENDEDOR'
                            ORDER BY IdUsuario DESC";

        return $conexion->get_records();
    }

    public function insertarVendedor($vendedor) {
        $conexion = new Conexion();
        $conexion->query = "INSERT INTO tbl_usuarios (NombreCompleto, Usuario, Password, TipoCuenta)
                            VALUES (:nombreCompleto, :usuario, :password, 'VENDEDOR')";

        return $conexion->execute_query([
            ':nombreCompleto' => $vendedor['NombreCompleto'],
            ':usuario'        => $vendedor['Usuario'],
            ':password'       => $vendedor['Password']
        ]);
    }

    public function actualizarVendedor($vendedor) {
        $conexion = new Conexion();

        if (!empty($vendedor['Password'])) {
            $conexion->query = "UPDATE tbl_usuarios
                                SET NombreCompleto = :nombreCompleto,
                                    Usuario = :usuario,
                                    Password = :password
                                WHERE IdUsuario = :idUsuario";

            return $conexion->execute_query([
                ':nombreCompleto' => $vendedor['NombreCompleto'],
                ':usuario'        => $vendedor['Usuario'],
                ':password'       => $vendedor['Password'],
                ':idUsuario'      => $vendedor['IdUsuario']
            ]);
        }

        $conexion->query = "UPDATE tbl_usuarios
                            SET NombreCompleto = :nombreCompleto,
                                Usuario = :usuario
                            WHERE IdUsuario = :idUsuario";

        return $conexion->execute_query([
            ':nombreCompleto' => $vendedor['NombreCompleto'],
            ':usuario'        => $vendedor['Usuario'],
            ':idUsuario'      => $vendedor['IdUsuario']
        ]);
    }

    public function obtenerVendedorPorId($idUsuario) {
        $conexion = new Conexion();
        $conexion->query = "SELECT IdUsuario, NombreCompleto, Usuario, TipoCuenta
                            FROM tbl_usuarios
                            WHERE IdUsuario = :idUsuario
                              AND TipoCuenta = 'VENDEDOR'";

        return $conexion->get_record([
            ':idUsuario' => $idUsuario
        ]);
    }

    public function eliminarVendedor($idUsuario) {
        $conexion = new Conexion();
        $conexion->query = "DELETE FROM tbl_usuarios
                            WHERE IdUsuario = :idUsuario";

        return $conexion->execute_query([
            ':idUsuario' => $idUsuario
        ]);
    }
}
