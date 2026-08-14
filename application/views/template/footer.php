</div>
</div>
</div>

<script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/sb-admin-2.min.js'); ?>"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript">
function stockflowVolver() {
    window.location.href = "<?= site_url('dashboard'); ?>";
}

// Abre una confirmacion visual reutilizable para acciones delicadas.
function stockflowConfirmar(mensaje, callback) {
    var modal = $('#stockflowConfirmModal');
    modal.find('.stockflow-confirm-message').text(mensaje || 'Confirmar accion?');
    modal.find('.stockflow-confirm-ok').off('click').on('click', function () {
        modal.modal('hide');
        callback();
    });
    modal.modal('show');
}

// Convierte enlaces con data-confirm en confirmaciones bonitas del sistema.
$(document).on('click', '[data-confirm]', function (e) {
    if (this.tagName === 'FORM') {
        return;
    }

    e.preventDefault();
    var elemento = this;
    stockflowConfirmar(elemento.getAttribute('data-confirm'), function () {
        window.location.href = elemento.href;
    });
});

// Permite usar la misma confirmacion en formularios como abrir/cerrar caja.
$(document).on('submit', 'form[data-confirm]', function (e) {
    e.preventDefault();
    var form = this;
    stockflowConfirmar(form.getAttribute('data-confirm'), function () {
        form.submit();
    });
});

$(document).ready(function(){
    $('.datatable').DataTable({
        "language": {
            "lengthMenu": "Mostrar _MENU_ registros por pagina",
            "zeroRecords": "No se encontraron resultados en su busqueda",
            "searchPlaceholder": "Buscar registros",
            "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "infoEmpty": "No existen registros",
            "infoFiltered": "(filtrado de un total de _MAX_ registros)",
            "search": "Buscar:",
            "paginate": {
                "first": "Primero",
                "last": "Ultimo",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        }
    });

    $('[data-toggle="tooltip"]').tooltip();
});
</script>

<div class="modal fade" id="stockflowConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Confirmar accion</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p class="stockflow-confirm-message mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary stockflow-confirm-ok">Continuar</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('template/url_oculta'); ?>
</body>
</html>
