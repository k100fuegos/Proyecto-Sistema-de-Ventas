<?php

require_once __DIR__ . '/../datos/VendedorDatos.php';

class VendedorNegocio {

    private $vendedorDatos;

    public function __construct() {
        $this->vendedorDatos = new VendedorDatos();
    }

    private function limpiarDatos($datos) {
        return [
            'NombreCompleto' => isset($datos['NombreCompleto']) ? trim($datos['NombreCompleto']) : '',
            'Usuario'        => isset($datos['Usuario']) ? trim($datos['Usuario']) : '',
            'Password'       => isset($datos['Password']) ? trim($datos['Password']) : ''
        ];
    }

    private function validarVendedor($datos, $esActualizacion = false) {
        $errores = [];

        if (!isset($datos['NombreCompleto']) || empty(trim($datos['NombreCompleto']))) {
            $errores[] = "El nombre completo del vendedor es obligatorio";
        }

        if (isset($datos['NombreCompleto']) && strlen(trim($datos['NombreCompleto'])) > 100) {
            $errores[] = "El nombre completo no debe superar los 100 caracteres";
        }

        if (!isset($datos['Usuario']) || empty(trim($datos['Usuario']))) {
            $errores[] = "El usuario es obligatorio";
        }

        if (isset($datos['Usuario']) && strlen(trim($datos['Usuario'])) > 50) {
            $errores[] = "El usuario no debe superar los 50 caracteres";
        }

        if (!$esActualizacion && empty(trim($datos['Password']))) {
            $errores[] = "La contraseña es obligatoria";
        }

        if (!empty(trim($datos['Password'])) && strlen(trim($datos['Password'])) < 6) {
            $errores[] = "La contraseña debe tener al menos 6 caracteres";
        }

        return $errores;
    }

    public function listarVendedores() {
        return $this->vendedorDatos->listarVendedores();
    }

    public function crearVendedor($datos) {
        $errores = $this->validarVendedor($datos);

        if (!empty($errores)) {
            return [
                'exito' => false,
                'errores' => $errores
            ];
        }

        $vendedor = $this->limpiarDatos($datos);
        $vendedor['Password'] = password_hash($vendedor['Password'], PASSWORD_DEFAULT);

        $resultado = $this->vendedorDatos->insertarVendedor($vendedor);

        return [
            'exito' => $resultado,
            'mensaje' => $resultado ? 'Vendedor registrado correctamente' : 'No se pudo registrar el vendedor'
        ];
    }

    public function obtenerVendedorPorId($idUsuario) {
        if (!is_numeric($idUsuario) || $idUsuario <= 0) {
            return null;
        }

        return $this->vendedorDatos->obtenerVendedorPorId($idUsuario);
    }

    public function actualizarVendedor($datos) {
        $errores = $this->validarVendedor($datos, true);

        if (!isset($datos['IdUsuario']) || empty($datos['IdUsuario'])) {
            $errores[] = "El identificador del vendedor es obligatorio";
        }

        if (!empty($errores)) {
            return [
                'exito' => false,
                'errores' => $errores
            ];
        }

        $vendedor = $this->limpiarDatos($datos);
        $vendedor['IdUsuario'] = (int) $datos['IdUsuario'];

        if (!empty($vendedor['Password'])) {
            $vendedor['Password'] = password_hash($vendedor['Password'], PASSWORD_DEFAULT);
        }

        $resultado = $this->vendedorDatos->actualizarVendedor($vendedor);

        return [
            'exito' => $resultado,
            'mensaje' => $resultado ? 'Vendedor actualizado correctamente' : 'No se pudo actualizar el vendedor'
        ];
    }

    public function eliminarVendedor($idUsuario) {
        if (!is_numeric($idUsuario) || $idUsuario <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El identificador del vendedor no es válido'
            ];
        }

        $resultado = $this->vendedorDatos->eliminarVendedor($idUsuario);

        return [
            'exito' => $resultado,
            'mensaje' => $resultado ? 'Vendedor eliminado correctamente' : 'No se pudo eliminar el vendedor'
        ];
    }
}
