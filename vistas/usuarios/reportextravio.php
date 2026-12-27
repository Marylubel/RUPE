<main class="container py-5 mt-3">
    <section class="pt-3">
        <div class="col-lg-10 mx-auto">
            <div class="p-3 mb-4 text-black rounded-3 shadow-sm" style="background-color: #c0cad1;">
                <h3 class="fw-bold mb-1">Reporte de Mascota Extraviada</h3>
                <p class="mb-0 small">Seleccione la mascota extraviada e indique los detalles de cuándo y dónde fue vista por última vez para generar su folio y la ficha de búsqueda con código QR.</p>
            </div>

            <?php if (empty($misMascotas)): ?>
                <div class="alert alert-warning text-center p-5 shadow-sm rounded-3">
                    <h4 class="fw-bold">No tienes mascotas registradas en tu perfil</h4>
                    <p class="mb-3">Para generar un reporte de extravío primero debes registrar los datos y fotografía de tu mascota.</p>
                    <a href="/RUPE/controladores/usuarios/mascotausu.php" class="btn btn-primary fw-bold me-2">+ Registrar Mascota</a>
                    <a href="/RUPE/index.php?c=perfilusuario&a=Inicio" class="btn btn-outline-secondary fw-bold">Regresar</a>
                </div>
            <?php else: ?>
                <form action="/RUPE/controladores/usuarios/reportesusu.php" method="POST" enctype="multipart/form-data" autocomplete="off" id="form-reporte" class="needs-validation" novalidate>
                    <?php if (!empty($reporte)): ?>
                        <input type="hidden" name="id_reporte" value="<?= $reporte['id_reporte'] ?>">
                        <input type="hidden" name="foto_actual" value="<?= htmlspecialchars($reporte['foto'] ?? '') ?>">
                    <?php endif; ?>

                    <!-- BLOQUE 1: SELECCIÓN Y DATOS DE LA MASCOTA REGISTRADA -->
                    <div class="card border-0 shadow-sm rounded-3 mb-2">
                        <div class="card-header bg-white border-bottom py-1">
                            <h6 class="fw-bold mb-0" style="color: #063388;">1. Datos de la Mascota Extraviada</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-5 align-items-center mb-2">
                                <div class="col-md-6">
                                    <label for="id_mascota" class="form-label fw-bold">Seleccione su mascota:
                                        <span class="text-danger">*</span></label>
                                    <select id="id_mascota" name="id_mascota" class="form-select form-select-sm" onchange="mostrarFichaMascota()" required>
                                        <option value="" <?= empty($reporte['id_mascota']) ? 'selected' : '' ?> disabled>Elija una mascota de su lista...</option>
                                        <?php foreach ($misMascotas as $m): ?>
                                            <option value="<?= $m['id_mascota'] ?>"
                                                <?= (!empty($reporte['id_mascota']) && $reporte['id_mascota'] == $m['id_mascota']) ? 'selected' : '' ?>
                                                data-nombre="<?= htmlspecialchars($m['nombre'] ?? 'Sin nombre') ?>"
                                                data-especie="<?= htmlspecialchars($m['nom_especie'] ?? 'No especificada') ?>"
                                                data-raza="<?= htmlspecialchars($m['nom_raza'] ?? 'No especificada') ?>"
                                                data-sexo="<?= htmlspecialchars($m['sexos'] ?? 'No especificado') ?>"
                                                data-edad="<?= htmlspecialchars(!empty($m['edad']) ? $m['edad'] . ' años' : 'No especificada') ?>"
                                                data-color="<?= htmlspecialchars($m['color'] ?? 'No especificado') ?>"
                                                data-tamano="<?= htmlspecialchars($m['tamano'] ?? 'No especificado') ?>"
                                                data-senas="<?= htmlspecialchars($m['sena_particular'] ?? 'Sin señas registradas') ?>"
                                                data-foto="<?= htmlspecialchars(!empty($m['foto']) ? $m['foto'] : '/RUPE/assets/fotos/Mascota.jpg') ?>">
                                                <?= htmlspecialchars($m['nombre'] ?: 'Mascota #' . $m['id_mascota']) ?> (<?= htmlspecialchars($m['nom_especie'] ?? 'Mascota') ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div id="error_id_mascota" class="text-danger small mt-1" style="display: none;">
                                        Seleccione la mascota extraviada.</div>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <span class="text-muted small">¿Falta actualizar algún dato o foto de tu mascota?</span><br>
                                    <a href="/RUPE/controladores/usuarios/mascotausu.php?accion=listar" class="btn btn-outline-secondary btn-sm mt-1">Ir a Mis Mascotas</a>
                                </div>
                            </div>

                            <!-- Tarjeta oculta que aparece al elegir la mascota -->
                            <div id="ficha-mascota-seleccionada" class="bg-light border rounded-3 p-3" style="display: none;">
                                <div class="row align-items-center g-3">
                                    <div class="col-sm-3 text-center">
                                        <img id="ficha-foto" src="/RUPE/assets/fotos/Mascota.jpg"
                                            onerror="this.onerror=null; this.src='/RUPE/assets/fotos/Mascota.jpg'" ;
                                            alt="Mascota" class="img-fluid rounded border shadow-sm"
                                            style="height: 150px; width: 150px; object-fit: cover; object-position: center 15%;">
                                    </div>
                                    <div class="col-sm-9">
                                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                            <h4 id="ficha-nombre" class="fw-bold text-dark mb-0"></h4>
                                            <span id="ficha-especie" class="badge bg-info text-dark fs-6"></span>
                                        </div>
                                        <div class="row small">
                                            <div class="col-md-6 mb-1"><strong>Raza:</strong> <span id="ficha-raza"></span></div>
                                            <div class="col-md-6 mb-1"><strong>Sexo:</strong> <span id="ficha-sexo"></span></div>
                                            <div class="col-md-6 mb-1"><strong>Edad:</strong> <span id="ficha-edad"></span></div>
                                            <div class="col-md-6 mb-1"><strong>Color:</strong> <span id="ficha-color"></span></div>
                                            <div class="col-md-6 mb-1"><strong>Tamaño:</strong> <span id="ficha-tamano"></span></div>
                                            <div class="col-12 mt-2 p-2 bg-white border rounded">
                                                <strong>Señas particulares:</strong> <span id="ficha-senas" class="text-muted"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 2: FECHA, HORA, LUGAR Y COMENTARIOS DEL EXTRAVÍO -->
                    <div class="card border-0 shadow-sm rounded-3 mb-3">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="fw-bold mb-0" style="color: #063388;">2. ¿Cuándo y dónde se extravió?</h6>
                        </div>
                        <div class="card-body">
                            <!-- Fecha y Hora -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label for="fecha" class="form-label fw-semibold">Fecha del extravío <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha" name="fecha" min="2026-01-01"
                                        max="<?= date('Y-m-d') ?>"
                                        value="<?= htmlspecialchars($reporte['fecha'] ?? '') ?>" required>
                                    <div id="error_fecha" class="text-danger small mt-1" style="display: none;">
                                        Ingrese una fecha válida
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label for="hora" class="form-label fw-semibold">Hora aproximada <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" id="hora" name="hora"
                                        value="<?= htmlspecialchars(!empty($reporte['hora']) ? substr($reporte['hora'], 0, 5) : '') ?>" required>
                                    <div class="form-text text-muted small">Formato: HH:MM (08:30 a.m.)</div>
                                    <div id="error_hora" class="text-danger small mt-1" style="display: none;">
                                        Indique la hora aproximdada del extravío</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="foto" class="form-label fw-semibold">Foto reciente / del día (opcional)</label>
                                    <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                                    <div id="error_foto" class="text-danger small mt-1" style="display:none;">
                                        Se permiten formatos: JPG, PNG. Máximo 2MB.
                                    </div>
                                    <div class="form-text small">JPG o PNG (máx. 2MB). Se muestra la foto del registro de Mascota si no sube una nueva foto</div>
                                </div>
                            </div>

                            <hr class="my-3">
                            <h6 class="fw-bold mb-3" style="color: #063388;">Ubicación exacta donde fue vista por última vez</h6>

                            <!-- Guía rápida para el usuario sobre cómo llenar su domicilio -->
                            <div class="alert alert-info py-2 px-3 mb-2 d-flex align-items-center justify-content-center small text-center" role="alert" style="background-color: #eef6fb; border-color: #75B0D7; color: #0F4264;">
                                <i class="bi bi-info-circle-fill me-2 fs-5 flex-shrink-0" style="color: #387BA7;"></i>
                                <div>
                                    <strong>¿Cómo llenar la dirección?</strong> Escribe el <strong>Código Postal</strong> para llenar todo automáticamente.
                                    <br>Si no lo conoces, selecciona primero el <strong>Estado</strong> (abajo) para elegir Alcaldía y Colonia.
                                </div>
                            </div>


                            <!-- Ubicación SEPOMEX -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <label for="codigo_postal" class="form-label fw-semibold">Código Postal</label>
                                    <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" maxlength="5" autocomplete="new-password"
                                        value="<?= htmlspecialchars($reporte['codigo_postal'] ?? '') ?>" placeholder="Ej. 06700" required>
                                    <div id="error_codigo_postal" class="text-danger small mt-1" style="display:none"></div>
                                    <div id="msg-cp" class="form-text text-muted small">Escriba 5 dígitos para autocompletar</div>
                                </div>

                                <div class="col-md-3">
                                    <label for="estado_id" class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                                    <select id="estado_id" name="estado_id" class="form-select" onchange="cargarMunicipios()" required>
                                        <option value="" <?= empty($reporte['id_estado']) ? 'selected' : '' ?>>Seleccione...</option>
                                        <?php if (!empty($listaEstados)): ?>
                                            <?php foreach ($listaEstados as $est): ?>
                                                <option value="<?= $est['id'] ?>" <?= (!empty($reporte['id_estado']) && $reporte['id_estado'] == $est['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($est['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div id="error_estado_id" class="text-danger small mt-1" style="display: none;"></div>
                                </div>

                                <div class="col-md-3">
                                    <label for="municipio_id" class="form-label fw-semibold">Municipio / Alcaldía <span class="text-danger">*</span></label>
                                    <select id="municipio_id" name="municipio_id" class="form-select" onchange="cargarColoniasPorMunicipio()" <?= empty($listaMunicipios) ? 'disabled' : '' ?> required>
                                        <option value="" disabled <?= empty($reporte['id_alcaldia']) ? 'selected' : '' ?>>Seleccione estado...</option>
                                        <?php if (!empty($listaMunicipios)): ?>
                                            <?php foreach ($listaMunicipios as $mun): ?>
                                                <option value="<?= $mun['id'] ?>"
                                                    data-nombre="<?= htmlspecialchars($mun['nombre']) ?>"
                                                    <?= (!empty($reporte['id_alcaldia']) && $reporte['id_alcaldia'] == $mun['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($mun['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div id="error_municipio_id" class="text-danger small mt-1" style="display: none;">
                                        Seleccione un municipio
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label for="colonia_nombre" class="form-label fw-semibold">Colonia <span class="text-danger">*</span></label>
                                    <select id="colonia_nombre" name="colonia_nombre" class="form-select" onchange="completarCPDesdeColonia()" <?= empty($listaColonias) ? 'disabled' : '' ?> required>
                                        <option value="" disabled <?= empty($reporte['nombre_colonia']) ? 'selected' : '' ?>>Seleccione municipio...</option>
                                        <?php if (!empty($listaColonias)): ?>
                                            <?php foreach ($listaColonias as $col): ?>
                                                <option value="<?= htmlspecialchars($col['nombre_col']) ?>"
                                                    data-cp="<?= htmlspecialchars($col['codigo_postal']) ?>"
                                                    <?= (!empty($reporte['nombre_colonia']) && trim(mb_strtolower($reporte['nombre_colonia'])) === trim(mb_strtolower($col['nombre_col']))) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($col['nombre_col']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <div id="error_colonia_nombre" class="text-danger small mt-1" style="display: none;">
                                        Seleccione una colonia
                                    </div>
                                </div>
                            </div>


                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="calle" class="form-label fw-semibold">Calle principal o avenida <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="calle" name="calle" value="<?= htmlspecialchars($reporte['calle'] ?? '') ?>" autocomplete="new-password" placeholder="Ej. Av. Madero Sur" required>
                                    <div id="error_calle" class="text-danger small mt-1" style="display: none;"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="entre_calle" class="form-label fw-semibold">Entre calle (opcional)</label>
                                    <input type="text" class="form-control" id="entre_calle" name="entre_calle" value="<?= htmlspecialchars($reporte['entre_calle'] ?? '') ?>" placeholder="Ej. Calle Hidalgo">
                                    <div id="error_entre_calle" class="text-danger small mt-1" style="display: none;"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="y_calle" class="form-label fw-semibold">Y calle (opcional)</label>
                                    <input type="text" class="form-control" id="y_calle" name="y_calle" value="<?= htmlspecialchars($reporte['y_calle'] ?? '') ?>" placeholder="Ej. Calle Morelos">
                                    <div id="error_y_calle" class="text-danger small mt-1" style="display: none;"></div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="comentarios" class="form-label fw-semibold">Comentarios y circunstancias del extravío</label>
                                    <textarea class="form-control" id="comentarios" name="comentarios" rows="5" maxlength="300"
                                        style="resize: none; overflow-y: hidden;" placeholder="Indique si llevaba collar o placa, si es asustadizo, hacia dónde corrió o cualquier dato importante para quien lo encuentre..."><?= htmlspecialchars($reporte['comentarios'] ?? '') ?></textarea>
                                    <div class="d-flex justify-content-between mt-1">
                                        <div id="error_comentarios" class="text-danger small" style="display: none;"></div>
                                        <div id="contador-comentarios" class="form-text ms-auto">0 / 300 caracteres</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-5">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-lg w-100 fw-bold shadow-sm" style="background-color: #75b0d7;">
                                Generar Reporte
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a href="<?= !empty($reporte) ? '/RUPE/controladores/usuarios/reportesusu.php?accion=listar' : '/RUPE/index.php?c=perfilusuario&a=Inicio' ?>"
                                class="btn btn-outline-secondary btn-lg w-100 fw-bold shadow-sm">
                                Cancelar
                            </a>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>
    <!-- Modal Compacto 1: Aviso de Datos Faltantes o Inválidos -->
    <div class="modal fade" id="modalFaltanDatosReporte" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header py-2 bg-warning text-dark">
                    <h6 class="modal-title fw-bold mb-0">Datos incompletos</h6>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center py-3 px-3">
                    <p id="mensajeFaltanDatosReporte" class="fs-6 mb-0 text-dark">
                        Faltan datos obligatorios por llenar o hay campos con errores. Verifica los espacios marcados en rojo.
                    </p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-3">
                    <button type="button" class="btn btn-warning btn-sm px-4 fw-bold" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Compacto 2: Confirmación para Generar / Guardar Reporte -->
    <div class="modal fade" id="modalConfirmarReporte" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header py-2 text-white" style="background-color: #063388;">
                    <h6 class="modal-title fw-bold mb-0">Confirmar reporte</h6>
                    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center py-3 px-3">
                    <p class="fs-6 mb-0 text-dark">
                        ¿Deseas guardar el reporte de extravío?
                    </p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" id="btnConfirmarEnvioReporte" class="btn btn-primary btn-sm px-3 fw-bold" style="background-color: #063388; border-color: #063388;">
                        Sí, generar
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const urlReporteControlador = '/RUPE/controladores/usuarios/reportesusu.php';

    //Muestra los datos de la mascota elegida 
    function mostrarFichaMascota() {
        const select = document.getElementById('id_mascota');
        const opcion = select.options[select.selectedIndex];
        const tarjeta = document.getElementById('ficha-mascota-seleccionada');

        if (!opcion || !opcion.value) {
            tarjeta.style.display = 'none';
            return;
        }

        document.getElementById('ficha-nombre').textContent = opcion.dataset.nombre;
        document.getElementById('ficha-especie').textContent = opcion.dataset.especie;
        document.getElementById('ficha-raza').textContent = opcion.dataset.raza;
        document.getElementById('ficha-sexo').textContent = opcion.dataset.sexo;
        document.getElementById('ficha-edad').textContent = opcion.dataset.edad;
        document.getElementById('ficha-color').textContent = opcion.dataset.color;
        document.getElementById('ficha-tamano').textContent = opcion.dataset.tamano;
        document.getElementById('ficha-senas').textContent = opcion.dataset.senas;
        document.getElementById('ficha-foto').src = opcion.dataset.foto;

        tarjeta.style.display = 'block';
    }

    //Búsqueda automática por Código Postal        
    function buscarPorCP() {
        const cpInput = document.getElementById('codigo_postal');
        const selectColonia = document.getElementById('colonia_nombre');
        const selectEstado = document.getElementById('estado_id');
        const selectMunicipio = document.getElementById('municipio_id');
        const msgCp = document.getElementById('msg-cp');
        let errorDiv = document.getElementById('error_codigo_postal');

        if (!cpInput) return;

        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.id = 'error_codigo_postal';
            errorDiv.className = 'text-danger small mt-1';
            errorDiv.style.display = 'none';
            cpInput.insertAdjacentElement('afterend', errorDiv);
        }

        const mostrarErrorCP = (mensaje) => {
            cpInput.classList.add('is-invalid');
            errorDiv.textContent = mensaje;
            errorDiv.style.display = 'block';
            if (msgCp) msgCp.textContent = '';
        };

        const restaurarControlesUbicacion = () => {
            selectEstado.value = '';
            selectEstado.style.pointerEvents = '';
            selectEstado.style.backgroundColor = '';

            selectMunicipio.innerHTML = '<option value="" selected disabled>Seleccione estado...</option>';
            selectMunicipio.disabled = true;
            selectMunicipio.style.pointerEvents = '';
            selectMunicipio.style.backgroundColor = '';

            selectColonia.innerHTML = '<option value="" selected disabled>Seleccione municipio...</option>';
            selectColonia.disabled = true;
        };

        const val = cpInput.value;
        //mantiene el campo obligatorio
        if (val.trim() === '') {
            cpInput.classList.add('is-invalid');
            errorDiv.textContent = 'El Código Postal es obligatorio.';
            errorDiv.style.display = 'block';
            if (msgCp) msgCp.textContent = 'Escriba 5 dígitos para autocompletar';
            restaurarControlesUbicacion();
            return;
        }

        //Si está vacío permite selección manual de Estado/Municipio)
        //if (val.trim() === '') {
         //   cpInput.classList.remove('is-invalid');
         //   errorDiv.style.display = 'none';
         //   if (msgCp) msgCp.textContent = 'Escriba 5 dígitos para autocompletar';
         //   restaurarControlesUbicacion();
         //   return;
        //}

        //Permite letras o símbolos, pero marca error en rojo y detiene avance
        if (/[^0-9]/.test(val)) {
            mostrarErrorCP('Solo se permiten números del 0 al 9 (sin letras ni símbolos).');
            restaurarControlesUbicacion();
            return;
        }

        // Si no completa 5 dígitos
        if (val.length < 5) {
            mostrarErrorCP(`El Código Postal debe tener 5 dígitos (lleva ${val.length}).`);
            restaurarControlesUbicacion();
            return;
        }

        //Tiene 5 dígitos válidos: consulta SEPOMEX
        cpInput.classList.remove('is-invalid');
        errorDiv.style.display = 'none';
        if (msgCp) msgCp.textContent = 'Buscando CP...';
        selectColonia.innerHTML = '<option value="">Cargando...</option>';
        selectColonia.disabled = true;

        fetch(`${urlReporteControlador}?action=getColoniasPorCP&cp=${val}`)
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data) && data.length > 0) {
                    const primerRegistro = data[0];
                    const nombreEstado = primerRegistro.nombre_edo ? primerRegistro.nombre_edo.trim() : '';
                    const alcaldiaTarget = primerRegistro.alcaldia_mpio ? primerRegistro.alcaldia_mpio.trim() : '';

                    // Restricción operativa a Ciudad de México y Estado de México
                    if (nombreEstado !== 'Ciudad de México' && nombreEstado !== 'México') {
                        mostrarErrorCP('RUPE solo opera en Ciudad de México y Estado de México.');
                        restaurarControlesUbicacion();
                        return;
                    }

                    // Seleccionar y bloquear Estado
                    selectEstado.value = primerRegistro.id_estado;
                    selectEstado.classList.remove('is-invalid');
                    selectEstado.style.pointerEvents = 'none';
                    selectEstado.style.backgroundColor = '#e9ecef';

                    // Cargar, seleccionar y bloquear Municipio / Alcaldía
                    fetch(`${urlReporteControlador}?action=getMunicipios&estado_id=${primerRegistro.id_estado}`)
                        .then(res => res.json())
                        .then(municipios => {
                            selectMunicipio.innerHTML = '<option value="" selected disabled>Seleccione...</option>';
                            if (Array.isArray(municipios) && municipios.length > 0) {
                                municipios.forEach(m => {
                                    const option = document.createElement('option');
                                    option.value = m.id;
                                    option.textContent = m.nombre.trim();
                                    option.dataset.nombre = m.nombre.trim();
                                    if (m.nombre.trim().toUpperCase() === alcaldiaTarget.toUpperCase()) {
                                        option.selected = true;
                                    }
                                    selectMunicipio.appendChild(option);
                                });
                                selectMunicipio.disabled = false;
                                selectMunicipio.classList.remove('is-invalid');
                                selectMunicipio.style.pointerEvents = 'none';
                                selectMunicipio.style.backgroundColor = '#e9ecef';
                            }
                        });

                    // Cargar colonias y avanzar automáticamente
                    selectColonia.innerHTML = '<option value="" selected disabled>Seleccione una colonia...</option>';
                    data.forEach(registro => {
                        const option = document.createElement('option');
                        option.value = registro.nombre_col;
                        option.textContent = registro.nombre_col;
                        option.dataset.cp = registro.codigo_postal;
                        selectColonia.appendChild(option);
                    });
                    selectColonia.disabled = false;
                    if (msgCp) msgCp.textContent = 'Ubicación encontrada';

                    // Avanza al siguiente campo solo cuando todo es válido
                    selectColonia.focus();
                } else {
                    mostrarErrorCP('Código postal no encontrado para la zona.');
                    restaurarControlesUbicacion();
                }
            })
            .catch(err => {
                mostrarErrorCP('Error al conectar con la base de datos.');
                console.error(err);
            });
    }
    const inputCpReporte = document.getElementById('codigo_postal');
    if (inputCpReporte) {
        inputCpReporte.addEventListener('input', buscarPorCP);
        inputCpReporte.addEventListener('blur', function() {
            const selectCol = document.getElementById('colonia_nombre');
            //se vuelve a consultar si el cp esta vacio o incompleto
            if (this.value.trim() === '' || this.value.length < 5 || !selectCol || selectCol.options.length <= 1) {
                buscarPorCP();
            }
        });
    }

    //Selecciona municipios al cambiar estado manualmente
    function cargarMunicipios() {
        const estadoId = document.getElementById('estado_id').value;
        const selectMun = document.getElementById('municipio_id');
        const selectCol = document.getElementById('colonia_nombre');

        selectMun.innerHTML = '<option value="" selected disabled>Cargando...</option>';
        selectMun.disabled = true;
        selectCol.innerHTML = '<option value="" selected disabled>Seleccione municipio...</option>';
        selectCol.disabled = true;

        fetch(`${urlReporteControlador}?action=getMunicipios&estado_id=${estadoId}`)
            .then(res => res.json())
            .then(municipios => {
                selectMun.innerHTML = '<option value="" selected disabled>Seleccione municipio...</option>';
                municipios.forEach(m => {
                    const opt = document.createElement('option');
                    opt.value = m.id;
                    opt.textContent = m.nombre.trim();
                    opt.dataset.nombre = m.nombre.trim();
                    selectMun.appendChild(opt);
                });
                selectMun.disabled = false;
            });
    }

    //Muestra colonias al cambiar Municipio manualmente
    function cargarColoniasPorMunicipio() {
        const selectMun = document.getElementById('municipio_id');
        const opcionMun = selectMun.options[selectMun.selectedIndex];
        const nombreAlcaldia = opcionMun ? (opcionMun.dataset.nombre || opcionMun.textContent) : '';
        const selectCol = document.getElementById('colonia_nombre');

        selectCol.innerHTML = '<option value="" selected disabled>Cargando colonias...</option>';
        selectCol.disabled = true;

        fetch(`${urlReporteControlador}?action=getColoniasPorMunicipio&alcaldia_nombre=${encodeURIComponent(nombreAlcaldia)}`)
            .then(res => res.json())
            .then(colonias => {
                selectCol.innerHTML = '<option value="" selected disabled>Seleccione colonia...</option>';
                if (Array.isArray(colonias) && colonias.length > 0) {
                    colonias.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.nombre_col;
                        opt.textContent = c.nombre_col;
                        opt.dataset.cp = c.codigo_postal;
                        selectCol.appendChild(opt);
                    });
                    selectCol.disabled = false;
                } else {
                    selectCol.innerHTML = '<option value="" selected disabled>Sin colonias registradas</option>';
                }
            })
            .catch(err => console.error('Error al cargar colonias:', err));
    }

    //Para seleccionar codigo postal cuando se selecciona colonia
    function completarCPDesdeColonia() {
        const selectCol = document.getElementById('colonia_nombre');
        const opcionSel = selectCol.options[selectCol.selectedIndex];
        const cp = opcionSel ? (opcionSel.dataset.cp || '') : '';

        if (cp !== '') {
            const inputCP = document.getElementById('codigo_postal');
            const errorCP = document.getElementById('error_codigo_postal');
            const msgCP = document.getElementById('msg-cp');

            if (inputCP) {
                inputCP.value = String(cp).padStart(5, '0');
                inputCP.classList.remove('is-invalid');
            }
            if (errorCP) errorCP.style.display = 'none';
            if (msgCP) msgCP.textContent = 'CP asignado automáticamente';
        }

        if (opcionSel && opcionSel.value !== '') {
            selectCol.classList.remove('is-invalid');
            const errorCol = document.getElementById('error_colonia_nombre');
            if (errorCol) errorCol.style.display = 'none';

            // Avanza automáticamente al campo Calle principal
            const inputCalle = document.getElementById('calle');
            if (inputCalle) {
                setTimeout(() => inputCalle.focus(), 50);
            }
        }
    }

    //Precarga al editar reporte
    document.addEventListener('DOMContentLoaded', () => {
        const selectMascota = document.getElementById('id_mascota');
        if (selectMascota && selectMascota.value) {
            mostrarFichaMascota();
        }
        //Precarga estado, municipio y colonia si se esta editando un reporte
        <?php if (!empty($reporte)): ?>
            const estadoGuardado = "<?= addslashes($reporte['id_estado'] ?? '') ?>";
            const alcIdGuardada = "<?= addslashes($reporte['id_alcaldia'] ?? '') ?>";
            const alcNomGuardada = "<?= addslashes(trim($reporte['nombre_municipio'] ?? '')) ?>";
            const colGuardada = "<?= addslashes(trim($reporte['nombre_colonia'] ?? '')) ?>";
            const cpRaw = "<?= addslashes(trim($reporte['codigo_postal'] ?? '')) ?>";

            if (cpRaw) {
                document.getElementById('codigo_postal').value = cpRaw.padStart(5, '0');
            }

            if (estadoGuardado) {
                const selectMun = document.getElementById('municipio_id');
                const selectCol = document.getElementById('colonia_nombre');

                fetch(`${urlReporteControlador}?action=getMunicipios&estado_id=${estadoGuardado}`)
                    .then(res => res.json())
                    .then(municipios => {
                        selectMun.innerHTML = '<option value="" disabled>Seleccione municipio...</option>';
                        municipios.forEach(m => {
                            const opt = document.createElement('option');
                            opt.value = m.id;
                            opt.textContent = m.nombre.trim();
                            opt.dataset.nombre = m.nombre.trim();
                            if (String(m.id) === String(alcIdGuardada)) opt.selected = true;
                            //if (String(m.id) === String(alcIdGuardada) || m.nombre.trim().toLowerCase() === alcNomGuardada.toLowerCase()) {
                            //opt.selected = true;
                            //}
                            selectMun.appendChild(opt);
                        });
                        selectMun.disabled = false;

                        if (alcIdGuardada) {
                            return fetch(`${urlReporteControlador}?action=getColoniasPorMunicipio&alcaldia_nombre=${encodeURIComponent(alcNomGuardada)}`);
                        }
                    })
                    .then(res => res ? res.json() : null)
                    .then(colonias => {
                        if (!Array.isArray(colonias)) return;
                        selectCol.innerHTML = '<option value="" disabled>Seleeciona colonia...</option>';
                        colonias.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.nombre_col;
                            opt.dataset.cp = c.codigo_postal;
                            opt.textContent = c.nombre_col;
                            if (c.nombre_col.trim().toLowerCase() === colGuardada.toLowerCase()) opt.selected = true;
                            selectCol.appendChild(opt);
                        });
                        selectCol.disabled = false;
                    })
                    .catch(err => console.error('Error ubicación;', err));
            }
        <?php endif; ?>
    });
    // La foto es opcional y solo archivos JPG/PNG con un máx. 2MB
    const inputFotoReporte = document.getElementById('foto');
    const errorFotoReporte = document.getElementById('error_foto');
    if (inputFotoReporte && errorFotoReporte) {
        inputFotoReporte.addEventListener('change', function() {
            this.classList.remove('is-invalid');
            errorFotoReporte.style.display = 'none';
            if (!this.files || !this.files[0]) return;

            const archivo = this.files[0];
            const permitidos = ['image/jpeg', 'image/png'];
            const extValida = /\.(jpg|jpeg|png)$/i.test(archivo.name);

            if (!permitidos.includes(archivo.type) || !extValida) {
                this.classList.add('is-invalid');
                errorFotoReporte.textContent = 'Formato no permitido. Solo se aceptan imágenes JPG y PNG.';
                errorFotoReporte.style.display = 'block';
                this.value = '';
                return;
            }
            if (archivo.size > 2 * 1024 * 1024) {
                this.classList.add('is-invalid');
                errorFotoReporte.textContent = 'La fotografía supera el máximo permitido de 2MB.';
                errorFotoReporte.style.display = 'block';
                this.value = '';
                return; //este detiene cuando el archivo pesa más de 2MB
            }
            //validación para avance automatico después de ingresar foto correcta
            const lector = new FileReader();
            lector.onload = function(ev) {
                const bytes = new Uint8Array(ev.target.result).subarray(0, 4);
                let cabeceraHex = '';
                for (let i = 0; i < bytes.length; i++) {
                    cabeceraHex += bytes[i].toString(16).padStart(2, '0');
                }
                const esJpg = cabeceraHex.startsWith('ffd8ff');
                const esPng = cabeceraHex === '89504e47';

                if (!esJpg && !esPng) {
                    inputFotoReporte.classList.add('is-invalid');
                    errorFotoReporte.textContent = 'El archivo no es una imagen JPG/PNG';
                    errorFotoReporte.style.display = 'block';
                    inputFotoReporte.value = '';
                    return;
                }
                //Si la imagen es valida avanza a codigo postal
                if (typeof siguienteCampo === 'function') {
                    siguienteCampo(inputFotoReporte);
                //} else if (typeof siguienteCampo === 'function') {
                 //   siguienteCampo(inputFotoReporte);
                }
            };
            lector.readAsArrayBuffer(archivo.slice(0, 4));
        });
    }

    //Calle obligatoria; entre_calle y y_calle opcionales; sin repetir palabras ni juntas muy largar
    function configurarValidacionCalleReporte(idInput, esObligatoria) {
        const input = document.getElementById(idInput);
        const errorDiv = document.getElementById('error_' + idInput);
        if (!input || !errorDiv) return;

        const regexPermitidos = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.]+$/;
        const regexRepetidos = /([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/i;
        const regexPuntoDoble = /\.{2,}/;
        const regexSinEspacio = /[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{18,}/;

        const tienePalabraReal = (texto) => {
            const palabras = texto.trim().split(/\s+/).filter(Boolean);
            return palabras.some(p => {
                const letras = p.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]/g, '');
                return letras.length >= 2 && /[aeiouáéíóúü]/i.test(letras);
            });
        };

        const validar = (esBlur = false) => {
            const val = input.value;
            const valTrim = val.trim();

            if (valTrim === '') {
                if (esBlur) input.value = '';
                if (esObligatoria && esBlur) {
                    input.classList.add('is-invalid');
                    errorDiv.textContent = 'La calle principal es obligatoria.';
                    errorDiv.style.display = 'block';
                    return false;
                }
                input.classList.remove('is-invalid');
                errorDiv.style.display = 'none';
                return true;
            }

            if (!regexPermitidos.test(val)) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Solo se permiten letras, números, puntos y espacios.';
                errorDiv.style.display = 'block';
                return false;
            }
            if (regexRepetidos.test(valTrim) || regexPuntoDoble.test(valTrim)) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'No repita la misma letra, número o punto varias veces seguidas.';
                errorDiv.style.display = 'block';
                return false;
            }
            if (regexSinEspacio.test(valTrim)) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Separe las palabras con espacios.';
                errorDiv.style.display = 'block';
                return false;
            }
            if (esBlur && !tienePalabraReal(valTrim)) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Ingrese un nombre de calle válido.';
                errorDiv.style.display = 'block';
                return false;
            }

            input.classList.remove('is-invalid');
            errorDiv.style.display = 'none';
            if (esBlur) {
                input.value = valTrim
                    .toLocaleLowerCase('es-MX')
                    .replace(/(^|\s)([a-záéíóúüñ])/g, (m, esp, letra) => esp + letra.toLocaleUpperCase('es-MX'));
            }
            return true;
        };

        input.addEventListener('input', () => validar(false));
        input.addEventListener('blur', () => validar(true));
    }

    configurarValidacionCalleReporte('calle', true);
    configurarValidacionCalleReporte('entre_calle', false);
    configurarValidacionCalleReporte('y_calle', false);

    //Comentarios del extravío máx. 300 caracteres, sin símbolos especiales, signos continuos ni palabras pegadas
    const inputComentarios = document.getElementById('comentarios');
    const errorComentarios = document.getElementById('error_comentarios');
    const contador = document.getElementById('contador-comentarios');

    if (inputComentarios && errorComentarios) {
        const regexPermitidos = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()-]+$/;
        const regexSignos = /[.,;:()-]{2,}/;
        const regexRepetidos = /([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/i;
        const regexPegados = /[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/;

        const palabrasConVocal = (texto) => {
            const palabras = texto.match(/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/g) || [];
            const validas = palabras.filter(p => /[aeiouáéíóúü]/i.test(p));
            return validas.length >= 2;
        };
        const actualizarContador = () => {
            if (contador) {
                const len = inputComentarios.value.length;
                contador.textContent = `${len} / 300 caracteres`;
                contador.classList.toggle('text-danger', len >= 300);
            }
        };
        actualizarContador();

        const validarComentarios = (esBlur = false) => {
            const val = inputComentarios.value;
            const valTrim = val.trim();

            //Valida si esta vacío
            if (valTrim === '') {
                inputComentarios.classList.remove('is-invalid');
                errorComentarios.style.display = 'none';
                return true;
            }
            //Reglas de formato para escritura
            if (!regexPermitidos.test(val)) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'No se permiten símbolos especiales (@, #, $, %, &, *, etc.).';
                errorComentarios.style.display = 'block';
                return false;
            }

            if (regexSignos.test(val)) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'No escriba signos de puntuación continuos (ej. ".." o ",,").';
                errorComentarios.style.display = 'block';
                return false;
            }

            if (regexRepetidos.test(valTrim)) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'No repita la misma letra o número varias veces seguidas.';
                errorComentarios.style.display = 'block';
                return false;
            }

            if (regexPegados.test(valTrim)) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'Separe las palabras con espacios.';
                errorComentarios.style.display = 'block';
                return false;
            }

            //bloquea si se escriban solo números o cifras largas sin sentido
            if (/^[\d\s.,;:()-]+$/.test(valTrim) || /\d{5,}/.test(valTrim)) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'No escriba solo números o cifras largas';
                errorComentarios.style.display = 'block';
                return false;
            }

            if (esBlur && (valTrim.length < 8 || !palabrasConVocal(valTrim))) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'Describa las circunstancias con al menos dos palabras reales.';
                errorComentarios.style.display = 'block';
                return false;
            }

            inputComentarios.classList.remove('is-invalid');
            errorComentarios.style.display = 'none';
            return true;
        };

        // Controlar 5 filas para los comentarios
        const limitarCincoFilas = () => {
            let lineas = inputComentarios.value.split('\n');
            if (lineas.length > 5) {
                inputComentarios.value = lineas.slice(0, 5).join('\n');
            }
            while (inputComentarios.scrollHeight > inputComentarios.clientHeight && inputComentarios.value.length > 0) {
                inputComentarios.value = inputComentarios.value.slice(0, -1);
            }
        };

        inputComentarios.addEventListener('keydown', function(e) {
            //al presionar enter o tab envía el cursor a guardar
            if ((e.key === 'Enter' && !e.shiftKey) || e.key === 'Tab') {
                e.preventDefault();
                this.value = this.value.trim();
                actualizarContadorCom();

                if (validarComentarios(true)) {
                    if (this.value !== '') {
                        this.value = this.value
                            .toLocaleLowerCase('es-MX')
                            .replace(/(^\s*|[.!?]\s+)([a-záéíóúñü])/g, (m, inicio, letra) => inicio + letra.toLocaleUpperCase('es-MX'));
                    }
                    const btnGuardar = this.closest('form')?.querySelector('button[type="submit"]');
                    if (btnGuardar) {
                        btnGuardar.focus();
                        btnGuardar.style.boxShadow = '0 0 0 0.25rem rgba(6, 51, 136, 0.45)';
                        btnGuardar.style.outline = '2px solid #063388';
                        btnGuardar.addEventListener('blur', function() {
                            this.style.boxShadow = '';
                            this.style.outline = '';
                        }, {
                            once: true
                        });
                    }
                }
            }
        });

        inputComentarios.addEventListener('input', () => {
            limitarCincoFilas();
            actualizarContador();
            validarComentarios(false);
        });

        inputComentarios.addEventListener('blur', () => {
            inputComentarios.value = inputComentarios.value.trim();
            actualizarContadorCom();
            if (validarComentarios(true)) {
                inputComentarios.value = inputComentarios.value
                    .toLocaleLowerCase('es-MX')
                    .replace(/(^\s*|[.!?]\s+)([a-záéíóúñü])/g, (m, inicio, letra) => inicio + letra.toLocaleUpperCase('es-MX'));
            }
        });
    }

    //Limpia errores para seleción obligatoria al cambiar y bloquea envío si falta algún campo
    ['id_mascota', 'fecha', 'hora', 'estado_id', 'municipio_id', 'colonia_nombre'].forEach(id => {
        const el = document.getElementById(id);
        const err = document.getElementById('error_' + id);
        if (el) {
            el.addEventListener('change', function() {
                if (this.value !== '') {
                    this.classList.remove('is-invalid');
                    if (err) err.style.display = 'none';
                }
            });
        }
    });

    // Validar formulario y confirmación con modal
    document.addEventListener('DOMContentLoaded', function() {
        const formReporte = document.getElementById('form-reporte') || document.querySelector('form.needs-validation');
        let envioReporteConfirmado = false;

        if (formReporte) {
            formReporte.addEventListener('submit', function(e) {
                // Si ya confirmó en el modal, deja pasar el envío directo al controlador PHP
                if (envioReporteConfirmado) return;

                e.preventDefault();

                let valido = true;
                let primerInvalido = null;

                //Validar la seleccion obligatoria
                //const selectsUbicacion = [{
                  //      id: 'id_mascota',
                    //    msg: 'Seleccione la mascota extraviada.'
                    //},
                    //{
                      //  id: 'estado_id',
                        //msg: 'Seleccione un estado.'
                    //},
                    //{
                      //  id: 'municipio_id',
                       // msg: 'Seleccione un municipio o alcaldía.'
                    //},
                    //{
                      //  id: 'colonia_nombre',
                        //8msg: 'Seleccione una colonia.'
                    //}
                //];

                //selectsUbicacion.forEach(item => {
                  //  const sel = document.getElementById(item.id);
                   /// const err = document.getElementById('error_' + item.id);
                    //if (sel && (!sel.value || sel.value.trim() === '')) {
                      //  sel.classList.add('is-invalid');
                       // if (err) {
                         //   err.textContent = item.msg;
                          //  err.style.display = 'block';
                        //}
                        //valido = false;
                        //if (!primerInvalido) primerInvalido = sel;
                   // }
                //});

                //Dispara blur en textarea para validar formatos 
                this.querySelectorAll('input:not([type="hidden"]):not([type="file"]), textarea').forEach(campo => {
                    campo.dispatchEvent(new Event('blur'));
                });

                //Revisar todos los campos obligatorios vacíos
                this.querySelectorAll('input:not([type="hidden"]), select, textarea').forEach(campo => {
                    const obligatorioVacio = campo.hasAttribute('required') && (!campo.value || campo.value.trim() === '');
                    const errDiv = document.getElementById('error_' + campo.id);

                    if (obligatorioVacio || campo.classList.contains('is-invalid')) {
                        campo.classList.add('is-invalid');
                        if (errDiv) errDiv.style.display = 'block';
                        valido = false;
                        if (!primerInvalido) primerInvalido = campo;
                    }
                });

                //Si faltan datos o hay errores abre modal de aviso y enfoca el primer campo pendiente
                if (!valido) {
                    const modalAvisoEl = document.getElementById('modalFaltanDatosReporte');
                    if (modalAvisoEl && typeof bootstrap !== 'undefined') {
                        const modalAviso = bootstrap.Modal.getOrCreateInstance(modalAvisoEl);
                        modalAviso.show();

                        modalAvisoEl.addEventListener('hidden.bs.modal', function() {
                            if (primerInvalido) {
                                if (primerInvalido.disabled) {
                                    document.getElementById('codigo_postal')?.focus();
                                } else {
                                    primerInvalido.focus();
                                }
                            }
                        }, {
                            once: true
                        });
                    } else {
                        alert('Faltan datos obligatorios por llenar o hay campos con errores.');
                        if (primerInvalido && !primerInvalido.disabled) primerInvalido.focus();
                    }
                    return;
                }

                //Si todo está completo y válido abre modal de confirmación antes de generar
                const modalConfirmEl = document.getElementById('modalConfirmarReporte');
                if (modalConfirmEl && typeof bootstrap !== 'undefined') {
                    const modalConfirm = bootstrap.Modal.getOrCreateInstance(modalConfirmEl);
                    modalConfirm.show();
                } else {
                    //respaldo por si bootstrap no carga
                    if (confirm('¿Desea guardar el reporte de extravío')) {
                        envioReporteConfirmado = true;
                        formReporte.submit();
                    }
                }
            });

            const btnConfirmar = document.getElementById('btnConfirmarEnvioReporte');
            if (btnConfirmar) {
                btnConfirmar.addEventListener('click', function() {
                    envioReporteConfirmado = true;
                    formReporte.submit();
                });
            }
        }
    });

    //validar fecha de extravío desde 01/01/2026
    const inputFecha = document.getElementById('fecha');
    const errorFecha = document.getElementById('error_fecha');

    if (inputFecha) {
        const validarFecha = (avanzar = false) => {
            const val = inputFecha.value;
            const fechaMinima = '2026-01-01';
            const fechaMaxima = inputFecha.getAttribute('max') || new Date().toISOString().split('T')[0];

            if (!val) {
                inputFecha.classList.add('is-invalid');
                if (errorFecha) {
                    errorFecha.textContent = 'La fecha del extravío es obligatoria';
                    errorFecha.style.display = 'block';
                }
                return false;
            }
            //Verificar el formato del año y este dentro de los parametros
            const anio = parseInt(val.split('-')[0], 10);
            if (isNaN(anio) || anio < 2026 || val < fechaMinima) {
                inputFecha.classList.add('is-invalid');
                if (errorFecha) {
                    errorFecha.textContent = 'La fecha no puede ser anterior al 01/01/2026';
                    errorFecha.style.display = 'block';
                }
                return false;
            }
            if (val > fechaMaxima) {
                inputFecha.classList.add('is-invalid');
                if (errorFecha) {
                    errorFecha.textContent = 'La fecha de extravío no puede ser mayor al día de hoy';
                    errorFecha.style.display = 'block';
                }
                return false;
            }
            inputFecha.classList.remove('is-invalid');
            if (errorFecha) errorFecha.style.display = 'none';

            if (avanzar && val.length === 10) {
                siguienteCampo(inputFecha);
            }
            return true;
        };
        inputFecha.addEventListener('input', () => validarFecha(true));
        inputFecha.addEventListener('change', () => validarFecha(true));
        inputFecha.addEventListener('blur', () => validarFecha(false));
    }
    // -- Auto avance al siguiente campo
    function siguienteCampo(elementoActual) {
        const formulario = elementoActual.closest('form');
        if (!formulario) return;

        //se obtienen los campos visibles y habilitados
        const campos = Array.from(formulario.querySelectorAll('input:not([type="hidden"]), select, textarea'))
            .filter(el => !el.disabled && el.offsetParent !== null);

        const indice = campos.indexOf(elementoActual);
        if (indice > -1 && indice + 1 < campos.length) {
            setTimeout(() => {
                campos[indice + 1].focus();
            }, 80);
        }
    }
    //Auto avance en campos de seleccion y longitud fija
    const selMascota = document.getElementById('id_mascota');
    if (selMascota) {
        selMascota.addEventListener('change', function() {
            if (this.value !== '' && !this.classList.contains('is-invalid')) {
                siguienteCampo(this);
            }
        });
    }
    
    // Código Postal salta a Colonia al completarse o a Estado si no existe el CP
    const inpCP = document.getElementById('codigo_postal');
    if (inpCP) {
        inpCP.addEventListener('input', function() {
            if (/^\d{5}$/.test(this.value) && !this.classList.contains('is-invalid')) {
                setTimeout(() => {
                    const selCol = document.getElementById('colonia_nombre');
                    const selEst = document.getElementById('estado_id');
                    if (selCol && !selCol.disabled && selCol.options.length > 1) {
                        selCol.focus();
                    } else if (selEst) {
                        selEst.focus();
                    }
                }, 350); // Espera a que termine la consulta AJAX de SEPOMEX
            }
        });
    }

    // Estado espera carga de municipios y enfoca Municipio
    const selEstado = document.getElementById('estado_id');
    if (selEstado) {
        selEstado.addEventListener('change', function() {
            if (this.value !== '') {
                setTimeout(() => {
                    const selMun = document.getElementById('municipio_id');
                    if (selMun && !selMun.disabled) selMun.focus();
                }, 300);
            }
        });
    }

    // Municipio espera carga de colonias y enfoca Colonia
    const selMunicipio = document.getElementById('municipio_id');
    if (selMunicipio) {
        selMunicipio.addEventListener('change', function() {
            if (this.value !== '') {
                setTimeout(() => {
                    const selCol = document.getElementById('colonia_nombre');
                    if (selCol && !selCol.disabled) selCol.focus();
                }, 300);
            }
        });
    }

    // Colonia salta directo a Calle principal
    const selColonia = document.getElementById('colonia_nombre');
    if (selColonia) {
        selColonia.addEventListener('change', function() {
            if (this.value !== '') {
                siguienteCampo(this);
            }
        });
    }
    // Validar selecciones obligatorias
    const selectsObligatorios = [{
            id: 'id_mascota',
            msg: 'Seleccione la mascota extraviada.'
        },
        {
            id: 'estado_id',
            msg: 'Seleccione un estado.'
        },
        {
            id: 'municipio_id',
            msg: 'Seleccione un municipio o alcaldía.'
        },
        {
            id: 'colonia_nombre',
            msg: 'Seleccione una colonia.'
        }
    ];

    selectsObligatorios.forEach(item => {
        const select = document.getElementById(item.id);
        if (!select) return;

        // Crea el contenedor de error automáticamente si no existe en el HTML
        let errorDiv = document.getElementById('error_' + item.id);
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.id = 'error_' + item.id;
            errorDiv.className = 'text-danger small mt-1';
            errorDiv.style.display = 'none';
            select.insertAdjacentElement('afterend', errorDiv);
        }

        const validarSelect = () => {
            if (!select.value || select.value.trim() === '') {
                select.classList.add('is-invalid');
                errorDiv.textContent = item.msg;
                errorDiv.style.display = 'block';
                return false;
            }
            select.classList.remove('is-invalid');
            errorDiv.style.display = 'none';
            return true;
        };

        // Marca el error rojo si el usuario entra y sale del select sin elegir opción, o al intentar enviar
        select.addEventListener('blur', validarSelect);
        select.addEventListener('change', validarSelect);
    });

    //En texto libre: avanza al siguiente campo al presionar Enter si el dato es válido
    ['calle', 'entre_calle', 'y_calle'].forEach(id => {
        const campo = document.getElementById(id);
        if (campo) {
            campo.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.dispatchEvent(new Event('blur'));
                    if (!this.classList.contains('is-invalid')) {
                        enfocarSiguienteCampo(this);
                    }
                }
            });
        }
    });
    //Validar hora de extravío
    const inputHoraReporte = document.getElementById('hora');
    const errorHoraReporte = document.getElementById('error_hora');

    if (inputHoraReporte) {
        const validarHoraReporte = (esBlur = false, avanzar = false) => {
            const valHora = inputHoraReporte.value; // Formato estándar HH:MM (24h)
            const valFecha = document.getElementById('fecha')?.value || '';

            // Si está vacío o incompleto 
            if (!valHora || !/^([01]\d|2[0-3]):[0-5]\d$/.test(valHora)) {
                if (esBlur || inputHoraReporte.validity.badInput) {
                    inputHoraReporte.classList.add('is-invalid');
                    if (errorHoraReporte) {
                        errorHoraReporte.textContent = 'Ingrese una hora válida completa (horas y minutos).';
                        errorHoraReporte.style.display = 'block';
                    }
                } else {
                    inputHoraReporte.classList.remove('is-invalid');
                    if (errorHoraReporte) errorHoraReporte.style.display = 'none';
                }
                return false;
            }

            //Si la fecha elegida es HOY, impide una hora futura
            const ahora = new Date();
            const hoyLocal = ahora.getFullYear() + '-' +
                String(ahora.getMonth() + 1).padStart(2, '0') + '-' +
                String(ahora.getDate()).padStart(2, '0');

            if (valFecha === hoyLocal) {
                const horaActual = String(ahora.getHours()).padStart(2, '0') + ':' +
                    String(ahora.getMinutes()).padStart(2, '0');

                if (valHora > horaActual) {
                    inputHoraReporte.classList.add('is-invalid');
                    if (errorHoraReporte) {
                        errorHoraReporte.textContent = 'Si el extravío fue hoy, la hora no puede ser mayor a la hora actual.';
                        errorHoraReporte.style.display = 'block';
                    }
                    return false;
                }
            }

            inputHoraReporte.classList.remove('is-invalid');
            if (errorHoraReporte) errorHoraReporte.style.display = 'none';

            //avanza automaticamente al siguiente campo
            if (avanzar && valHora.length === 5) {
                siguienteCampo(inputHoraReporte);
            }
            return true;
        };

        inputHoraReporte.addEventListener('input', () => validarHoraReporte(false));
        inputHoraReporte.addEventListener('change', () => validarHoraReporte(true, true));
        inputHoraReporte.addEventListener('blur', () => validarHoraReporte(true));

        const inpFechaRel = document.getElementById('fecha');
        if (inpFechaRel) {
            inpFechaRel.addEventListener('change', () => {
                if (inputHoraReporte.value) validarHoraReporte(true, false);
            });
        }
    }
</script>