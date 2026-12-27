<main class="container py-3 mt-2">
    <section class="pt-1">
        <div class="py-2 px-3 mb-3 text-black rounded-3 shadow-sm" style="background-color: #75b0d7;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h4 class="fw-bold mb-0" style="color: #0F4264;">Muro Ciudadano: Extravíos, Avistamientos y Localizadas</h4>
                    <p class="mb-0 small">Consulta los reportes ciudadanos sin cuenta. Si viste alguna mascota o eres su dueño y ya la recuperaste, interactúa directamente en su ficha.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="/RUPE/index.php?c=reporteinvitado&a=Inicio" class="btn btn-dark btn-sm py-1 px-2 fw-bold" style="font-size: 0.8rem;">
                        + Reportar Extravío
                    </a>
                    <a href="/RUPE/index.php" class="btn btn-light btn-sm py-1 px-2 fw-bold" style="font-size: 0.8rem;">
                        Regresar al Inicio
                    </a>
                </div>
            </div>
        </div>

        <?php if (empty($localizadas)): ?>
            <div class="alert alert-light border text-center p-5 shadow-sm rounded-3">
                <h4 class="text-muted mb-2">Aún no hay reportes ciudadanos registrados</h4>
                <p class="text-muted mb-0">Cuando algún ciudadano publique un reporte de extravío, avistamiento o resguardo aparecerá aquí.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($localizadas as $item): ?>
                    <?php
                    $ruta = !empty($item['foto_avistamiento'])
                        ? $item['foto_avistamiento']
                        : (!empty($item['foto_mascota']) ? $item['foto_mascota'] : '/RUPE/assets/fotos/Mascota.jpg');
                    $fotoMostrar = '/RUPE/' . ltrim(str_replace('/RUPE/', '/', $ruta), '/');

                    $esExtraviado = (($item['tipo_reporte'] ?? '') === 'extraviado');
                    $yaRecuperada = (($item['estado_padre'] ?? '') === 'recuperado') || (($item['estado_reporte'] ?? '') === 'recuperado');
                    $folioMostrar = "RUPE-" . str_pad($item['id_reporte'], 4, '0', STR_PAD_LEFT);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                            <div class="position-relative">
                                <img src="<?= htmlspecialchars($fotoMostrar) ?>"
                                    onerror="this.onerror=null; this.src='/RUPE/assets/fotos/Mascota.jpg';"
                                    class="card-img-top bg-light"
                                    alt="Mascota"
                                    style="height: 240px; width: 100%; object-fit: cover; object-position: top;">

                                <?php if ($yaRecuperada): ?>
                                    <span class="badge bg-success position-absolute top-0 start-0 m-2 px-3 py-2 fs-6 shadow">
                                        RECUPERADA POR SU DUEÑO
                                    </span>
                                <?php elseif ($esExtraviado): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2 px-3 py-2 fs-6 shadow">
                                        EXTRAVIADA • <?= htmlspecialchars($folioMostrar) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-2 px-3 py-2 fs-6 shadow">
                                        AVISTAMIENTO / LOCALIZADA
                                    </span>
                                    <?php if ((int)($item['en_resguardo'] ?? 0) === 1): ?>
                                        <span class="badge bg-warning text-dark position-absolute bottom-0 end-0 m-2 px-2 py-1 shadow-sm">
                                            En resguardo ciudadano
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title fw-bold mb-1">
                                    <?= htmlspecialchars(!empty($item['nombre_mascota']) ? $item['nombre_mascota'] : 'Mascota Reportada') ?>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <?= htmlspecialchars(($item['nom_especie'] ?? '') . ' • ' . ($item['nom_raza'] ?? 'Raza no especificada')) ?>
                                </p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1"><strong>Color / Tamaño:</strong> <?= htmlspecialchars(ucfirst($item['color'] ?? '-') . ' • ' . ucfirst($item['tamano'] ?? '-')) ?></li>
                                    <?php if (!empty($item['nombre_colonia']) || !empty($item['nombre_municipio'])): ?>
                                        <li class="mb-1"><strong>Zona:</strong> <?= htmlspecialchars(trim(($item['nombre_colonia'] ?? '') . ', ' . ($item['nombre_municipio'] ?? ''), ', ')) ?></li>
                                    <?php endif; ?>
                                    <?php if ($esExtraviado && !empty($item['sena_particular'])): ?>
                                        <li class="mb-1"><strong>Señas:</strong> <?= htmlspecialchars($item['sena_particular']) ?></li>
                                    <?php endif; ?>
                                    <li class="mb-1"><strong>Fecha reporte:</strong> <?= date('d/m/Y', strtotime($item['fecha'])) ?></li>
                                </ul>
                            </div>

                            <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                                <?php if ($yaRecuperada): ?>
                                    <div class="alert alert-success py-2 px-3 mb-0 text-center small fw-bold">
                                        ¡Esta mascota ya regresó felizmente con su familia!
                                    </div>
                                <?php elseif ($esExtraviado): ?>
                                    <div class="d-grid gap-2">
                                        <a href="/RUPE/index.php?c=localizacion&a=Inicio&folio=<?= (int)$item['id_reporte'] ?>"
                                            class="btn btn-primary btn-sm fw-bold">
                                            ¿La viste o la tienes? Reportar ubicación
                                        </a>
                                        <button type="button"
                                            class="btn btn-outline-success btn-sm fw-bold"
                                            onclick="abrirConfirmacionDirecta(<?= (int)$item['id_reporte'] ?>)">
                                            Soy su dueño • Ya la recuperé
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <button type="button"
                                        class="btn btn-outline-danger w-100 btn-sm fw-bold"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalValidarFolio"
                                        onclick="prepararModalFolio(<?= (int)$item['id_reporte'] ?>)">
                                        ¿Es tu mascota? Ingresa tu folio
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<!-- Modal para validar Folio en tarjeta de avistamiento -->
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

