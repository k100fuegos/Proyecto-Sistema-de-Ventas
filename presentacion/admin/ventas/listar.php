<?php

require_once __DIR__ . '/../../../negocio/CabVentaNegocio.php';

$cabNegocio = new CabVentaNegocio();
$cabeceras = $cabNegocio->listarCabVentas();

function mostrarValor($valor) { return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8'); }

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listado de ventas</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Ventas</h3>
            <a href="crear.php" class="btn btn-primary">Nueva venta</a>
        </div>

        <div class="card shadow">
            <div class="card-header bg-dark text-white">Listado de ventas</div>
            <div class="card-body">
                <div class="mb-3"><input id="searchInput" class="form-control" placeholder="Buscar ventas..."></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Vendedor</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($cabeceras)): foreach ($cabeceras as $cab): ?>
                                <tr>
                                    <td><?php echo mostrarValor($cab['IdCabVenta']); ?></td>
                                    <td><?php echo mostrarValor($cab['Fecha']); ?></td>
                                    <td><?php echo mostrarValor($cab['NombreCliente']); ?></td>
                                    <td><?php echo mostrarValor($cab['NombreVendedor']); ?></td>
                                    <td><?php echo mostrarValor($cab['Estado']); ?></td>
                                    <td>
                                        <a href="ver.php?id=<?php echo mostrarValor($cab['IdCabVenta']); ?>" class="btn btn-sm btn-info">Ver</a>
                                        <a href="editar.php?id=<?php echo mostrarValor($cab['IdCabVenta']); ?>" class="btn btn-sm btn-warning">Editar</a>
                                        <a href="eliminar.php?id=<?php echo mostrarValor($cab['IdCabVenta']); ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="6" class="text-center">No hay ventas registradas</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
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
                tr.style.display = tr.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    })();
    </script>
</body>
</html>
