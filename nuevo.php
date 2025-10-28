<?php include('session_check.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto</title>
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
            <h1 class="mx-auto text-center" style="color: white;">Nuevo Producto</h1>
            <ul class="d-flex list-unstyled mb-0" style="margin-left: auto;">
                <li class="ms-3"><a href="mostrar_pedidos.php" style="color: white; text-decoration: none;">Registro de pedidos</a></li>
                <li class="ms-3"><a href="nuevo.php" style="color: white; text-decoration: none;">Nuevo Producto</a></li>
                <!-- Botón de cerrar sesión con confirmación -->
                <li class="ms-3">
                    <form action="logout.php" method="POST" onsubmit="return confirmarLogout();">
                        <button type="submit" class="btn btn-danger btn-sm">Cerrar sesión</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container mt-5">
        <h2 class="text-center mb-4">Agregar un nuevo producto</h2>
        <form id="productForm" class="mx-auto form-container" enctype="multipart/form-data" method="POST" action="nuevo_backend.php">
            <div class="mb-3">
                <label for="producto" class="form-label">Tipo de Producto</label>
                <select class="form-control short-input" id="producto" name="producto" required>
                    <option value="Desinfectante">Desinfectante</option>
                    <option value="Jabón">Jabón</option>
                    <option value="Cera">Cera</option>
                    <option value="Cloro">Cloro</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="mb-3" id="nuevoProductoContainer" style="display: none;">
                <label for="nuevoProducto" class="form-label">Ingrese el nuevo producto</label>
                <input type="text" class="form-control short-input" id="nuevoProducto" name="nuevoProducto">
            </div>

            <div class="mb-3">
                <label for="aroma" class="form-label">Aroma</label>
                <input type="text" class="form-control short-input" id="aroma" name="aroma">
            </div>

            <div class="mb-3">
                <label for="existencia" class="form-label">Existencia</label>
                <select class="form-control short-input" id="existencia" name="existencia" required>
                    <option value="Siempre existente">Siempre existente</option>
                    <option value="Producto por tiempo limitado">Producto por tiempo limitado</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" class="form-control short-input" id="precio" name="precio" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen del Producto</label>
                <input type="file" id="imagen" name="imagen" class="form-control short-input" accept="image/*" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary mt-3">Guardar Producto</button>
            </div>
        </form>

        <section class="mt-5">
            <h2>Productos existentes</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Aroma</th>
                        <th>Existencia</th>
                        <th>Precio</th>
                        <th>Imagen</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    <?php
                    include 'conexion.php';
                    $result = $conn->query("SELECT * FROM productos ORDER BY fecha_registro DESC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['producto']}</td>
                            <td>{$row['aroma']}</td>
                            <td>{$row['existencia']}</td>
                            <td>Q{$row['precio']}</td>
                            <td><img src='{$row['imagen']}' width='100'></td>
                            <td>
                                <form action='nuevo_backend.php' method='POST' style='display:inline'>
                                    <input type='hidden' name='delete_id' value='{$row['id_producto']}'>
                                    <button class='btn btn-danger btn-sm' type='submit'>Eliminar</button>
                                </form>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <script>
        // Mostrar campo si elige "Otro"
        const productoSelect = document.getElementById('producto');
        const nuevoProductoContainer = document.getElementById('nuevoProductoContainer');

        productoSelect.addEventListener('change', () => {
            nuevoProductoContainer.style.display = (productoSelect.value === 'Otro') ? 'block' : 'none';
        });

        // Confirmar antes de cerrar sesión
        function confirmarLogout() {
            return confirm("¿Seguro que deseas cerrar sesión?");
        }
    </script>
</body>
</html>
