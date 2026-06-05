<?php

require_once __DIR__ . '/../../../negocio/DetVentaNegocio.php';

$id = $_GET['id'] ?? null;
$cab = $_GET['cab'] ?? null;

$detNeg = new DetVentaNegocio();
if ($id && is_numeric($id)) {
    $detNeg->eliminarDetVenta($id);
}

header('Location: ver.php?id=' . urlencode($cab));
exit;
