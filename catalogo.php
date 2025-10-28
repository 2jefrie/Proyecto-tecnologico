<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Productos</title>
    <link rel="icon" type="image/png" sizes="32x32" href="logo.PNG">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="catalogo.css">
</head>
<body>
<header>
    <nav class="d-flex justify-content-between align-items-center" style="background-color: #79D0FB; padding: 10px;">
        <div class="logo">
            <img src="day-fresh 4.png" alt="Logo" style="max-width: 140px;">
        </div>
        <h1 class="mx-auto text-center" style="color: white;">Catálogo de Productos</h1>
        <ul class="d-flex list-unstyled mb-0" style="margin-left: auto;">
            <li class="ms-3"><a href="index.html" style="color: white; text-decoration: none;">Inicio</a></li>
            <li class="ms-3"><a href="catalogo.php" style="color: white; text-decoration: none;">Catálogo</a></li>
            <li class="ms-3"><a href="carrito.html" style="color: white; text-decoration: none;">Carrito</a></li>
        </ul>
    </nav>
    <div class="d-flex justify-content-center">
        <input type="text" id="searchInput" class="form-control" placeholder="Buscar productos..." aria-label="Buscar productos" style="width: 50%; margin: 10px auto;">
    </div>
</header>

<main>
    <section id="catalog" class="container">
        <div class="row row-cols-1 row-cols-md-4 g-2">
            <?php
            include 'conexion.php';
            $result = $conn->query("SELECT * FROM productos");
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='col'>
                    <div class='product-card h-100 d-flex flex-column justify-content-between'>
                        <img src='{$row['imagen']}' alt='{$row['producto']}' class='card-img-top'>
                        <div class='card-body'>
                            <h3 class='card-title'>{$row['producto']} - {$row['aroma']}</h3>
                            <p class='price'>Q{$row['precio']}</p>
                            <p class='stock'>Disponibles: {$row['existencia']}</p>
                        </div>
                        <div class='card-footer bg-transparent border-0'>
                            <button class='btn btn-primary w-100 add-to-cart' 
                                data-id='{$row['id_producto']}' 
                                data-name='{$row['producto']} - {$row['aroma']}' 
                                data-price='{$row['precio']}' 
                                data-image='{$row['imagen']}'>
                                Agregar al carrito
                            </button>
                        </div>
                    </div>
                </div>";
            }
            ?>
        </div>
    </section>
</main>

<script>
    // --- Agregar productos al carrito ---
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', e => {
            const product = {
                id: e.target.dataset.id,
                nombre: e.target.dataset.name,
                precio: parseFloat(e.target.dataset.price),
                imagen: e.target.dataset.image,
                cantidad: 1
            };

            let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

            // Verificar si ya existe en el carrito
            const existe = carrito.find(p => p.id === product.id);
            if (existe) {
                existe.cantidad += 1;
            } else {
                carrito.push(product);
            }

            localStorage.setItem('carrito', JSON.stringify(carrito));
            alert(`${product.nombre} ha sido agregado al carrito`);
        });
    });

    // --- Filtro de búsqueda ---
    document.getElementById('searchInput').addEventListener('input', e => {
        const search = e.target.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            const title = card.querySelector('.card-title').textContent.toLowerCase();
            card.parentElement.style.display = title.includes(search) ? '' : 'none';
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
