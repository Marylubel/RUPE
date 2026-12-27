<?php
$folioFormateado = "RUPE-" . str_pad($reporte['id_reporte'], 4, '0', STR_PAD_LEFT);
$rutaWebFoto     = !empty($reporte['foto']) ? $reporte['foto'] : (!empty($reporte['foto_mascota']) ? $reporte['foto_mascota'] : '/RUPE/assets/fotos/Mascota.jpg');
$rutaWebQR       = !empty($reporte['codigo_qr']) ? $reporte['codigo_qr'] : '';
$fechaHora       = date('d/m/Y', strtotime($reporte['fecha'])) . ' a las ' . substr($reporte['hora'], 0, 5) . ' hrs.';
$lugar           = trim(($reporte['calle'] ?? '') . ' ' . (!empty($reporte['entre_calle']) ? '(Entre ' . $reporte['entre_calle'] . ' y ' . $reporte['y_calle'] . ')' : ''))
    . ', Col. ' . ($reporte['nombre_colonia'] ?? '')
    . ', ' . ($reporte['nombre_municipio'] ?? '')
    . ', ' . ($reporte['nombre_estado'] ?? '');
?>

<style>
    @media print {
        @page {
            size: letter portrait;
            margin: 0;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            padding: 0.35in !important;
        }

        /* Oculta barra de navegación, encabezados del sitio, pie de página y avisos */
        header,
        nav,
        footer,
        .navbar,
        .d-print-none {
            display: none !important;
        }

        main.container,
        main.container>.col-lg-8 {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        #cartelImprimible {
            margin: 0 !important;
            padding: 16px !important;
            box-shadow: none !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        #cartelImprimible .col-foto-cartel {
            width: 48% !important;
            flex: 0 0 48% !important;
            max-width: 48% !important;
        }

        #cartelImprimible .col-datos-cartel {
            width: 52% !important;
            flex: 0 0 52% !important;
            max-width: 52% !important;
        }

        #cartelImprimible .foto-cartel-print {
            max-height: 265px !important;
            width: 100% !important;
        }
    }
</style>


