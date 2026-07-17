/* assets/app.js
   JS mínimo: búsqueda en vivo sobre tarjetas/filas y confirmación al eliminar. */

// --- Búsqueda en vivo ---
// Cualquier input con [data-buscar="#contenedor"] filtra los hijos
// que tengan el atributo [data-texto].
document.querySelectorAll('input[data-buscar]').forEach(function (input) {
    var cont = document.querySelector(input.getAttribute('data-buscar'));
    if (!cont) return;
    var items = cont.querySelectorAll('[data-texto]');
    var contador = document.querySelector(input.getAttribute('data-contador') || '_none_');

    input.addEventListener('input', function () {
        var q = input.value.toLowerCase().trim();
        var visibles = 0;
        items.forEach(function (el) {
            var ok = el.getAttribute('data-texto').toLowerCase().indexOf(q) !== -1;
            el.style.display = ok ? '' : 'none';
            if (ok) visibles++;
        });
        if (contador) {
            contador.textContent = q ? (visibles + ' resultado(s)') : '';
        }
    });
});

// --- Confirmación al eliminar ---
document.querySelectorAll('form[data-confirmar]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
        if (!confirm(form.getAttribute('data-confirmar'))) {
            ev.preventDefault();
        }
    });
});

// --- Menú lateral en móvil (solo presentación, no afecta datos) ---
(function () {
    var toggle  = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    if (!toggle || !sidebar || !overlay) return;

    function cerrar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        toggle.setAttribute('aria-expanded', 'false');
    }
    function alternar() {
        var abierto = sidebar.classList.toggle('open');
        overlay.classList.toggle('show', abierto);
        toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false');
    }

    toggle.addEventListener('click', alternar);
    overlay.addEventListener('click', cerrar);
    sidebar.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', cerrar);
    });
})();
