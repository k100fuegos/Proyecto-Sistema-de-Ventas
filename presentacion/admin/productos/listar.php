<?php

require_once __DIR__ . '/../../../negocio/ProductoNegocio.php';

$productoNegocio = new ProductoNegocio();
$productos = $productoNegocio->listarProductos();

$mensaje = $_GET['mensaje'] ?? '';


function mostrarValor($valor)
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de productos</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container-fluid mt-5 mb-5 px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Administración de productos</h3>
            <a href="crear.php" class="btn btn-primary">Nuevo producto</a>
        </div>
        <?php if ($mensaje === 'creado'): ?>
            <div class="alert alert-success">Producto registrado correctamente</div>
        <?php elseif ($mensaje === 'actualizado'): ?>
            <div class="alert alert-success">Producto actualizado correctamente</div>
        <?php elseif ($mensaje === 'eliminado'): ?>
            <div class="alert alert-success">Producto eliminado correctamente</div>
        <?php endif; ?>
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                Productos registrados
            </div>
            <div class="card-body table-responsive">
                <div class="p-3">
                    <input id="searchInput" type="search" class="form-control" placeholder="Buscar productos...">
                </div>
                <table class="table table-border table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>Modelo</th>
                            <th>Categoria</th>
                            <th>Marca</th>
                            <th>Precio</th>
                            <th>Existencias</th>
                            <th width="180px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($productos)):
                            foreach ($productos as $producto): ?>
                                <tr>
                                    <td><?php echo mostrarValor($producto['IdProducto']); ?></td>

                                    <td>
                                        <?php
                                            $imagenProducto = $producto['Imagen'] ?: 'sin-imagen.png';
                                            $rutaImagen = $imagenProducto !== 'sin-imagen.png'
                                                ? "../../../public/img/productos/{$imagenProducto}"
                                                : "../../../public/img/{$imagenProducto}";
                                        ?>
                                        <img src="<?php echo mostrarValor($rutaImagen); ?>"
                                            alt="Imagen del producto"
                                            class="img-thumbnail"
                                            style="width: 70px; height: 70px; object-fit: cover;">
                                    </td>

                                    <td><?php echo mostrarValor($producto['NombreProducto']); ?></td>
                                    <td><?php echo mostrarValor($producto['Modelo']); ?></td>
                                    <td><?php echo mostrarValor($producto['NombreCategoria']); ?></td>
                                    <td><?php echo mostrarValor($producto['NombreMarca']); ?></td>
                                    <td>$<?php echo number_format((float) $producto['PrecioVenta'], 2); ?></td>
                                    <td><?php echo mostrarValor($producto['Existencias']); ?></td>
                                    <td>
                                        <a href="editar.php?id=<?php echo mostrarValor($producto['IdProducto']); ?>"
                                            class="btn btn-sm btn-warning">
                                            Editar
                                        </a>

                                        <a href="eliminar.php?id=<?php echo mostrarValor($producto['IdProducto']); ?>"
                                            class="btn btn-sm btn-danger">
                                            Eliminar
                                        </a>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">No hay productos registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        (function(){
            const input = document.getElementById('searchInput');
            const table = document.querySelector('table tbody');
            if(!input || !table) return;
            input.addEventListener('input', function(){
                const q = this.value.toLowerCase();
                Array.from(table.querySelectorAll('tr')).forEach(tr => {
                    const text = tr.textContent.toLowerCase();
                    tr.style.display = text.indexOf(q) !== -1 ? '' : 'none';
                });
            });
        })();
    </script>
</body>

</html>