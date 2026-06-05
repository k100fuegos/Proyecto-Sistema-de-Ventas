<?php


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="../../public/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../public/css/estilos.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Sistema de Ventas - Administrador</span>
            <a href="../cerrar_sesion.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="alert alert-success">
            Bienvenido administrador:

        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h3>Panel de Administración</h3>
                <p class="mb-3">
                    Desde este módulo se podrán gestionar productos, categorías,
                    marcas, vendedores, clientes y reportes administrativos.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="clientes/listar.php" class="btn btn-outline-primary">Clientes</a>
                    <a href="marcas/listar.php" class="btn btn-outline-primary">Marcas</a>
                    <a href="categorias/listar.php" class="btn btn-outline-primary">Categorías</a>
                    <a href="vendedores/listar.php" class="btn btn-outline-primary">Vendedores</a>
                </div>
            </div>
        </div>
    </div>

    <script src="../../public/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>