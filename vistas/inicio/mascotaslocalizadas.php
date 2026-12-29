<?php
$tieneSesion = !empty($_SESSION['id_usuario']);
$urlRegreso  = $tieneSesion ? '/RUPE2/index.php?c=perfilusuario&a=Inicio' : '/RUPE2/index.php';
$clasesMain  = $tieneSesion ? 'container py-5 mt-3' : 'container py-3 mt-2';
?>

<main class="<?= $clasesMain ?>">
    <section class="<?= $tieneSesion ? 'pt-3' : 'pt-1' ?>">
        <div class="py-2 px-3 mb-3 text-black rounded-3 shadow-sm" style="background-color: #75b0d7;">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-0">Mascotas Localizadas</h4>
                    <p class="mb-0 small">Consulta las mascotas reportadas como resguardadas por ciudadanos. Si reconoces a tu mascota, ingresa tu folio de extravío para ver los datos de contacto.</p>
                </div>
                <a href="<?= $urlRegreso ?>" class="btn btn-light btn-sm py-1 px-2 fw-bold" style="font-size: 0.8rem;">
                    <?= $tieneSesion ? 'Regresar a mi Perfil' : 'Regresar al Inicio' ?>
                </a>
            </div>
        </div>

        <?php if (empty($localizadas)): ?>
            <div class="alert alert-light border text-center p-5 shadow-sm rounded-3">
                <h4 class="text-muted mb-2">Aún no hay reportes de mascotas localizadas</h4>
                <p class="text-muted mb-0">Cuando algún ciudadano reporte una mascota vista o resguardada aparecerá aquí.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($localizadas as $item): ?>
                    <?php
                    $ruta = !empty($item['foto_avistamiento'])
                        ? $item['foto_avistamiento']
                        : (!empty($item['foto_reporte_padre']) ? $item['foto_reporte_padre'] : (!empty($item['foto_mascota']) ? $item['foto_mascota'] : '/RUPE2/assets/fotos/Mascota.jpg'));
                    $fotoMostrar = '/RUPE2/' . ltrim(str_replace(['/RUPE2/', '/RUPE/'], '/', $ruta), '/');
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                            <div class="position-relative">
                                <img src="<?= htmlspecialchars($fotoMostrar) ?>"
                                    onerror="this.onerror=null; this.src='/RUPE2/assets/fotos/Mascota.jpg';"
                                    class="card-img-top bg-light"
                                    alt="Mascota localizada"
                                    style="height: 240px; width: 100%; object-fit: cover; object-position: top;">

                                <span class="badge bg-primary position-absolute top-0 start-0 m-2 px-3 py-2 fs-6 shadow">
                                    LOCALIZADA
                                </span>

                                <?php if ($item['en_resguardo'] == 1): ?>
                                    <span class="badge bg-warning text-dark position-absolute bottom-0 end-0 m-2 px-2 py-1 shadow-sm">
                                        En resguardo ciudadano
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title fw-bold mb-1">
                                    <?= htmlspecialchars(!empty($item['nombre_mascota']) ? $item['nombre_mascota'] : 'Mascota Localizada') ?>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <?= htmlspecialchars(($item['nom_especie'] ?? '') . ' • ' . ($item['nom_raza'] ?? 'Raza no especificada')) ?>
                                </p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1"><strong>Color / Tamaño:</strong> <?= htmlspecialchars(($item['color'] ?? '-') . ' • ' . ($item['tamano'] ?? '-')) ?></li>
                                    <li class="mb-1"><strong>Fecha reporte:</strong> <?= date('d/m/Y', strtotime($item['fecha'])) ?></li>
                                </ul>
                            </div>

                            <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                                <button type="button"
                                    class="btn btn-outline-danger w-100 fw-bold"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalValidarFolio"
                                    onclick="prepararModalFolio(<?= $item['id_reporte'] ?>)">
                                    ¿Es tu mascota? Ingresa tu folio
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<!-- Modal para validar Folio -->
<div class="modal fade" id="modalValidarFolio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold">Validar Folio de Extravío</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-muted">
                    Por seguridad y privacidad, ingresa tu <strong>Folio de Reporte de Extravío</strong> (ej. <code>RUPE-0001</code> o <code>1</code>) para desbloquear el teléfono y ubicación exacta de la persona que reportó a la mascota.
                </p>

                <form id="formValidarFolio" onsubmit="consultarFolio(event)">
                    <input type="hidden" id="modal_id_avistamiento" name="id_avistamiento">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control form-control-lg" id="input_folio" name="folio" placeholder="Ej. RUPE-0001" required>
                        <button class="btn btn-danger fw-bold px-4" type="submit">Verificar</button>
                    </div>
                </form>

                <div id="alerta-folio-error" class="alert alert-warning small mb-0" style="display: none;"></div>

                <div id="resultado-contacto" class="bg-light border border-success rounded-3 p-3 mt-3" style="display: none;">
                    <h6 class="fw-bold border-bottom pb-2 mb-2" style="color: #0f4264;">¡Folio Verificado! Datos de Contacto:</h6>
                    <p class="mb-1 small"><strong>Estatus:</strong> <span id="res-resguardo" class="badge"></span></p>
                    <p class="mb-1 small" id="fila-res-nombre"><strong>Persona que reporta:</strong> <span id="res-nombre"></span></p>
                    <p class="mb-1 small" id="fila-res-telefono"><strong>Teléfono:</strong> <a id="res-telefono-link" href="#" class="fw-bold fs-6 text-decoration-none"><span id="res-telefono"></span></a></p>
                    <p class="mb-1 small"><strong>Ubicación exacta:</strong> <span id="res-calle"></span></p>
                    <p class="mb-0 small text-muted" id="res-comentarios"></p>
                    <hr class="my-2">
                    <div class="d-grid mt-2">
                        <button type="button" id="btn-confirmar-recuperacion" class="btn btn-sm fw-bold shadow-sm" style="background-color: #75b0d7;" onclick="marcarComoRecuperada()">
                            ¡Sí, es mi mascota! Confirmar que ya la recuperé
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación y Resultado de Recuperación -->
<div class="modal fade" id="modalConfirmarRecuperacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div id="headerModalRecuperacion" class="modal-header py-2 text-white" style="background-color: #387ba7 !important;">
                <h6 id="tituloModalRecuperacion" class="modal-title fw-bold mb-0">Confirmar recuperación</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center py-3 px-3">
                <p id="mensajeModalRecuperacion" class="small mb-0 text-dark">
                    ¿Confirmas que esta es tu mascota y ya la recuperaste? Esto cerrará tu reporte de extravío como localizado.
                </p>
            </div>
            <div id="footerModalRecuperacion" class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                <button type="button" id="btnCancelarRecuperacion" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btnEjecutarRecuperacion" class="btn btn-sm px-3 fw-bold text-dark" style="background-color: #75b0d7;" onclick="ejecutarRecuperacionMascota()">
                    Sí, ya la recuperé
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    function prepararModalFolio(idAvistamiento) {
        document.getElementById('modal_id_avistamiento').value = idAvistamiento;
        document.getElementById('input_folio').value = '';
        document.getElementById('alerta-folio-error').style.display = 'none';
        document.getElementById('resultado-contacto').style.display = 'none';
    }

    function consultarFolio(e) {
        e.preventDefault();
        const formData = new FormData(document.getElementById('formValidarFolio'));
        const alertaErr = document.getElementById('alerta-folio-error');
        const cajaRes = document.getElementById('resultado-contacto');

        alertaErr.style.display = 'none';
        cajaRes.style.display = 'none';

        fetch('/RUPE2/index.php?c=localizacion&a=verificarFolio', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(resp => {
                if (resp.ok && resp.datos) {
                    const d = resp.datos;
                    const resguardo = String(d.en_resguardo) === '1';

                    const badgeResg = document.getElementById('res-resguardo');
                    const filaNombre = document.getElementById('fila-res-nombre');
                    const filaTel = document.getElementById('fila-res-telefono');

                    if (resguardo) {
                        badgeResg.className = 'badge bg-success';
                        badgeResg.textContent = 'La tiene en su resguardo';

                        filaNombre.style.display = 'block';
                        document.getElementById('res-nombre').textContent = d.nombre_invitado || 'Ciudadano';

                        if (d.telefono_invitado) {
                            filaTel.style.display = 'block';
                            document.getElementById('res-telefono').textContent = d.telefono_invitado;
                            document.getElementById('res-telefono-link').href = 'tel:' + d.telefono_invitado;
                        } else {
                            filaTel.style.display = 'none';
                        }
                    } else {
                        badgeResg.className = 'badge bg-secondary';
                        badgeResg.textContent = 'Solo avistamiento en vía pública';

                        filaNombre.style.display = 'block';
                        document.getElementById('res-nombre').textContent = 'Ciudadano anónimo (Avistamiento)';
                        filaTel.style.display = 'none';
                    }

                    const zonaCompleta = [d.calle, d.nombre_colonia ? 'Col. ' + d.nombre_colonia : '', d.nombre_municipio].filter(Boolean).join(', ');
                    document.getElementById('res-calle').textContent = zonaCompleta || d.calle || 'No especificada';
                    document.getElementById('res-comentarios').textContent = d.comentarios ? 'Nota: ' + d.comentarios : '';

                    cajaRes.style.display = 'block';
                } else {
                    alertaErr.textContent = resp.mensaje || 'Folio no válido';
                    alertaErr.style.display = 'block';
                }
            })
            .catch(() => {
                alertaErr.textContent = 'Error de conexión al verificar el folio';
                alertaErr.style.display = 'block';
            });
    }

    function marcarComoRecuperada() {
        const modalFolioEl = document.getElementById('modalValidarFolio');
        if (modalFolioEl && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(modalFolioEl).hide();
        }

        const header = document.getElementById('headerModalRecuperacion');
        const titulo = document.getElementById('tituloModalRecuperacion');
        const mensaje = document.getElementById('mensajeModalRecuperacion');
        const btnCanc = document.getElementById('btnCancelarRecuperacion');
        const btnEjec = document.getElementById('btnEjecutarRecuperacion');

        header.className = 'modal-header py-2 bg-success text-white';
        titulo.textContent = 'Confirmar recuperación';
        mensaje.textContent = '¿Confirmas que esta es tu mascota y ya la recuperaste? Esto cierra tu reporte de extravío como localizado.';

        btnCanc.classList.remove('d-none');
        btnCanc.textContent = 'Cancelar';
        btnEjec.classList.remove('d-none');
        btnEjec.disabled = false;
        btnEjec.textContent = 'Sí, ya la recuperé';
        btnEjec.onclick = ejecutarRecuperacionMascota;

        const modalRecEl = document.getElementById('modalConfirmarRecuperacion');
        if (modalRecEl && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(modalRecEl).show();
        }
    }

    function ejecutarRecuperacionMascota() {
        const formData = new FormData(document.getElementById('formValidarFolio'));
        const header = document.getElementById('headerModalRecuperacion');
        const titulo = document.getElementById('tituloModalRecuperacion');
        const mensaje = document.getElementById('mensajeModalRecuperacion');
        const btnCanc = document.getElementById('btnCancelarRecuperacion');
        const btnEjec = document.getElementById('btnEjecutarRecuperacion');

        btnEjec.disabled = true;
        btnEjec.textContent = 'Actualizando...';

        fetch('/RUPE2/index.php?c=localizacion&a=confirmarRecuperacion', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(resp => {
                if (resp.ok) {
                    header.className = 'modal-header py-2 bg-success text-white';
                    titulo.textContent = '¡Mascota Recuperada!';
                    mensaje.textContent = resp.mensaje;

                    btnCanc.classList.add('d-none');
                    btnEjec.disabled = false;
                    btnEjec.textContent = 'Aceptar';
                    btnEjec.onclick = () => window.location.reload();
                } else {
                    header.className = 'modal-header py-2 bg-warning text-dark';
                    titulo.textContent = 'No se pudo completar';
                    mensaje.textContent = resp.mensaje || 'No se pudo completar la acción.';

                    btnCanc.classList.add('d-none');
                    btnEjec.disabled = false;
                    btnEjec.textContent = 'Cerrar';
                    btnEjec.onclick = () => {
                        const modalRecEl = document.getElementById('modalConfirmarRecuperacion');
                        if (modalRecEl) bootstrap.Modal.getOrCreateInstance(modalRecEl).hide();
                    };
                }
            })
            .catch(() => {
                header.className = 'modal-header py-2 bg-danger text-white';
                titulo.textContent = 'Error de conexión';
                mensaje.textContent = 'Error de conexión al confirmar la recuperación. Intenta nuevamente.';

                btnCanc.classList.add('d-none');
                btnEjec.disabled = false;
                btnEjec.textContent = 'Cerrar';
                btnEjec.onclick = () => {
                    const modalRecEl = document.getElementById('modalConfirmarRecuperacion');
                    if (modalRecEl) bootstrap.Modal.getOrCreateInstance(modalRecEl).hide();
                };
            });
    }
</script>
