<?php

require_once 'config/database.php';

$consulta = $conexion->query(
    "SELECT * FROM productos ORDER BY id DESC"
);

$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PostgreSQL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between">

            <h4>Gestión de productos</h4>

            <a href="productos/crear.php" class="btn btn-light">
                Nuevo producto
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($productos as $producto): ?>

                    <tr>
                        <td><?= $producto['id'] ?></td>
                        <td><?= htmlspecialchars($producto['nombre']) ?></td>
                        <td><?= htmlspecialchars($producto['descripcion'] ?? '') ?></td>
                        <td>$<?= number_format($producto['precio'], 2) ?></td>
                        <td><?= $producto['stock'] ?></td>

                        <td>

                            <a href="productos/editar.php?id=<?= $producto['id'] ?>"
                               class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="productos/eliminar.php"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Eliminar producto?')">

                                <input type="hidden" name="id" value="<?= $producto['id'] ?>">

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Eliminar
                                </button>

                            </form>

                        </td>
                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>