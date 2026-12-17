<footer class="text-muted py-4 border-top bg-light mt-auto">
  <div class="container">
    <p class="float-end mb-1">
      <a href="#" class="text-decoration-none" style="color: #0f4264;">⬆️ Volver arriba</a>
    </p>
    <p class="mb-1 fw-bold">RUPE &copy; Registro Único de Perros Extraviados</p>
    <p class="mb-0 text-secondary">Ciudad de México</p>
  </div>
</footer>

<!-- Script de Bootstrap permite la apertura de menús desplegables -->
<script src="/RUPE/assets/js/bootstrap.bundle.min.js"></script>

<?php if (!empty($_SESSION['aviso_modal'])): 
    $aviso = $_SESSION['aviso_modal'];
    unset($_SESSION['aviso_modal']);
    $bgHeader = ($aviso['tipo'] === 'success') ? '#387BA7' : '#d97706';
?>
<div class="modal fade" id="modalAvisoSistema" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background-color: #387ba7">
        <h6 class="modal-title fw-bold"><?= htmlspecialchars($aviso['titulo']) ?></h6>
        <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center py-3 px-3">
        <p class="fs-6 mb-0 text-dark"><?= htmlspecialchars($aviso['mensaje']) ?></p>
      </div>
      <div class="modal-footer justify-content-center border-0 pt-0 pb-3">
        <button type="button" class="btn btn-sm px-4 fw-bold text-white" style="background-color: #387BA7;" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const modalEl = document.getElementById('modalAvisoSistema');
    if (modalEl && typeof bootstrap !== 'undefined') {
      new bootstrap.Modal(modalEl).show();
    }
  });
</script>
<?php endif; ?>

<!--<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Selecciona todos los inputs de texto y textareas (excluyendo correos, contraseñas, CURP y códigos)
        const camposTexto = document.querySelectorAll(
            'input[type="text"]:not([name="curp"]):not([name="numint"]):not([name="numext"]):not([name="codigo_postal"]), textarea:not([name="sena_particular"]):not([name="comentarios"])
            );

        camposTexto.forEach(campo => {
            campo.addEventListener("blur", function () {
                if (this.value.trim() !== "") {
                    // Convierte cada palabra a Inicial Mayúscula y el resto en minúscula (respetando acentos y ñ)
                    this.value = this.value
                        .trim()
                        .toLocaleLowerCase('es-MX')
                        .replace(/(^|\s)([a-záéíóúüñ])/g, function (match, espacio, letra) {
                            return espacio + letra.toLocaleUpperCase('es-MX');
                        });
                }
            });
        });
    });
</script>-->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selector = 'input[type="text"]:not([name="curp"]):not([name="numint"]):not([name="numext"]):not([name="codigo_postal"]), textarea:not([name="sena_particular"]):not([name="comentarios"])';
        const camposTexto = document.querySelectorAll(selector);

        camposTexto.forEach(campo => {
            campo.addEventListener("blur", function () {
                if (this.value.trim() !== "") {
                    this.value = this.value
                        .trim()
                        .toLocaleLowerCase('es-MX')
                        .replace(/(^|\s)([a-záéíóúüñ])/g, function (match, espacio, letra) {
                            return espacio + letra.toLocaleUpperCase('es-MX');
                        });
                }
            });
        });
    });
</script>
</body>
</html>