<?php

require_once __DIR__ . '/Conexion.php';

class ProductoDatos
{


    /**
     * Listar todos los productos activos.
     * * Ejecuta una consulta SELECT para obtener los productos
     * que no han sido eliminados lógicamente.
     * * @return array Lista de productos activos.
     */
    public function listarProductos()
    {

        $conexion = new Conexion();

        $conexion->query = "SELECT tbl_productos.IdProducto, tbl_productos.NombreProducto, tbl_productos.Modelo,
                               tbl_productos.IdCategoria, tbl_categorias.NombreCategoria, tbl_productos.IdMarca,
                               tbl_marcas.NombreMarca, tbl_productos.PrecioVenta, tbl_productos.Detalles,
                               tbl_productos.Existencias, tbl_productos.Imagen, tbl_productos.Eliminado
                            FROM tbl_productos
                            INNER JOIN tbl_categorias ON tbl_productos.IdCategoria = tbl_categorias.IdCategoria
                            INNER JOIN tbl_marcas ON tbl_productos.IdMarca = tbl_marcas.IdMarca
                            WHERE tbl_productos.Eliminado = 'N'
                            ORDER BY tbl_productos.IdProducto DESC";

        return $conexion->get_records();
    }

    private function valorNulo($valor) {
        return trim($valor ?? '') === '' ? null : trim($valor);
    }

    public function insertarProducto($producto){
        $conexion = new Conexion;

        $conexion->query = "INSERT INTO tbl_productos (NombreProducto, Modelo, IdMarca, IdCategoria, PrecioVenta, Detalles, Existencias, Imagen, Eliminado)
                          VALUES (:nombreProducto, :modelo, :idMarca, :idCategoria, :precioVenta, :detalle, :existencias, :imagen, 'N')";
        
        return $conexion->execute_query([
            ':nombreProducto'   => $producto['NombreProducto'],
            ':modelo'           => $this->valorNulo($producto['Modelo']),
            ':idMarca'          => $producto['IdMarca'],
            ':idCategoria'      => $producto['IdCategoria'],
            ':precioVenta'      => $producto['PrecioVenta'],
            ':detalle'          => $this->valorNulo($producto['Detalle']),
            ':existencias'      => $producto['Existencias'],
            ':imagen'           => $this->valorNulo($producto['Imagen'])
        ]);
    }

    public function obtenerProductoPorId($idProducto) {
        $conexion = new Conexion();

        $conexion->query = "SELECT tbl_productos.IdProducto, tbl_productos.NombreProducto, tbl_productos.Modelo,
                               tbl_productos.IdCategoria, tbl_categorias.NombreCategoria, tbl_productos.IdMarca,
                               tbl_marcas.NombreMarca, tbl_productos.PrecioVenta, tbl_productos.Detalles,
                               tbl_productos.Existencias, tbl_productos.Imagen, tbl_productos.Eliminado
                            FROM tbl_productos
                            INNER JOIN tbl_categorias ON tbl_productos.IdCategoria = tbl_categorias.IdCategoria
                            INNER JOIN tbl_marcas ON tbl_productos.IdMarca = tbl_marcas.IdMarca
                            WHERE tbl_productos.IdProducto = :idProducto
                            AND tbl_productos.Eliminado = 'N'";
                    
        return $conexion->get_record([
            ':idProducto' => $idProducto
        ]);
    }

    public function actualizarProducto($producto) {
        $conexion = new Conexion;

        $conexion->query = "UPDATE tbl_productos
                            SET NombreProducto = :nombreProducto,
                                Modelo = :modelo,
                                IdMarca = :idMarca,
                                IdCategoria = :idCategoria,
                                PrecioVenta = :precioVenta,
                                Detalles = :detalle,
                                Existencias = :existencias,
                                Imagen = :imagen
                            WHERE IdProducto = :idProducto";

        return $conexion->execute_query([
            ':nombreProducto'   => $producto['NombreProducto'],
            ':modelo'           => $this->valorNulo($producto['Modelo']),
            ':idMarca'          => $producto['IdMarca'],
            ':idCategoria'      => $producto['IdCategoria'],
            ':precioVenta'      => $producto['PrecioVenta'],
            ':detalle'          => $this->valorNulo($producto['Detalle']),
            ':existencias'      => $producto['Existencias'],
            ':imagen'           => $this->valorNulo($producto['Imagen']),
            ':idProducto'       => $producto['IdProducto']
        ]);
    }

    public function eliminarProducto($idProducto) {
        $conexion = new Conexion();

        // Obtener nombre de imagen actual
        $conexion->query = "SELECT Imagen FROM tbl_productos WHERE IdProducto = :idProducto";
        $registro = $conexion->get_record([':idProducto' => $idProducto]);

        if ($registro && !empty($registro['Imagen']) && $registro['Imagen'] !== 'sin-imagen.png') {
            $ruta = __DIR__ . '/../../../public/img/productos/' . $registro['Imagen'];
            if (file_exists($ruta)) {
                @unlink($ruta);
            }
        }

        // Marcar como eliminado (borrado lógico)
        $conexion->query = "UPDATE tbl_productos
                            SET Eliminado = 'S'
                            WHERE IdProducto = :idProducto";

        return $conexion->execute_query([
            ':idProducto' => $idProducto
        ]);
    }
}