<main class="container py-4 mt-2">
    <div class="col-lg-8 mx-auto">

        <!-- Aviso de folio para ciudadano sin cuenta (oculto al imprimir) -->
        <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4 d-print-none">
            <div class="d-flex align-items-start gap-2">
                <span class="fs-4">📌</span>
                <div>
                    <h6 class="fw-bold mb-1 text-dark">¡Guarda tu número de folio: <span class="badge bg-danger fs-6"><?= htmlspecialchars($folioFormateado) ?></span>!</h6>
                    <p class="small mb-0 text-dark">
                        Como realizaste este reporte sin cuenta, necesitarás el número de folio <strong>#<?= (int)$reporte['id_reporte'] ?></strong> para confirmar cuando recuperes a tu mascota en la sección de <em>Mascotas Localizadas</em>.
                    </p>
                </div>
            </div>
        </div>

        <!-- Botones de acción (ocultos al imprimir) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 d-print-none">
            <a href="/RUPE/index.php" class="btn btn-outline-secondary btn-sm fw-bold">
                ← Volver al Inicio
            </a>
            <div class="d-flex flex-wrap gap-2">
                <a href="/RUPE/index.php?c=localizados&a=Inicio" class="btn btn-sm fw-bold" style="background-color: #75B0D7;">
                    Ver Reporte Publicado
                </a>
                <div class="d-flex gap-2">
                    <a href="/RUPE/controladores/reporteinvitado.php?a=pdf&folio=<?= (int)$reporte['id_reporte'] ?>" class="btn btn-danger btn-sm fw-bold shadow-sm">
                        Descargar Cartel en PDF
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-sm fw-bold text-dark shadow-sm" style="background-color: #75B0D7;">
                        Imprimir Cartel
                    </button>
                </div>
            </div>

            <!-- Vista previa del Cartel (único elemento visible al imprimir) -->
            <div id="cartelImprimible" class="card shadow-sm rounded-3 p-3 p-md-4 mb-5" style="border: 4px solid #dc3545;">
                <div class="text-center text-white rounded-2 py-3 px-2 mb-4" style="background-color: #dc3545;">
                    <h1 class="display-5 fw-bold mb-0" style="letter-spacing: 3px;">¡SE BUSCA!</h1>
                    <p class="fw-bold mb-0 small">MASCOTA EXTRAVIADA • FOLIO: <?= htmlspecialchars($folioFormateado) ?></p>
                </div>

                <div class="row g-4 align-items-start mb-3">
                    <!-- Columna 1: Fotografía de la mascota -->
                    <div class="col-md-6 col-foto-cartel text-center">
                        <img src="<?= htmlspecialchars($rutaWebFoto) ?>"
                            onerror="this.onerror=null; this.src='/RUPE/assets/fotos/Mascota.jpg';"
                            alt="<?= htmlspecialchars($reporte['nombre_mascota'] ?? 'Mascota') ?>"
                            class="img-fluid rounded-2 border border-2 border-dark shadow-sm foto-cartel-print"
                            style="width: 100%; max-height: 290px; object-fit: cover;">
                    </div>

                    <!-- Columna 2: Información de la mascota -->
                    <div class="col-md-6 col-datos-cartel">
                        <h2 class="fw-bold text-danger text-uppercase border-bottom pb-2 mb-3">
                            <?= htmlspecialchars($reporte['nombre_mascota'] ?: 'Sin Nombre') ?>
                        </h2>
                        <p class="mb-2 small"><strong>Especie / Raza:</strong><br><?= htmlspecialchars(($reporte['nom_especie'] ?? '') . ' - ' . ($reporte['nom_raza'] ?? 'No especificada')) ?></p>
                        <p class="mb-2 small"><strong>Sexo / Edad:</strong> <?= htmlspecialchars(($reporte['sexos'] ?? '-') . ' • ' . (($reporte['edad'] !== null && $reporte['edad'] !== '') ? $reporte['edad'] . ' años' : 'No especificada')) ?></p>
                        <p class="mb-2 small"><strong>Color:</strong> <?= htmlspecialchars(ucfirst($reporte['color'] ?? 'No especificado')) ?></p>
                        <p class="mb-2 small"><strong>Tamaño:</strong> <?= htmlspecialchars(ucfirst($reporte['tamano'] ?? 'No especificado')) ?></p>

                        <div class="bg-light border rounded-2 p-2 mt-3 small">
                            <strong>Señas particulares:</strong><br>
                            <?= htmlspecialchars($reporte['sena_particular'] ?? 'Sin señas registradas') ?>
                        </div>
                    </div>
                </div>

                <div class="bg-light border rounded-2 p-3 mb-3 small">
                    <h6 class="fw-bold border-bottom pb-1 mb-2" style="color: #0F4264;">Visto por última vez:</h6>
                    <p class="mb-1"><strong>Fecha y Hora:</strong> <?= htmlspecialchars($fechaHora) ?></p>
                    <p class="mb-1"><strong>Lugar:</strong> <?= htmlspecialchars($lugar) ?></p>
                    <?php if (!empty($reporte['comentarios'])): ?>
                        <p class="mb-0 mt-1"><strong>Detalles adicionales:</strong> <?= htmlspecialchars($reporte['comentarios']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="row g-3 align-items-center border-top pt-3">
                    <div class="col-8">
                        <h6 class="fw-bold text-danger mb-1">¿Lo has visto o lo tienes resguardado?</h6>
                        <p class="small text-muted mb-1">
                            Escanea el código QR con la cámara de tu celular para ingresar al sistema <strong>RUPE</strong>, registrar la ubicación donde lo viste y dejar tu teléfono de contacto de forma segura.
                        </p>
                        <span class="small text-secondary">Sistema RUPE • Folio de seguimiento: <strong><?= htmlspecialchars($folioFormateado) ?></strong></span>
                    </div>
                    <div class="col-4 text-center">
                        <?php if ($rutaWebQR !== ''): ?>
                            <div class="d-inline-block border rounded-2 p-2 bg-white">
                                <img src="<?= htmlspecialchars($rutaWebQR) ?>" alt="Código QR Folio <?= htmlspecialchars($folioFormateado) ?>" style="width: 115px; height: 115px;">
                            </div>
                            <div class="fw-bold mt-1" style="font-size: 0.7rem;">ESCANEA AQUÍ</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
</main>