// Script para hacer los artículos arrastrables al carrito

document.addEventListener("DOMContentLoaded", () => {
    const articulos = document.querySelectorAll(".articulo");
    const carrito = document.getElementById("articulos_carrito");

    articulos.forEach(articulo => {
        articulo.addEventListener("dragstart", e => {
            e.dataTransfer.setData("codigo", articulo.getAttribute("data-codigo"));
        });
    });

    carrito.addEventListener("dragover", e => {
        e.preventDefault(); // Necesario para permitir drop
    });

    carrito.addEventListener("drop", e => {
        e.preventDefault();
        const codigo = e.dataTransfer.getData("codigo");
        if (codigo) {
            // Redirigir con código del artículo para añadirlo al carrito
            window.location.href = `carrito.php?codigo_arrastrado=${codigo}`;
        }
    });
});


