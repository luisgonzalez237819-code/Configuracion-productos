<?php

require_once '../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('ID inválido');
}

$consulta = $conexion->prepare(
    "SELECT * FROM productos WHERE id = :id"
);

$consulta->execute([':id' => $id]);

$producto = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    exit('Producto no encontrado');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = $_POST['precio'] ?? '';
    $stock = $_POST['stock'] ?? '';

    if (
        $nombre !== '' &&
        is_numeric($precio) &&
        $precio >= 0 &&
        filter_var($stock, FILTER_VALIDATE_INT) !== false &&
        $stock >= 0
    ) {

        $sql = "UPDATE productos SET
                nombre = :nombre,
                descripcion = :descripcion,
                precio = :precio,
                stock = :stock
                WHERE id = :id";

        $consulta = $conexion->prepare($sql);

        $consulta->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':stock' => $stock,
            ':id' => $id
        ]);

        header('Location: ../index.php');
        exit;

    } else {

        $error = 'Verifica los datos ingresados.';

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            Actualizar producto
        </div>

        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control"
                           value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" step="0.01" min="0"
                           class="form-control"
                           value="<?= htmlspecialchars($producto['precio']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" min="0"
                           class="form-control"
                           value="<?= htmlspecialchars($producto['stock']) ?>" required>
                </div>

                <button type="submit" class="btn btn-success">
                    Actualizar
                </button>

                <a href="../index.php" class="btn btn-secondary">
                    Regresar
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>