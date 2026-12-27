<main class="container py-5 mt-3">
    <section class="pt-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <div>
                <h2 class="fw-bold mb-0">Mis Reportes y Seguimiento</h2>
                <p class="text-muted mb-0">Administra tus reportes de extravío, descarga su ficha de búsqueda, modifica el reporte o actualiza su estado a localizado.</p>
            </div>
            <div class="mt-2 mt-md-0">
                <a href="/RUPE/controladores/usuarios/reportesusu.php" class="btn fw-bold shadow-sm me-2" style="background-color: #75b0d7;">
                    + Nuevo Reporte
                </a>
                <a href="/RUPE/index.php?c=perfilusuario&a=Inicio" class="btn btn-outline-secondary fw-bold">
                    Regresar
                </a>
            </div>
        </div>

        <?php if (empty($misReportes)): ?>
            <div class="alert alert-light border text-center p-5 shadow-sm rounded-3">
                <h4 class="text-muted mb-3">Aún no has generado ningún reporte de extravío</h4>
                <a href="/RUPE/controladores/usuarios/reportesusu.php" class="btn btn-danger px-4 fw-bold">Generar mi primer reporte</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($misReportes as $r): ?>
                    <?php
                    $folio = "RUPE-" . str_pad($r['id_reporte'], 4, '0', STR_PAD_LEFT);
                    $foto = !empty($r['foto']) ? $r['foto'] : (!empty($r['foto_mascota']) ? $r['foto_mascota'] : '/RUPE/assets/fotos/Mascota.jpg');
                    $esLocalizado = ((int)($r['estatus'] ?? 1) === 0);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">

                            <!-- Contenedor de imagen con cinta de Folio y Estado -->
                            <div class="position-relative bg-light d-flex aling-items-center justify-content-center" style="height: 290px;">
                                <img src="<?= htmlspecialchars($foto) ?>"
                                    onerror="this.onerror=null; this.src='/RUPE/assets/fotos/Mascota.jpg';"
                                    class="w-100 h-100 p2"
                                    alt="<?= htmlspecialchars($r['nombre_mascota'] ?? 'Mascota') ?>"
                                    style="object-fit: contain;">
                                <span class="badge bg-dark position-absolute top-0 start-0 m-2 px-3 py-2 fs-6 shadow-sm">
                                    <?= $folio ?>
                                </span>
                                <?php if ($esLocalizado): ?>
                                    <span class="badge bg-success position-absolute top-0 end-0 m-2 px-3 py-2 shadow-sm">
                                        RECUPERADO
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2 px-3 py-2 shadow-sm">
                                        EXTRAVIADO
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title fw-bold mb-1">
                                    <?= htmlspecialchars(!empty($r['nombre_mascota']) ? $r['nombre_mascota'] : 'Sin nombre'); ?>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <?= htmlspecialchars(($r['nom_especie'] ?? '') . ' • ' . ($r['nom_raza'] ?? 'Raza no especificada')); ?>
                                </p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1"><strong>Fecha / Hora:</strong> <?= date('d/m/Y', strtotime($r['fecha'])) ?> a las <?= substr($r['hora'], 0, 5) ?> hrs</li>
                                    <li class="mb-1"><strong>Lugar:</strong> <?= htmlspecialchars(trim(($r['calle'] ?? '') . ', Col. ' . ($r['nombre_colonia'] ?? '') . ', ' . ($r['nombre_municipio'] ?? ''))) ?></li>
                                    <?php if (!empty($r['comentarios'])): ?>
                                        <li class="text-truncate mt-1" title="<?= htmlspecialchars($r['comentarios']) ?>">
                                            <strong>Comentarios:</strong> <?= htmlspecialchars($r['comentarios']) ?>
                                        </li>
                                    <?php endif; ?>
                                </ul>

                                <!-- Avisos recibidos por escaneo del Código QR -->
                                <?php if (!empty($r['avisos'])): ?>
                                    <div class="mt-3 pt-2 border-top">
                                        <span class="badge bg-info text-dark mb-2">
                                            <?= count($r['avisos']) ?> <?= count($r['avisos']) === 1 ? 'Aviso recibido' : 'Avisos recibidos' ?>
                                        </span>
                                        <div class="accordion accordion-flush border rounded" id="acc-<?= $r['id_reporte'] ?>">
                                            <?php foreach ($r['avisos'] as $av): ?>
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button collapsed py-2 px-2 small fw-bold" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#aviso-<?= $av['id_reporte'] ?>">
                                                            <?php if ($av['en_resguardo'] == 1): ?>
                                                                <span class="badge bg-success me-1">EN RESGUARDO</span>
                                                                <?= htmlspecialchars($av['nombre_invitado'] ?? 'Ciudadano') ?>
                                                            <?php else: ?>
                                                                <span class="badge bg-secondary me-1">AVISTAMIENTO</span>
                                                                Ciudadano anónimo
                                                            <?php endif; ?>

                                                        </button>
                                                    </h2>
                                                    <div id="aviso-<?= $av['id_reporte'] ?>" class="accordion-collapse collapse" data-bs-parent="#acc-<?= $r['id_reporte'] ?>">
                                                        <div class="accordion-body p-2 small bg-light">
                                                            <?php if ($av['en_resguardo'] == 1 && !empty($av['telefono_invitado'])) : ?>
                                                                <div class="mb-1"><strong>Teléfono:</strong> <a href="tel:<?= htmlspecialchars($av['telefono_invitado']) ?>"><?= htmlspecialchars($av['telefono_invitado']) ?></a></div>
                                                            <?php endif; ?>
                                                            <div class="mb-1"><strong>Ubicación:</strong> <?= htmlspecialchars($av['calle']) ?></div>
                                                            <div class="mb-1"><strong>Fecha/Hora:</strong> <?= date('d/m/Y', strtotime($av['fecha'])) ?> <?= substr($av['hora'], 0, 5) ?></div>
                                                            <?php if (!empty($av['comentarios'])): ?>
                                                                <div class="mb-1"><strong>Nota:</strong> <?= htmlspecialchars($av['comentarios']) ?></div>
                                                            <?php endif; ?>
                                                            <?php if (!empty($av['foto'])): ?>
                                                                <?php $rutaFotoAviso = '/' . ltrim(str_replace('/RUPE/', '/', $av['foto']), '/'); ?>
                                                                <button type="button"
                                                                    class="btn btn-outline-dark btn-sm mt-1 w-100 fw-semibold"
                                                                    onclick="verFotoAvisoModal('<?= htmlspecialchars($rutaFotoAviso, ENT_QUOTES) ?>')">
                                                                    <i class="bi bi-image me-1"></i> Ver foto enviada
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                                <!-- Fila 1: Ver Ficha PDF + Mascota recuperada + cambiar Estado -->
                                <div class="d-flex gap-2 mb-2">
                                    <?php if (!$esLocalizado): ?>
                                        <a href="/RUPE/controladores/usuarios/reportesusu.php?accion=cartel&folio=<?= $r['id_reporte'] ?>"
                                            class="btn btn-dark btn-sm w-50 fw-bold">
                                            Ver Ficha-QR
                                        </a>
                                        <a href="/RUPE/controladores/usuarios/reportesusu.php?accion=estado&estado=recuperado&id=<?= $r['id_reporte'] ?>"
                                            onclick="return confirmarAccionReporte(this);"
                                            data-titulo="Confirmar recuperación"
                                            data-mensaje="¿Confirma que ya localizó y recuperó a su mascota? Se cerrará la búsqueda activa"
                                            data-color="bg-success"
                                            data-btn-clase="btn-success"
                                            class="btn btn-success btn-sm w-50 fw-bold">
                                            Mascota Recuperada
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-secondary btn-sm w-50 fw-bold" disabled>
                                            Ficha desactivada</button>

                                        <a href="/RUPE/controladores/usuarios/reportesusu.php?accion=estado&estado=activo&id=<?= $r['id_reporte'] ?>"
                                            onclick="return confirmarAccionReporte(this);"
                                            data-titulo="Reactivar reporte"
                                            data-mensaje="¿Reactivar el reporte como Extraviado? Úsalo si por error marcaste Mascota Localizada"
                                            data-color="bg-warning text-dark"
                                            data-btn-clase="btn-warning"
                                            class="btn btn-outline-warning text-dark btn-sm w-50 fw-bold btn-accion-reporte">
                                            Reactivar
                                        </a>
                                    <?php endif; ?>
                                </div>

                                <!-- fila 2: Editar y Eliminar -->
                                <div class="d-flex gap-2">
                                    <?php if (!$esLocalizado): ?>
                                        <a href="/RUPE/controladores/usuarios/reportesusu.php?id=<?= $r['id_reporte'] ?>"
                                            class="btn btn-outline-primary btn-sm w-50 fw-bold">
                                            Editar
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-outline-secondary btn-sm w-50 fs-bold" disabled>
                                            Editar
                                        </button>
                                    <?php endif; ?>
                                    <a href="/RUPE/controladores/usuarios/reportesusu.php?accion=eliminar&id=<?= $r['id_reporte'] ?>"
                                        onclick="return confirmarAccionReporte(this);"
                                        data-titulo="Eliminar reporte"
                                        data-mensaje="¿Seguro de eliminar el reporte?"
                                        data-color="bg-danger"
                                        data-btn-clase="btn-danger"
                                        class="btn btn-outline-danger btn-sm w-50 fw-bold btn-accion-reporte">
                                        Eliminar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<!-- Modal para Acciones en Mis Reportes -->
