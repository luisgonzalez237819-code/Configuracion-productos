<?php

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Método no permitido');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('ID inválido');
}

$consulta = $conexion->prepare(
    "DELETE FROM productos WHERE id = :id"
);

$consulta->execute([
    ':id' => $id
]);

header('Location: ../index.php');
exit;