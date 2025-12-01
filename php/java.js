const header = document.querySelector('header'); // mucho pd

// Evitar errores si el header no existe y usar window.scrollY en lugar de "this.window"
window.addEventListener('scroll', () => {
    header?.classList.toggle('sticky', window.scrollY > 20);
});

function mostrarAlerta() {
    alert('Compra exitosa! Gracias por tu compra.');
}

// Buscar el botón y, si existe, agregar el listener; si no, mostrar aviso en consola.
const accion = document.getElementById('accion');
if (accion) {
    accion.addEventListener('click', mostrarAlerta);
} else {
    // Si se planea usar varios botones "Comprar", usar querySelectorAll en su lugar
    console.warn('Botón #accion no encontrado — revisa que el id sea correcto en el HTML.');
}