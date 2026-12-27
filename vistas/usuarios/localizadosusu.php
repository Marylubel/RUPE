<main class="container py-5 mt-3">
    <section class="pt-3">
        <div class="py-2 px-3 mb-3 text-black rounded-3 shadow-sm" style="background-color: #75b0d7;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h4 class="fw-bold mb-0" style="color: #0F4264;">Mascotas Localizadas y Avistamientos (Usuarios RUPE)</h4>
                    <p class="mb-0 small">Consulta las mascotas de usuarios registrados que han sido vistas, resguardadas o recuperadas por sus dueños.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="/RUPE/controladores/usuarios/reportesusu.php?accion=listar" class="btn btn-dark btn-sm py-1 px-2 fw-bold" style="font-size: 0.8rem;">
                        Mis Reportes
                    </a>
                    <a href="/RUPE/index.php?c=perfilusuario&a=Inicio" class="btn btn-light btn-sm py-1 px-2 fw-bold" style="font-size: 0.8rem;">
                        Regresar a mi Perfil
                    </a>
                </div>
            </div>
        </div>

        <?php if (empty($localizadas)): ?>
            <div class="alert alert-light border text-center p-5 shadow-sm rounded-3">
                <h5 class="text-muted mb-2">Aún no hay reportes de mascotas localizadas de usuarios registrados</h5>
                <p class="text-muted small mb-0">Cuando se registre un avistamiento o resguardo de una mascota vinculada a una cuenta RUPE aparecerá aquí.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($localizadas as $item): ?>
                    <?php
                    $ruta = !empty($item['foto_avistamiento'])
                        ? $item['foto_avistamiento']
                        : (!empty($item['foto_mascota']) ? $item['foto_mascota'] : '/RUPE/assets/fotos/Mascota.jpg');
                    $fotoMostrar = '/RUPE/' . ltrim(str_replace('/RUPE/', '/', $ruta), '/');
                    $yaRecuperada = (($item['estado_padre'] ?? '') === 'recuperado');
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                            <div class="position-relative">
                                <img src="<?= htmlspecialchars($fotoMostrar) ?>"
                                     onerror="this.onerror=null; this.src='/RUPE/assets/fotos/Mascota.jpg';"
                                     class="card-img-top bg-light"
                                     alt="Mascota localizada"
                                     style="height: 240px; width: 100%; object-fit: cover; object-position: top;">

                                <?php if ($yaRecuperada): ?>
                                    <span class="badge bg-success position-absolute top-0 start-0 m-2 px-3 py-2 fs-6 shadow">
                                        RECUPERADA POR SU DUEÑO
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-2 px-3 py-2 fs-6 shadow">
                                        LOCALIZADA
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
                                    <?= htmlspecialchars(!empty($item['nombre_mascota']) ? $item['nombre_mascota'] : 'Mascota Localizada') ?>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <?= htmlspecialchars(($item['nom_especie'] ?? '') . ' • ' . ($item['nom_raza'] ?? 'Raza no especificada')) ?>
                                </p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-1"><strong>Color / Tamaño:</strong> <?= htmlspecialchars(ucfirst($item['color'] ?? '-') . ' • ' . ucfirst($item['tamano'] ?? '-')) ?></li>
                                    <?php if (!empty($item['nombre_colonia']) || !empty($item['nombre_municipio'])): ?>
                                        <li class="mb-1"><strong>Zona:</strong> <?= htmlspecialchars(trim(($item['nombre_colonia'] ?? '') . ', ' . ($item['nombre_municipio'] ?? ''), ', ')) ?></li>
                                    <?php endif; ?>
                                    <li class="mb-1"><strong>Fecha reporte:</strong> <?= date('d/m/Y', strtotime($item['fecha'])) ?></li>
                                </ul>
                            </div>

                            <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                                <?php if ($yaRecuperada): ?>
                                    <div class="alert alert-success py-2 px-3 mb-0 text-center small fw-bold">
                                        ¡Esta mascota ya regresó felizmente con su familia!
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-light border py-2 px-3 mb-0 text-center small text-muted">
                                        Si eres el dueño, revisa los datos de contacto y confirma la recuperación desde <strong>Mis Reportes</strong>.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
