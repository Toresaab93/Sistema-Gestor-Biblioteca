function abrirModal() {
    const modal = document.getElementById("modalAgregar");
    if (modal) modal.style.display = "block";
}

function cerrarModal() {
    const modal = document.getElementById("modalAgregar");
    if (modal) modal.style.display = "none";
}

window.onclick = function(event) {
    const modal = document.getElementById("modalAgregar");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}