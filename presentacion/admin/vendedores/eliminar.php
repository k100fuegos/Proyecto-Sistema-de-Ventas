<?php

require_once __DIR__ . '/../../../negocio/VendedorNegocio.php';

$vendedorNegocio = new VendedorNegocio();
$mensaje = '';

$idUsuario = $_GET['id'] ?? null;
if (!$idUsuario) {
    header('Location: listar.php');
    exit;
}

$vendedor = $vendedorNegocio->obtenerVendedorPorId($idUsuario);
if (!$vendedor) {
    header('Location: listar.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $vendedorNegocio->eliminarVendedor($_POST['IdUsuario'] ?? null);

    if ($resultado['exito']) {
        header('Location: listar.php?mensaje=eliminado');
        exit;
    }

    $mensaje = $resultado['mensaje'];
}

function mostrarValor($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Vendedor</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">Eliminar vendedor</h4>
            </div>
            <div class="card-body">
                <?php if ($mensaje): ?>
                    <div class="alert alert-danger"><?php echo mostrarValor($mensaje); ?></div>
                <?php endif; ?>
                <div class="alert alert-warning">
                    ¿Está seguro de eliminar el siguiente vendedor?
                </div>
                <p><strong>Nombre completo:</strong> <?php echo mostrarValor($vendedor['NombreCompleto']); ?></p>
                <p><strong>Usuario:</strong> <?php echo mostrarValor($vendedor['Usuario']); ?></p>

                <form action="eliminar.php?id=<?php echo mostrarValor($vendedor['IdUsuario']); ?>" method="post">
                    <input type="hidden" name="IdUsuario" value="<?php echo mostrarValor($vendedor['IdUsuario']); ?>">
                    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
