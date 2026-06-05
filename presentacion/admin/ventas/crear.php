<?php

require_once __DIR__ . '/../../../negocio/CabVentaNegocio.php';
require_once __DIR__ . '/../../../negocio/ClienteNegocio.php';
require_once __DIR__ . '/../../../negocio/VendedorNegocio.php';

$cabNegocio = new CabVentaNegocio();
$clienteNegocio = new ClienteNegocio();
$vendedorNegocio = new VendedorNegocio();

$clientes = $clienteNegocio->listarClientes();
$vendedores = $vendedorNegocio->listarVendedores();

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $cabNegocio->crearCabVenta($_POST);
    if ($resultado['exito']) {
        header('Location: listar.php?mensaje=creado');
        exit;
    } else {
        $mensaje = implode('<br>', $resultado['errores'] ?? [$resultado['mensaje'] ?? 'Error']);
    }
}

function mostrarValor($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear venta</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h3>Nueva venta</h3>
        <?php if (!empty($mensaje)): ?><div class="alert alert-danger"><?php echo $mensaje; ?></div><?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="Fecha" class="form-control" value="<?php echo mostrarValor(date('Y-m-d')); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cliente</label>
                        <select name="IdCliente" class="form-select">
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($clientes as $c): ?>
                                <option value="<?php echo mostrarValor($c['IdCliente']); ?>"><?php echo mostrarValor($c['NombreCliente']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Vendedor</label>
                        <select name="IdVendedor" class="form-select">
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($vendedores as $v): ?>
                                <option value="<?php echo mostrarValor($v['IdUsuario']); ?>"><?php echo mostrarValor($v['NombreCompleto']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="Estado" class="form-select">
                            <option value="Pendiente">Pendiente</option>
                            <option value="Finalizada">Finalizada</option>
                            <option value="Cancelada">Cancelada</option>
                        </select>
                    </div>

                    <button class="btn btn-primary">Registrar</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
