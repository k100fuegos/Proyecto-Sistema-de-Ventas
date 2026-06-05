<?php

require_once __DIR__ . '/../datos/CabVentaDatos.php';

class CabVentaNegocio {

    private $cabVentaDatos;

    public function __construct() {
        $this->cabVentaDatos = new CabVentaDatos();
    }

    public function listarCabVentas() {
        return $this->cabVentaDatos->listarCabVentas();
    }

    private function limpiarDatos($datos) {
        return [
            'Fecha' => $datos['Fecha'] ?? date('Y-m-d'),
            'IdCliente' => $datos['IdCliente'] ?? null,
            'IdVendedor' => $datos['IdVendedor'] ?? null,
            'Estado' => $datos['Estado'] ?? 'Pendiente'
        ];
    }

    private function validarCabVenta($datos) {
        $errores = [];

        if (empty($datos['IdCliente'])) $errores[] = 'Cliente es obligatorio';
        if (empty($datos['IdVendedor'])) $errores[] = 'Vendedor es obligatorio';

        return $errores;
    }

    public function crearCabVenta($datos) {
        $errores = $this->validarCabVenta($datos);
        if (!empty($errores)) return ['exito' => false, 'errores' => $errores];

        $cab = $this->limpiarDatos($datos);
        $resultado = $this->cabVentaDatos->insertarCabVenta($cab);

        return ['exito' => $resultado, 'mensaje' => $resultado ? 'Venta registrada' : 'No se pudo registrar la venta'];
    }

    public function obtenerCabVentaPorId($idCabVenta) {
        if (!is_numeric($idCabVenta) || $idCabVenta <= 0) return null;
        return $this->cabVentaDatos->obtenerCabVentaPorId($idCabVenta);
    }

    public function actualizarCabVenta($datos) {
        $errores = $this->validarCabVenta($datos);
        if (!isset($datos['IdCabVenta']) || empty($datos['IdCabVenta'])) $errores[] = 'IdCabVenta es obligatorio';
        if (!empty($errores)) return ['exito' => false, 'errores' => $errores];

        $cab = $this->limpiarDatos($datos);
        $cab['IdCabVenta'] = (int) $datos['IdCabVenta'];

        $resultado = $this->cabVentaDatos->actualizarCabVenta($cab);
        return ['exito' => $resultado, 'mensaje' => $resultado ? 'Venta actualizada' : 'No se pudo actualizar la venta'];
    }

    public function eliminarCabVenta($idCabVenta) {
        if (!is_numeric($idCabVenta) || $idCabVenta <= 0) return ['exito' => false, 'mensaje' => 'Id no valido'];
        $resultado = $this->cabVentaDatos->eliminarCabVenta($idCabVenta);
        return ['exito' => $resultado, 'mensaje' => $resultado ? 'Venta eliminada' : 'No se pudo eliminar la venta'];
    }
}
