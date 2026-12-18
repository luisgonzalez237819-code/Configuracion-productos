<?php

session_start();

require_once '../config/database.php';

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

        $sql = "INSERT INTO productos
                (nombre, descripcion, precio, stock)
                VALUES (:nombre, :descripcion, :precio, :stock)";

        $consulta = $conexion->prepare($sql);

        $consulta->execute([
            ':nombre' => $nombre,
            ':descripcion' => $descripcion,
            ':precio' => $precio,
            ':stock' => $stock
        ]);

        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Registro exitoso</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light">

            <div class="container mt-5">

                <div class="alert alert-success alert-dismissible fade show shadow" role="alert">

                    <h4 class="alert-heading">¡Registro exitoso!</h4>

                    <p class="mb-0">
                        El producto se registró correctamente.
                    </p>

                </div>

            </div>

            <script>
                setTimeout(function() {
                    window.location.href = "../index.php";
                }, 2000);
            </script>

        </body>
        </html>
        ';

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Registrar producto</h4>
                </div>

                <div class="card-body">

                    <?php if ($error): ?>

                        <div class="alert alert-danger alert-dismissible fade show" role="alert">

                            <strong>Error:</strong>
                            <?= htmlspecialchars($error) ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nombre del producto</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ingrese el nombre" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" placeholder="Ingrese una descripción"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" name="precio" step="0.01" min="0" class="form-control" placeholder="0.00" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" min="0" class="form-control" placeholder="Cantidad disponible" required>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="../index.php" class="btn btn-secondary">
                                Regresar
                            </a>

                            <button type="submit" class="btn btn-success">
                                Guardar producto
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
