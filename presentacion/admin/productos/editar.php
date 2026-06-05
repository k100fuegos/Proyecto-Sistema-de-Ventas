<?php

require_once __DIR__ . '/../../../negocio/ProductoNegocio.php';
require_once __DIR__ . '/../../../negocio/MarcaNegocio.php';
require_once __DIR__ . '/../../../negocio/CategoriaNegocio.php';

$productoNegocio = new ProductoNegocio();
$marcaNegocio = new MarcaNegocio();
$categoriaNegocio = new CategoriaNegocio();

$categorias = $categoriaNegocio->listarCategorias();
$marcas = $marcaNegocio->listarMarcas();


$errores = [];

$idProducto = $_GET['id'] ?? null;

if (!$idProducto) {
    header("Location: listar.php");
    exit;
}

$producto = $productoNegocio->obtenerProductoPorId($idProducto);

if (!$producto) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $imagenActual = $producto['Imagen'] ?? 'sin-imagen.png';
    $imagen = procesarImagen($_FILES['Imagen'] ?? null, $errores, $imagenActual);

    $datos = [
        'IdProducto'        => $_POST['IdProducto'] ?? '',
        'NombreProducto'    => $_POST['NombreProducto'] ?? '',
        'Modelo'            => $_POST['Modelo'] ?? '',
        'IdMarca'           => $_POST['IdMarca'] ?? '',
        'IdCategoria'       => $_POST['IdCategoria'] ?? '',
        'PrecioVenta'       => $_POST['PrecioVenta'] ?? '',
        'Detalles'           => $_POST['Detalles'] ?? '',
        'Existencias'       => $_POST['Existencias'] ?? '',
        'Imagen'            => $imagen
    ];

    if (empty($errores)) {
        $resultado = $productoNegocio->actualizarProducto($datos);

        if ($resultado['exito']) {
            header("Location: listar.php?mensaje=actualizado");
            exit;
        } else {
            $errores = $resultado['errores'];
            $producto = $datos;
        }
    } else {
        $producto = $datos;
    }
}

function mostrarValor($valor)
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

function procesarImagen($archivo, &$errores, $imagenActual)
{
    if (!$archivo || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return $imagenActual;
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        $errores[] = "Ocurrió un error al subir la imagen.";
        return $imagenActual;
    }

    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionesPermitidas)) {
        $errores[] = "La imagen debe tener formato JPG, JPEG, PNG o WEBP.";
        return $imagenActual;
    }

    if ($archivo['size'] > 2 * 1024 * 1024) {
        $errores[] = "La imagen no debe superar los 2 MB.";
        return $imagenActual;
    }

    $directorioDestino = __DIR__ . '/../../../public/img/productos/';

    if (!is_dir($directorioDestino)) {
        mkdir($directorioDestino, 0777, true);
    }

    $nombreArchivo = 'producto_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
    $rutaDestino = $directorioDestino . $nombreArchivo;

    if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
        $errores[] = "No se pudo guardar la imagen del producto.";
        return $imagenActual;
    }

    return $nombreArchivo;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <div class="container mt-5 mb-5">

        <div class="card shadow">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Editar producto</h4>
            </div>

            <div class="card-body">

                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $error): ?>
                                <li><?php echo mostrarValor($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="editar.php?id=<?php echo mostrarValor($producto['IdProducto']); ?>" enctype="multipart/form-data">

                    <input type="hidden" name="IdProducto" value="<?php echo mostrarValor($producto['IdProducto']); ?>">

                    <div class="mb-3">
                        <label class="form-label">Nombre del producto</label>
                        <input type="text" name="NombreProducto" class="form-control" value="<?php echo mostrarValor($producto['NombreProducto']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modelo</label>
                        <input type="text" name="Modelo" class="form-control" value="<?php echo mostrarValor($producto['Modelo']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="IdCategoria" class="form-select">
                            <option value="">Seleccione una categoría</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo mostrarValor($categoria['IdCategoria']); ?>" <?php echo $producto['IdCategoria'] == $categoria['IdCategoria'] ? 'selected' : ''; ?>>
                                    <?php echo mostrarValor($categoria['NombreCategoria']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Marca</label>
                        <select name="IdMarca" class="form-select">
                            <option value="">Seleccione una marca</option>
                            <?php foreach ($marcas as $marca): ?>
                                <option value="<?php echo mostrarValor($marca['IdMarca']); ?>" <?php echo $producto['IdMarca'] == $marca['IdMarca'] ? 'selected' : ''; ?>>
                                    <?php echo mostrarValor($marca['NombreMarca']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Precio de venta</label>
                        <input type="number" step="0.01" min="0" name="PrecioVenta" class="form-control" value="<?php echo mostrarValor($producto['PrecioVenta']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Existencias</label>
                        <input type="number" min="0" name="Existencias" class="form-control" value="<?php echo mostrarValor($producto['Existencias']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Detalles</label>
                        <textarea name="Detalles" class="form-control" rows="4"><?php echo mostrarValor($producto['Detalles']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Imagen actual</label><br>
                         <?php
                            $imagenProducto = $producto['Imagen'] ?? 'sin-imagen.png';
                            $rutaImagen = $imagenProducto !== 'sin-imagen.png'
                                ? "../../../public/img/productos/{$imagenProducto}"
                                : "../../../public/img/{$imagenProducto}";
                        ?>
                        <img src="<?php echo mostrarValor($rutaImagen); ?>" alt="Imagen del producto" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cambiar imagen</label>
                        <input type="file" name="Imagen" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Dejar vacío si no desea cambiar la imagen.</div>
                    </div>

                    <button type="submit" class="btn btn-success">Actualizar producto</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>

                </form>

            </div>
        </div>

    </div>

    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>