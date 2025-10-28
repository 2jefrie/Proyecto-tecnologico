<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM pedidos ORDER BY fecha_pedido DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Pedidos</title>
    <link rel="stylesheet" href="nuevo.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="32x32" href="logo.PNG">
</head>
<body>
<header>
    <nav class="d-flex justify-content-between align-items-center" style="background-color: #79D0FB; padding: 10px;">
        <div class="logo">
            <img src="day-fresh 4.png" style="max-width: 140px;">
        </div>
        <h1 class="mx-auto text-center" style="color: white;">Registro de Pedidos</h1>
        <ul class="d-flex list-unstyled mb-0" style="margin-left: auto;">
            <li class="ms-3"><a href="mostrar_pedidos.php" style="color: white; text-decoration: none;">Registro de pedidos</a></li>
            <li class="ms-3"><a href="nuevo.php" style="color: white; text-decoration: none;">Nuevo Producto</a></li>
            <li class="ms-3">
                <button id="logoutBtn" class="btn btn-danger btn-sm">Cerrar sesión</button>
            </li>
        </ul>
    </nav>
</header>

<div class="container mt-4">
    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID Pedido</th>
                <th>ID Producto</th>
                <th>Nombre Producto</th>
                <th>Cantidad</th>
                <th>Subtotal (Q)</th>
                <th>Dirección</th>
                <th>Total Final (Q)</th>
                <th>Fecha Pedido</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()):
                $productos = json_decode($row['productos'], true);
                $totalFinal = $row['total'];
                $direccion = htmlspecialchars($row['direccion']);
                foreach ($productos as $p):
                    $subtotalProducto = $p['precio'] * $p['cantidad'];
                    $idProducto = $p['id'];
                    $nombreProducto = htmlspecialchars($p['nombre']);
                    $cantidad = $p['cantidad'];
            ?>
                <tr>
                    <td><?= $row['id_pedido'] ?></td>
                    <td><?= $idProducto ?></td>
                    <td><?= $nombreProducto ?></td>
                    <td><?= $cantidad ?></td>
                    <td><?= number_format($subtotalProducto, 2) ?></td>
                    <td><?= $direccion ?></td>
                    <td><?= number_format($totalFinal, 2) ?></td>
                    <td><?= $row['fecha_pedido'] ?></td>
                </tr>
            <?php endforeach; endwhile; ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById("logoutBtn").addEventListener("click", () => {
    if (confirm("¿Seguro que deseas cerrar sesión?")) {
        window.location.href = "logout.php";
    }
});
</script>
</body>
</html>