<div class="modal fade" id="modalConfirmarAccionReporte" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div id="headerModalReporte" class="modal-header py-2 text-white bg-danger">
                <h6 id="tituloModalReporte" class="modal-title fw-bold mb-0">Confirmar acción</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center py-3 px-3">
                <p id="mensajeModalReporte" class="fs-6 mb-0 text-dark">¿Deseas continuar?</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarAccionReporte" class="btn btn-danger btn-sm px-3 fw-bold">
                    Sí, continuar
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Modal para visualizar la foto enviada en el aviso -->
<div class="modal fade" id="modalVerFotoAviso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold mb-0">Fotografía de Evidencia</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center bg-black p-2">
                <img id="img-modal-aviso"
                     src=""
                     onerror="this.onerror=null; this.src='/assets/fotos/Mascota.jpg';"
                     alt="Fotografía enviada"
                     class="img-fluid rounded"
                     style="max-height: 75vh; object-fit: contain;">
            </div>
            <div class="modal-footer py-2 justify-content-center">
                <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Salir / Cerrar foto
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmarAccionReporte(enlace) {
        const url = enlace.getAttribute('href');
        const textoTitulo = enlace.getAttribute('data-titulo') || 'Confirmar acción';
        const textoMsg = enlace.getAttribute('data-mensaje') || '¿Deseas continuar?';
        const colorHeader = enlace.getAttribute('data-color') || 'bg-danger';
        const claseBoton = enlace.getAttribute('data-btn-clase') || 'btn-danger';

        const modalEl = document.getElementById('modalConfirmarAccionReporte');

        if (modalEl && window.bootstrap && window.bootstrap.Modal) {
            const header = document.getElementById('headerModalReporte');
            const titulo = document.getElementById('tituloModalReporte');
            const mensaje = document.getElementById('mensajeModalReporte');
            const btnSi = document.getElementById('btnConfirmarAccionReporte');

            if (header) {
                header.className = 'modal-header py-2 ' + (colorHeader.includes('text-dark') ? colorHeader : 'text-white ' + colorHeader);
            }
            if (titulo) titulo.textContent = textoTitulo;
            if (mensaje) mensaje.textContent = textoMsg;
            if (btnSi) {
                btnSi.href = url;
                btnSi.className = 'btn btn-sm px-3 fw-bold ' + claseBoton;
            }

            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            return false;
        }

        return window.confirm(textoTitulo + '\n\n' + textoMsg);
    }
    function verFotoAvisoModal(rutaFoto) {
    const imgModal = document.getElementById('img-modal-aviso');
    const modalEl  = document.getElementById('modalVerFotoAviso');
    if (!imgModal || !modalEl) return;

    imgModal.src = rutaFoto;
    if (typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
}

</script>