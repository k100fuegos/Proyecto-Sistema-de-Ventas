<?php

require_once __DIR__ . '/../../../negocio/VendedorNegocio.php';

$vendedorNegocio = new VendedorNegocio();
$errores = [];
$datos = ['NombreCompleto' => '', 'Usuario' => '', 'Password' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'NombreCompleto' => $_POST['NombreCompleto'] ?? '',
        'Usuario'        => $_POST['Usuario'] ?? '',
        'Password'       => $_POST['Password'] ?? ''
    ];

    $resultado = $vendedorNegocio->crearVendedor($datos);

    if ($resultado['exito']) {
        header('Location: listar.php?mensaje=creado');
        exit;
    }

    $errores = $resultado['errores'];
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
    <title>Registrar Vendedor</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Registrar vendedor</h4>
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

                <form method="post" action="crear.php">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="NombreCompleto" class="form-control" value="<?php echo mostrarValor($datos['NombreCompleto']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="Usuario" class="form-control" value="<?php echo mostrarValor($datos['Usuario']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="Password" class="form-control" value="<?php echo mostrarValor($datos['Password']); ?>">
                    </div>

                    <button type="submit" class="btn btn-success">Guardar vendedor</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
