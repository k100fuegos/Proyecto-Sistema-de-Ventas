<?php

require_once __DIR__ . '/../../../negocio/CabVentaNegocio.php';
require_once __DIR__ . '/../../../negocio/DetVentaNegocio.php';
require_once __DIR__ . '/../../../negocio/ProductoNegocio.php';

$cabNegocio = new CabVentaNegocio();
$detNegocio = new DetVentaNegocio();
$productoNegocio = new ProductoNegocio();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: listar.php'); exit; }

$cab = $cabNegocio->obtenerCabVentaPorId($id);
if (!$cab) { header('Location: listar.php'); exit; }

$detalles = $detNegocio->listarPorCabecera($id);
$productos = $productoNegocio->listarProductos();

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['IdCabVenta'] = $id;
    $res = $detNegocio->crearDetVenta($datos);
    if ($res['exito']) { header("Location: ver.php?id={$id}"); exit; }
    $mensaje = implode('<br>', $res['errores'] ?? [$res['mensaje'] ?? 'Error']);
}

function mostrarValor($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Venta #<?php echo mostrarValor($cab['IdCabVenta']); ?></title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h3>Venta #<?php echo mostrarValor($cab['IdCabVenta']); ?></h3>
        <p>Fecha: <?php echo mostrarValor($cab['Fecha']); ?> | Cliente: <?php echo mostrarValor($cab['IdCliente']); ?> | Vendedor: <?php echo mostrarValor($cab['IdVendedor']); ?></p>

        <?php if (!empty($mensaje)): ?><div class="alert alert-danger"><?php echo $mensaje; ?></div><?php endif; ?>

        <div class="card mb-3">
            <div class="card-body">
                <h5>Agregar detalle</h5>
                <form method="post" class="row g-2">
                    <div class="col-md-6">
                        <select name="IdProducto" class="form-select">
                            <option value="">-- Seleccione producto --</option>
                            <?php foreach ($productos as $p): ?>
                                <option value="<?php echo mostrarValor($p['IdProducto']); ?>"><?php echo mostrarValor($p['NombreProducto']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="Cantidad" class="form-control" placeholder="Cantidad">
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="PrecioUnitario" class="form-control" placeholder="Precio">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary">Agregar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">Detalles</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-secondary"><tr><th>ID</th><th>Producto</th><th>Cantidad</th><th>Precio U.</th><th>Acciones</th></tr></thead>
                    <tbody>
                        <?php if (!empty($detalles)): foreach ($detalles as $d): ?>
                            <tr>
                                <td><?php echo mostrarValor($d['IdDetVenta']); ?></td>
                                <td><?php echo mostrarValor($d['NombreProducto']); ?></td>
                                <td><?php echo mostrarValor($d['Cantidad']); ?></td>
                                <td><?php echo mostrarValor($d['PrecioUnitario']); ?></td>
                                <td>
                                    <a href="eliminar_det.php?id=<?php echo mostrarValor($d['IdDetVenta']); ?>&cab=<?php echo mostrarValor($id); ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="5" class="text-center">No hay detalles</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="listar.php" class="btn btn-secondary mt-3">Volver</a>
    </div>
    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
