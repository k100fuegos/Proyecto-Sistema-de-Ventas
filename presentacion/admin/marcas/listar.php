<?php

require_once __DIR__ . '/../../../negocio/MarcaNegocio.php';

$marcaNegocio = new MarcaNegocio();
$marcas = $marcaNegocio->listarMarcas();
$mensaje = $_GET['mensaje'] ?? null;

function mostrarValor($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de marcas</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Lista de marcas</h3>
            <a href="crear.php" class="btn btn-primary">Nueva marca</a>
        </div>

        <?php if ($mensaje === 'creado'): ?>
            <div class="alert alert-success">Marca registrada correctamente</div>
        <?php elseif ($mensaje === 'actualizado'): ?>
            <div class="alert alert-success">Marca actualizada correctamente</div>
        <?php elseif ($mensaje === 'eliminado'): ?>
            <div class="alert alert-success">Marca eliminada correctamente</div>
        <?php endif; ?>

        <div class="card shadow">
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
                                <th width="180">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($marcas)): ?>
                                <?php foreach ($marcas as $marca): ?>
                                    <tr>
                                        <td><?php echo mostrarValor($marca['IdMarca']); ?></td>
                                        <td><?php echo mostrarValor($marca['NombreMarca']); ?></td>
                                        <td>
                                            <a href="editar.php?id=<?php echo mostrarValor($marca['IdMarca']); ?>" class="btn btn-sm btn-warning">Editar</a>
                                            <a href="eliminar.php?id=<?php echo mostrarValor($marca['IdMarca']); ?>" class="btn btn-sm btn-danger">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">No hay marcas registradas</td>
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
