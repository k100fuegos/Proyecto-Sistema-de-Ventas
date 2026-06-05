<?php

require_once __DIR__ . '/../../../negocio/VendedorNegocio.php';

$vendedorNegocio = new VendedorNegocio();
$errores = [];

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
    $datos = [
        'IdUsuario'      => $idUsuario,
        'NombreCompleto' => $_POST['NombreCompleto'] ?? '',
        'Usuario'        => $_POST['Usuario'] ?? '',
        'Password'       => $_POST['Password'] ?? ''
    ];

    $resultado = $vendedorNegocio->actualizarVendedor($datos);

    if ($resultado['exito']) {
        header('Location: listar.php?mensaje=actualizado');
        exit;
    }

    $errores = $resultado['errores'];
    $vendedor = $datos;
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
    <title>Editar Vendedor</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0">Editar vendedor</h4>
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

                <form method="post" action="editar.php?id=<?php echo mostrarValor($vendedor['IdUsuario']); ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="NombreCompleto" class="form-control" value="<?php echo mostrarValor($vendedor['NombreCompleto']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="Usuario" class="form-control" value="<?php echo mostrarValor($vendedor['Usuario']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="Password" class="form-control" placeholder="Dejar vacío para conservar la contraseña">
                    </div>

                    <button type="submit" class="btn btn-success">Actualizar vendedor</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
