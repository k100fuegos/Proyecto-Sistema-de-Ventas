<?php

require_once __DIR__ . '/../../../negocio/ClienteNegocio.php';

$clienteNegocio = new ClienteNegocio();

$errrores = [];
$mensaje = "";

$datos = [
    'NombreCliente' => '',
    'DUI'           => '',
    'NIT'           => '',
    'Telefono'      => '',
    'Direccion'     => '',
    'Tipo'          => '',
    'NRC'           => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'NombreCliente' => $_POST['NombreCliente'] ?? '',
        'DUI'           => $_POST['DUI'] ?? '',
        'NIT'           => $_POST['NIT'] ?? '',
        'Telefono'      => $_POST['Telefono'] ?? '',
        'Direccion'     => $_POST['Direccion'] ?? '',
        'Tipo'          => $_POST['Tipo'] ?? '',
        'NRC'           => $_POST['NRC'] ?? ''
    ];

    $resultado = $clienteNegocio->crearCliente($datos);

    if ($resultado['exito']) {
        header("Location: listar.php?mensaje=creado");
        exit;
    } else {
        $errores = $resultado['errores'];
    }
}

function mostrarValor($valor)
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Cliente</title>
    <link rel="stylesheet" href="../../../public/bootstrap/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">registrar cliente</h4>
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
                        <label class="form-label">Nombre del cliente:</label>
                        <input type="text" name="NombreCliente" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">DUI:</label>
                        <input type="text" name="DUI" class="form-control" placeholder="12345678-9">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIT:</label>
                        <input type="text" name="NIT" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telefono:</label>
                        <input type="text" name="Telefono" class="form-control" placeholder="7777-8888">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dirección:</label>
                        <textarea name="Direccion" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de cliente</label>
                        <select name="Tipo" class="form-select">
                            <option value="">Seleccione...</option>
                            <option value="PN">Persona natural</option>
                            <option value="PJ">Persona jurídica</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NRC</label>
                        <input type="text" name="NRC" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-success">Guardar cliente</button>
                    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    <script src="../../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>