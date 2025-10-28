document.addEventListener("DOMContentLoaded", () => {
    const cartContainer = document.querySelector(".cart-items");
    const subtotalElement = document.getElementById("subtotalPrice");
    const shippingElement = document.getElementById("shippingCost");
    const totalElement = document.getElementById("totalPrice");
    const selectDireccion = document.getElementById("selectDireccion");
    const btnVaciar = document.getElementById("clearCart");
    const btnPedido = document.getElementById("makeOrder");

    let carrito = JSON.parse(localStorage.getItem("carrito")) || [];
    let costoEnvio = 0;

    function actualizarTotales() {
        let subtotal = carrito.reduce((acc, p) => acc + p.precio * p.cantidad, 0);
        subtotalElement.textContent = subtotal.toFixed(2);
        totalElement.textContent = (subtotal + costoEnvio).toFixed(2);
        localStorage.setItem("carrito", JSON.stringify(carrito));
    }

    function mostrarCarrito() {
        cartContainer.innerHTML = "";
        if (carrito.length === 0) {
            cartContainer.innerHTML = "<p>Tu carrito está vacío.</p>";
            actualizarTotales();
            return;
        }

        carrito.forEach((producto, index) => {
            if (!producto.nombre || !producto.cantidad || !producto.precio) return;

            const item = document.createElement("div");
            item.classList.add("cart-item", "border", "p-2", "mb-2", "rounded", "d-flex", "align-items-center");

            const imagenSrc = producto.imagen || "sin-imagen.png";

            item.innerHTML = `
                <img src="${imagenSrc}" alt="${producto.nombre}" class="me-3" style="width:80px; height:80px; object-fit:cover; border-radius:10px;">
                <div class="flex-grow-1">
                    <strong>${producto.nombre}</strong><br>
                    <span>Precio: Q${producto.precio.toFixed(2)}</span><br>
                    <div class="d-flex align-items-center mt-1">
                        <button class="btn btn-sm btn-secondary me-1" data-action="decrease" data-index="${index}">−</button>
                        <span>Cantidad: <span id="cantidad-${index}">${producto.cantidad}</span></span>
                        <button class="btn btn-sm btn-secondary ms-1" data-action="increase" data-index="${index}">+</button>
                    </div>
                </div>
                <div>
                    <strong>Subtotal: Q<span id="subtotal-${index}">${(producto.precio * producto.cantidad).toFixed(2)}</span></strong><br>
                    <button class="btn btn-danger btn-sm mt-2" data-index="${index}">Eliminar</button>
                </div>
            `;
            cartContainer.appendChild(item);
        });

        actualizarTotales();
    }

    cartContainer.addEventListener("click", (e) => {
        const index = parseInt(e.target.dataset.index);
        if (e.target.classList.contains("btn-danger")) {
            carrito.splice(index, 1);
        }

        if (e.target.dataset.action === "increase") {
            carrito[index].cantidad++;
        }

        if (e.target.dataset.action === "decrease") {
            if (carrito[index].cantidad > 1) {
                carrito[index].cantidad--;
            } else {
                carrito.splice(index, 1);
            }
        }

        mostrarCarrito();
    });

    selectDireccion.addEventListener("change", () => {
        const textoSeleccionado = selectDireccion.options[selectDireccion.selectedIndex].text;
        const match = textoSeleccionado.match(/Q(\d+)/);
        costoEnvio = match ? parseFloat(match[1]) : 0;
        shippingElement.textContent = costoEnvio.toFixed(2);
        actualizarTotales();
    });

    btnVaciar.addEventListener("click", () => {
        if (confirm("¿Deseas vaciar todo el carrito?")) {
            carrito = [];
            localStorage.removeItem("carrito");
            mostrarCarrito();
            alert("Carrito vaciado.");
        }
    });

    btnPedido.addEventListener("click", async () => {
        if (carrito.length === 0) {
            alert("Tu carrito está vacío.");
            return;
        }

        const direccionSeleccionada = selectDireccion.value;
        if (!direccionSeleccionada) {
            alert("Por favor, selecciona una dirección de entrega.");
            return;
        }

        const subtotal = parseFloat(subtotalElement.textContent);
        const total = subtotal + costoEnvio;
        const productosFiltrados = carrito.filter(p => p.nombre && p.cantidad && p.precio && p.id);

        const datos = {
            productos: productosFiltrados,
            total: total,
            direccion: direccionSeleccionada
        };

        try {
            const respuesta = await fetch("guardar_pedido.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(datos)
            });

            const resultado = await respuesta.json();

            if (resultado.success) {
                const numeroTelefono = "40790247"; 
                let mensaje = 'Hola, me gustaría hacer el siguiente pedido:\n\n';
                productosFiltrados.forEach(p => {
                    mensaje += `🛒 ${p.nombre}\nCantidad: ${p.cantidad}\nPrecio: Q${p.precio}\n\n`;
                });
                mensaje += `📦 Subtotal: Q${subtotal}\n🚚 Envío: Q${costoEnvio}\n💰 Total: Q${total}\n📍 Dirección: ${direccionSeleccionada}`;
                const url = `https://wa.me/${numeroTelefono}?text=${encodeURIComponent(mensaje)}`;

                alert("✅ Pedido realizado con éxito. Serás dirigido a WhatsApp.");
                window.open(url, "_blank");

                carrito = [];
                localStorage.removeItem("carrito");
                mostrarCarrito();
                selectDireccion.value = "";
                shippingElement.textContent = "0.00";
                totalElement.textContent = "0.00";
            } else {
                alert("❌ Error al guardar el pedido: " + resultado.message);
            }
        } catch (error) {
            console.error("Error al enviar datos:", error);
            alert("❌ No se pudo conectar con el servidor.");
        }
    });

    mostrarCarrito();
});
