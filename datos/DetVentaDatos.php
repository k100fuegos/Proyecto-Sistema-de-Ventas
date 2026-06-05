<?php

require_once __DIR__ . '/Conexion.php';

class DetVentaDatos {

    public function listarPorCabecera($idCabVenta) {
        $conexion = new Conexion();
        $conexion->query = "SELECT d.IdDetVenta, d.IdCabVenta, d.IdProducto, p.NombreProducto, d.Cantidad, d.PrecioUnitario, d.Eliminado
                            FROM tbl_det_ventas d
                            INNER JOIN tbl_productos p ON d.IdProducto = p.IdProducto
                            WHERE d.IdCabVenta = :idCabVenta AND d.Eliminado = 'N'";

        return $conexion->get_records([':idCabVenta' => $idCabVenta]);
    }

    public function insertarDetVenta($det) {
        $conexion = new Conexion();
        $conexion->query = "INSERT INTO tbl_det_ventas (IdCabVenta, IdProducto, Cantidad, PrecioUnitario, Eliminado)
                            VALUES (:idCabVenta, :idProducto, :cantidad, :precioUnitario, 'N')";

        return $conexion->execute_query([
            ':idCabVenta' => $det['IdCabVenta'],
            ':idProducto' => $det['IdProducto'],
            ':cantidad' => $det['Cantidad'],
            ':precioUnitario' => $det['PrecioUnitario']
        ]);
    }

    public function eliminarDetVenta($idDetVenta) {
        $conexion = new Conexion();
        $conexion->query = "UPDATE tbl_det_ventas SET Eliminado = 'S' WHERE IdDetVenta = :idDetVenta";
        return $conexion->execute_query([':idDetVenta' => $idDetVenta]);
    }
}
