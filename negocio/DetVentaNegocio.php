<?php

require_once __DIR__ . '/../datos/DetVentaDatos.php';

class DetVentaNegocio {

    private $detVentaDatos;

    public function __construct() {
        $this->detVentaDatos = new DetVentaDatos();
    }

    public function listarPorCabecera($idCabVenta) {
        return $this->detVentaDatos->listarPorCabecera($idCabVenta);
    }

    public function crearDetVenta($datos) {
        // validaciones simples
        $errores = [];
        if (empty($datos['IdCabVenta'])) $errores[] = 'IdCabVenta es obligatorio';
        if (empty($datos['IdProducto'])) $errores[] = 'Producto es obligatorio';
        if (empty($datos['Cantidad']) || $datos['Cantidad'] <= 0) $errores[] = 'Cantidad invalida';
        if (empty($datos['PrecioUnitario']) || $datos['PrecioUnitario'] <= 0) $errores[] = 'Precio invalido';

        if (!empty($errores)) return ['exito' => false, 'errores' => $errores];

        $det = [
            'IdCabVenta' => $datos['IdCabVenta'],
            'IdProducto' => $datos['IdProducto'],
            'Cantidad' => $datos['Cantidad'],
            'PrecioUnitario' => $datos['PrecioUnitario']
        ];

        $resultado = $this->detVentaDatos->insertarDetVenta($det);
        return ['exito' => $resultado, 'mensaje' => $resultado ? 'Detalle agregado' : 'No se pudo agregar detalle'];
    }

    public function eliminarDetVenta($idDetVenta) {
        if (!is_numeric($idDetVenta) || $idDetVenta <= 0) return ['exito' => false, 'mensaje' => 'Id invalido'];
        $resultado = $this->detVentaDatos->eliminarDetVenta($idDetVenta);
        return ['exito' => $resultado, 'mensaje' => $resultado ? 'Detalle eliminado' : 'No se pudo eliminar detalle'];
    }
}
