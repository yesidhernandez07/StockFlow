<script>
(function () {
    var urlBase = <?php echo json_encode(base_url()); ?>;
    var claveRuta = 'stockflow_ruta_real';
    var urlActual = window.location.href;
    var pathBase = new URL(urlBase).pathname;
    var guardarRutaActiva = <?php echo !isset($guardar_ruta) || $guardar_ruta ? 'true' : 'false'; ?>;

    function guardarRuta(ruta) {
        window.sessionStorage.setItem(claveRuta, ruta);
        document.cookie = claveRuta + '=' + encodeURIComponent(ruta) + '; path=' + pathBase + '; SameSite=Lax';
    }

    function borrarRuta() {
        window.sessionStorage.removeItem(claveRuta);
        document.cookie = claveRuta + '=; Max-Age=0; path=' + pathBase + '; SameSite=Lax';
    }

    document.addEventListener('click', function (e) {
        var enlace = e.target.closest ? e.target.closest('a[href]') : null;

        if (!enlace) {
            return;
        }

        var destino = enlace.href.split('#')[0];

        if (destino === urlBase) {
            borrarRuta();
        }
    });

    if (urlActual === urlBase) {
        var rutaGuardada = window.sessionStorage.getItem(claveRuta);

        if (guardarRutaActiva && rutaGuardada && rutaGuardada !== pathBase) {
            window.location.replace(rutaGuardada);
        }

        return;
    }

    if (guardarRutaActiva) {
        guardarRuta(window.location.pathname + window.location.search + window.location.hash);
    }

    if (window.history && window.history.replaceState) {
        window.history.replaceState({}, document.title, urlBase);
    }
})();
</script>
