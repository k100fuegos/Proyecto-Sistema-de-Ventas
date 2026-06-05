<?php

require_once __DIR__ . '/Conexion.php';

class CabVentaDatos {

    public function listarCabVentas() {
        $conexion = new Conexion();
        $conexion->query = "SELECT c.IdCabVenta, c.Fecha, c.IdCliente, cl.NombreCliente, c.IdVendedor, u.NombreCompleto AS NombreVendedor, c.Estado, c.Eliminado
                            FROM tbl_cab_ventas c
                            INNER JOIN tbl_clientes cl ON c.IdCliente = cl.IdCliente
                            INNER JOIN tbl_usuarios u ON c.IdVendedor = u.IdUsuario
                            WHERE c.Eliminado = 'N'
                            ORDER BY c.IdCabVenta DESC";

        return $conexion->get_records();
    }

    public function insertarCabVenta($cab) {
        $conexion = new Conexion();
        $conexion->query = "INSERT INTO tbl_cab_ventas (Fecha, IdCliente, IdVendedor, Estado, Eliminado)
                            VALUES (:fecha, :idCliente, :idVendedor, :estado, 'N')";

        return $conexion->execute_query([
            ':fecha' => $cab['Fecha'],
            ':idCliente' => $cab['IdCliente'],
            ':idVendedor' => $cab['IdVendedor'],
            ':estado' => $cab['Estado']
        ]);
    }

    public function obtenerCabVentaPorId($idCabVenta) {
        $conexion = new Conexion();
        $conexion->query = "SELECT * FROM tbl_cab_ventas WHERE IdCabVenta = :idCabVenta AND Eliminado = 'N'";
        return $conexion->get_record([':idCabVenta' => $idCabVenta]);
    }

    public function actualizarCabVenta($cab) {
        $conexion = new Conexion();
        $conexion->query = "UPDATE tbl_cab_ventas SET Fecha = :fecha, IdCliente = :idCliente, IdVendedor = :idVendedor, Estado = :estado WHERE IdCabVenta = :idCabVenta";

        return $conexion->execute_query([
            ':fecha' => $cab['Fecha'],
            ':idCliente' => $cab['IdCliente'],
            ':idVendedor' => $cab['IdVendedor'],
            ':estado' => $cab['Estado'],
            ':idCabVenta' => $cab['IdCabVenta']
        ]);
    }

    public function eliminarCabVenta($idCabVenta) {
        $conexion = new Conexion();

        // Marcar detalles como eliminados
        $conexion->query = "UPDATE tbl_det_ventas SET Eliminado = 'S' WHERE IdCabVenta = :idCabVenta";
        $conexion->execute_query([':idCabVenta' => $idCabVenta]);

        // Marcar cabecera como eliminada (borrado lógico)
        $conexion->query = "UPDATE tbl_cab_ventas SET Eliminado = 'S' WHERE IdCabVenta = :idCabVenta";

        return $conexion->execute_query([':idCabVenta' => $idCabVenta]);
    }
}
