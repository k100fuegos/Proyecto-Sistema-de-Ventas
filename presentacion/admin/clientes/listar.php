<?php

require_once __DIR__  . '/../../../negocio/ClienteNegocio.php';

$clienteNegocio = new ClienteNegocio();
$clientes = $clienteNegocio->listarClientes();

$mensaje = $_GET['mensaje'] ?? null;

function mostrarValor($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de clientes</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5"> 
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Administración de clientes</h3>
            <?php if ($mensaje === 'creado'):?>
                <div class="alert alert-success">Cliente registrado correctamente</div>
            <?php elseif ($mensaje === 'actualizado'):?>
                <div class="alert alert-success">Cliente actualizado correctamente</div>
            <?php elseif ($mensaje === 'eliminado'):?>
                <div class="alert alert-success">Cliente eliminado correctamente</div>
            <?php endif; ?>
            <a href="crear.php" class="btn btn-primary">Nuevo cliente</a>
        </div>
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                Clientes registrados
            </div>

            <div class="card-body p-0">
                    <div class="p-3">
                        <input id="searchInput" type="search" class="form-control" placeholder="Buscar...">
                    </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>DUI</th>
                                <th>NIT</th>
                                <th>Telefono</th>
                                <th>Direccion</th>
                                <th>Tipo</th>
                                <th>NRC</th>
                                <th width="180px">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(!empty($clientes)):
                                foreach($clientes as $cliente):?>
                                <tr>
                                    <td><?php echo mostrarValor($cliente['IdCliente']); ?></td>
                                    <td><?php echo mostrarValor($cliente['NombreCliente']); ?></td>
                                    <td><?php echo mostrarValor($cliente['DUI']); ?></td>
                                    <td><?php echo mostrarValor($cliente['NIT']); ?></td>
                                    <td><?php echo mostrarValor($cliente['Telefono']); ?></td>
                                    <td><?php echo mostrarValor($cliente['Direccion']); ?></td>
                                    <td><?php echo mostrarValor($cliente['Tipo']); ?></td>
                                    <td><?php echo mostrarValor($cliente['NRC']); ?></td>
                                    <td>
                                        <a href="editar.php?id=<?php echo $cliente['IdCliente']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                        <a href="eliminar.php?id=<?php echo $cliente['IdCliente']; ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                    </td>
                                </tr>
                            <?php  endforeach; 
                            else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        No hay clientes registrados
                                    </td>
                                </tr>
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
                        const text = tr.textContent.toLowerCase();
                        tr.style.display = text.indexOf(q) !== -1 ? '' : 'none';
                    });
                });
            })();
        </script>
</body>
</html>