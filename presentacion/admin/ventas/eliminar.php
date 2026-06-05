<?php

require_once __DIR__ . '/../../../negocio/CabVentaNegocio.php';

$id = $_GET['id'] ?? null;
$cabNegocio = new CabVentaNegocio();

if ($id && is_numeric($id)) {
    $cabNegocio->eliminarCabVenta($id);
}

header('Location: listar.php?mensaje=eliminado');
exit;
