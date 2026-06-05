<?php

require_once __DIR__ . '/../datos/ProductoDatos.php';

class ProductoNegocio
{

    private $productoDatos;

    public function __construct()
    {
        $this->productoDatos = new ProductoDatos();
    }

    public function listarProductos()
    {
        return $this->productoDatos->listarProductos();
    }

    public function limpiarDatos($datos)
    {
        return [
            'IdProducto'           => isset($datos['IdProducto']) ? (int) $datos['IdProducto'] : null,
            'NombreProducto'        => trim($datos['NombreProducto']),
            'Modelo'                => isset($datos['Modelo']) ? trim($datos['Modelo']) : '',
            'IdMarca'               => (int) $datos['IdMarca'],
            'IdCategoria'           => (int) $datos['IdCategoria'],
            'PrecioVenta'           => number_format((float) $datos['PrecioVenta'], 2, '.', ''),
            'Detalle'               => isset($datos['Detalle']) ? trim($datos['Detalle']) : (isset($datos['Detalles']) ? trim($datos['Detalles']) : ''),
            'Existencias'           => (int) $datos['Existencias'],
            'Imagen'                => isset($datos['Imagen']) ? trim($datos['Imagen']) : 'sin-imagen.png'
        ];
    }

    private function validarProducto($datos)
    {
        $errores = [];

        if (!isset($datos['NombreProducto']) || empty(trim($datos['NombreProducto']))) {
            $errores[] = "El nombre del producto es obligatorio.";
        }

        if (isset($datos['NombreProducto']) && strlen(trim($datos['NombreProducto'])) > 255) {
            $errores[] = "El nombre del producto no debe superar los 255 caracteres.";
        }

        if (!empty($datos['Modelo']) && strlen(trim($datos['Modelo'])) > 255) {
            $errores[] = "El modelo no debe superar los 255 caracteres.";
        }

        if (!isset($datos['IdCategoria']) || empty($datos['IdCategoria']) || !is_numeric($datos['IdCategoria'])) {
            $errores[] = "Debe seleccionar una categoría válida.";
        }

        if (!isset($datos['IdMarca']) || empty($datos['IdMarca']) || !is_numeric($datos['IdMarca'])) {
            $errores[] = "Debe seleccionar una marca válida.";
        }

        if (!isset($datos['PrecioVenta']) || $datos['PrecioVenta'] === '' || !is_numeric($datos['PrecioVenta'])) {
            $errores[] = "El precio de venta es obligatorio y debe ser numérico.";
        } elseif ((float) $datos['PrecioVenta'] <= 0) {
            $errores[] = "El precio de venta debe ser mayor que cero.";
        }

        if (!isset($datos['Existencias']) || $datos['Existencias'] === '' || !is_numeric($datos['Existencias'])) {
            $errores[] = "Las existencias son obligatorias y deben ser numéricas.";
        } elseif ((int) $datos['Existencias'] < 0) {
            $errores[] = "Las existencias no pueden ser negativas.";
        }

        if (!empty($datos['Imagen']) && strlen(trim($datos['Imagen'])) > 255) {
            $errores[] = "El nombre de la imagen no debe superar los 255 caracteres.";
        }

        return $errores;
    }

    public function crearProducto($datos) {
        $errores = $this->validarProducto($datos);

        if (!empty($errores)) {
            return [
                'exito' => false,
                'errores' => $errores
            ];
        }

        $producto = $this->limpiarDatos($datos);
        $resultado = $this->productoDatos->insertarProducto($producto);

        return [
            'exito' => $resultado,
            'mensaje' => $resultado ? 'Producto registrado correctamente' : 'No se pudo registrar el producto'
        ];
    }

    public function obtenerProductoPorId($idProducto) {
        if (!is_numeric($idProducto) || $idProducto <= 0) {
            return null;
        }

        return $this->productoDatos->obtenerProductoPorId($idProducto);
    }

    public function actualizarProducto($datos){
        $errores = $this->validarProducto($datos);

        if (!isset($datos['IdProducto']) || empty($datos['IdProducto'])) {
            $errores[] = "El identificador del producto es obligatorio";
        }
        
        if (!empty($errores)) {
            return [
                'exito' => false,
                'errores' => $errores
            ];
        }

        $producto = $this->limpiarDatos($datos);
        $resultado = $this->productoDatos->actualizarProducto($producto);

        return [
            'exito' => $resultado,
            'mensaje' => $resultado ? 'Producto actualizado correctamente' : 'No se pudo actualizar el producto'
        ];
    }

    public function eliminarProducto($idProducto) {
        if (!is_numeric($idProducto) || $idProducto <= 0) {
            return [
                'exito' => false,
                'mensaje' => 'El identificador del producto no es valido'
            ];
        }

        $resultado = $this->productoDatos->eliminarProducto($idProducto);

        return [
            'exito' => $resultado,
            'mensaje' => $resultado ? 'Producto eliminado correctamente' : 'No se pudo eliminar el producto'
        ];
    }
}
