document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const btnOpen = document.getElementById('btn-toggle-menu');
    const btnClose = document.getElementById('btn-close-menu');
    const btnIncidente = document.getElementById('btn-reportar-incidente');
    const modalIncidente = document.getElementById('modal-incidente');

    if (btnOpen && sidebar) {
        btnOpen.addEventListener('click', () => sidebar.classList.add('open'));
    }
    if (btnClose && sidebar) {
        btnClose.addEventListener('click', () => sidebar.classList.remove('open'));
    }
    if (btnIncidente && modalIncidente) {
        btnIncidente.addEventListener('click', () => modalIncidente.classList.remove('hidden'));
    }

    // Buscador de tablas: <input id="buscar-tabla" data-tabla="id-de-la-tabla">
    const buscador = document.getElementById('buscar-tabla');
    if (buscador) {
        const tabla = document.getElementById(buscador.dataset.tabla);
        buscador.addEventListener('input', () => {
            const texto = buscador.value.toLowerCase();
            tabla.querySelectorAll('tbody tr').forEach(fila => {
                fila.style.display = fila.textContent.toLowerCase().includes(texto) ? '' : 'none';
            });
        });
    }
});

function abrirModal(idModal) {
    const modal = document.getElementById(idModal);
    if (modal) modal.classList.remove('hidden');
}

function cerrarModal(idModal) {
    const modal = document.getElementById(idModal);
    if (modal) modal.classList.add('hidden');
}

// Abre el popup de incidentes con el nombre ya escrito (usado en maquinas.php)
function abrirIncidenteCon(nombre) {
    const campo = document.querySelector('#modal-incidente input[name="nombre_incidente"]');
    if (campo) campo.value = nombre;
    abrirModal('modal-incidente');
}