<!-- Modal de Confirmación y Resultado de Recuperación (desde tarjeta de avistamiento) -->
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

<!-- Modal de Confirmación Directa (desde tarjeta de extravío) -->
<div class="modal fade" id="modalConfirmarRecuperacionDirecta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2 text-white" style="background-color: #387ba7 !important;">
                <h6 class="modal-title fw-bold mb-0">Confirmar recuperación</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body py-3 px-3">
                <input type="hidden" id="directa_id_reporte">
                <p class="small text-dark mb-2">
                    Ingresa el número de folio secreto de tu reporte para marcar a tu mascota como <strong>Recuperada</strong>:
                </p>
                <input type="text" class="form-control form-control-sm mb-2" id="directa_folio_input" placeholder="Ej. RUPE-0001">
                <div id="directa_error_msg" class="text-danger small" style="display: none;"></div>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-sm px-3 fw-bold text-dark" style="background-color: #75b0d7;" onclick="ejecutarRecuperacionDirecta()">
                    Confirmar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function abrirConfirmacionDirecta(idReporte) {
        document.getElementById('directa_id_reporte').value = idReporte;
        document.getElementById('directa_folio_input').value = '';
        const err = document.getElementById('directa_error_msg');
        err.textContent = '';
        err.style.display = 'none';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalConfirmarRecuperacionDirecta')).show();
    }

    function ejecutarRecuperacionDirecta() {
        const idReporte = document.getElementById('directa_id_reporte').value;
        const folio = document.getElementById('directa_folio_input').value.trim();
        const err = document.getElementById('directa_error_msg');

        if (!folio) {
            err.textContent = 'Ingresa tu folio de reporte.';
            err.style.display = 'block';
            return;
        }

        const soloDigitos = parseInt(folio.replace(/\D/g, ''), 10);
        if (soloDigitos !== parseInt(idReporte, 10)) {
            err.textContent = 'El folio ingresado no coincide con esta ficha.';
            err.style.display = 'block';
            return;
        }

        const formData = new FormData();
        formData.append('id_avistamiento', idReporte);
        formData.append('folio', folio);

        fetch('/RUPE/index.php?c=localizacion&a=confirmarRecuperacion', {
                method: 'POST',
                body: formData
            })
            .then(function(res) {
                return res.json();
            })
            .then(function(data) {
                if (data.ok) {
                    window.location.reload();
                } else {
                    err.textContent = data.mensaje || 'No se pudo confirmar la recuperación.';
                    err.style.display = 'block';
                }
            });
    }
</script>