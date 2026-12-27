<main class="container py-3 mt-2">
    <section class="pt-1">
        <div class="col-lg-10 mx-auto">
            <div class="p-3 mb-3 text-black rounded-3 shadow-sm" style="background-color: #75b0d7;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #0F4264;">Reportar Mascota Extraviada (Sin Cuenta)</h4>
                        <p class="mb-0 small">Completa los datos de tu mascota y el lugar donde se extravió para generar tu folio oficial y cartel con código QR.</p>
                    </div>
                    <a href="/RUPE/index.php" class="btn btn-light btn-sm fw-bold shadow-sm">Regresar al Inicio</a>
                </div>
            </div>

            <form id="formReporteInvitado" action="/RUPE/controladores/reporteinvitado.php" method="POST" enctype="multipart/form-data" novalidate>

                <!-- BLOQUE 1: DATOS DE LA MASCOTA -->
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-header bg-white border-bottom py-2">
                        <h6 class="fw-bold mb-0" style="color: #0F4264;">1. Datos de la Mascota</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-3 mb-3 align-items-start">
                            <div class="col-md-4">
                                <label for="nombre" class="form-label fw-semibold small mb-1">Nombre de la mascota <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="nombre" name="nombre" placeholder="Ej. Max" required>
                                <div id="error-nombre" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-3">
                                <label for="id_especie" class="form-label fw-semibold small mb-1">Especie <span class="text-danger">*</span></label>
                                <select id="id_especie" name="id_especie" class="form-select form-select-sm" onchange="cargarRazasPorEspecie()" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <?php if (!empty($listaEspecies)): ?>
                                        <?php foreach ($listaEspecies as $esp): ?>
                                            <option value="<?= $esp['id_especie'] ?>"><?= htmlspecialchars($esp['nom_especie']) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div id="error-id_especie" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-3">
                                <label for="id_raza" class="form-label fw-semibold small mb-1">Raza <span class="text-danger">*</span></label>
                                <select id="id_raza" name="id_raza" class="form-select form-select-sm" disabled onchange="mostrarFotoCatalogo()" required>
                                    <option value="" selected disabled>Seleccione especie primero...</option>
                                </select>
                                <div id="error-id_raza" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-2 text-center">
                                <img id="foto_referencia_raza" src="/RUPE/assets/fotos/Mascota.jpg"
                                    onerror="this.onerror=null; this.src='/RUPE/assets/fotos/Mascota.jpg';"
                                    alt="Referencia" class="img-thumbnail shadow-sm" style="height: 65px; width: 65px; object-fit: cover;">
                                <div class="form-text" style="font-size: 0.7rem;">Foto Muestra</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-2">
                                <label for="id_sexos" class="form-label fw-semibold small mb-1">Sexo <span class="text-danger">*</span></label>
                                <select id="id_sexos" name="id_sexos" class="form-select form-select-sm" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <?php if (!empty($listaSexos)): ?>
                                        <?php foreach ($listaSexos as $sex): ?>
                                            <option value="<?= $sex['id_sexo_masc'] ?>"><?= htmlspecialchars($sex['sexos']) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div id="error-sexo" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-2">
                                <label for="edad" class="form-label fw-semibold small mb-1">Edad aprox. (años)</label>
                                <input type="number" class="form-control form-control-sm" id="edad" name="edad" min="0" max="30" step="1" placeholder="Opcional">
                                <div id="error-edad" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-2">
                                <label for="peso_aprox" class="form-label fw-semibold small mb-1">Peso aprox. (kg)</label>
                                <input type="number" step="0.1" min="0.5" max="120" class="form-control form-control-sm" id="peso_aprox" name="peso_aprox" placeholder="Opcional">
                                <div id="error-peso_aprox" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="color" class="form-label fw-semibold small mb-1">Color <span class="text-danger">*</span></label>
                                <select id="color" name="color" class="form-select form-select-sm" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <option value="negro">Negro</option>
                                    <option value="blanco">Blanco</option>
                                    <option value="café / chocolate">Café / Chocolate</option>
                                    <option value="miel / dorado / beige">Miel / Dorado / Beige</option>
                                    <option value="gris / plata">Gris / Plata</option>
                                    <option value="rojizo / canela">Rojizo / Canela</option>
                                    <option value="negro con blanco">Negro con blanco</option>
                                    <option value="café con blanco">Café con blanco</option>
                                    <option value="miel con blanco">Miel con blanco</option>
                                    <option value="negro con café (fuego)">Negro con café (fuego)</option>
                                    <option value="atigrado">Atigrado</option>
                                    <option value="tricolor">Tricolor</option>
                                    <option value="manchado / pinto">Manchado / Pinto</option>
                                </select>
                                <div id="error-color" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-2">
                                <label for="tamano" class="form-label fw-semibold small mb-1">Tamaño <span class="text-danger">*</span></label>
                                <select id="tamano" name="tamano" class="form-select form-select-sm" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <option value="pequeño">Pequeño</option>
                                    <option value="mediano">Mediano</option>
                                    <option value="grande">Grande</option>
                                </select>
                                <div id="error-tamano" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="sena_particular" class="form-label fw-semibold small mb-1">Señas particulares <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="sena_particular" name="sena_particular"
                                    maxlength="250" placeholder="Ej. Collar rojo, mancha en la oreja derecha..." required>
                                <div id="error-senas" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="foto" class="form-label fw-semibold small mb-1">Fotografía de la mascota (JPG o PNG, máx. 2MB) <span class="text-danger">*</span></label>
                                <input type="file" class="form-control form-control-sm" id="foto" name="foto" accept="image/jpeg,image/png" required>
                                <div class="form-text small" style="font-size: 0.72rem;">Esta fotografía aparecerá en el cartel oficial de búsqueda.</div>
                                <div id="error-foto" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- BLOQUE 2: LUGAR Y FECHA DEL EXTRAVÍO -->
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-header bg-white border-bottom py-2">
                        <h6 class="fw-bold mb-0" style="color: #0F4264;">2. Lugar y Fecha del Extravío</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="fecha" class="form-label fw-semibold small mb-1">Fecha en que se extravió <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" id="fecha" name="fecha"
                                    min="2026-01-01" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                                <div id="error-fecha" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="hora" class="form-label fw-semibold small mb-1">Hora aproximada <span class="text-danger">*</span></label>
                                <input type="time" class="form-control form-control-sm" id="hora" name="hora" value="<?= date('H:i') ?>" required>
                                <div id="error-hora" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                        </div>

                        <!-- Ubicación SEPOMEX -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label for="codigo_postal" class="form-label fw-semibold small mb-1">Código Postal <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="codigo_postal" name="codigo_postal" maxlength="5"
                                    inputmode="numeric" placeholder="Ej. 06700" onkeyup="buscarPorCP()" required>
                                <div id="msg-cp" class="form-text text-muted small" style="font-size: 0.72rem;">5 dígitos para autocompletar</div>
                                <div id="error-cp" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-3">
                                <label for="estado_id" class="form-label fw-semibold small mb-1">Estado <span class="text-danger">*</span></label>
                                <select id="estado_id" name="estado_id" class="form-select form-select-sm" onchange="cargarMunicipios()" required>
                                    <option value="" selected disabled>Seleccione...</option>
                                    <?php foreach ($listaEstados as $est): ?>
                                        <option value="<?= $est['id'] ?>"><?= htmlspecialchars($est['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="error-estado" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-3">
                                <label for="municipio_id" class="form-label fw-semibold small mb-1">Municipio / Alcaldía <span class="text-danger">*</span></label>
                                <select id="municipio_id" name="municipio_id" class="form-select form-select-sm" onchange="cargarColoniasPorMunicipio()" disabled required>
                                    <option value="" selected disabled>Seleccione estado...</option>
                                </select>
                                <div id="error-municipio" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>

                            <div class="col-md-3">
                                <label for="colonia_nombre" class="form-label fw-semibold small mb-1">Colonia <span class="text-danger">*</span></label>
                                <select id="colonia_nombre" name="colonia_nombre" class="form-select form-select-sm" onchange="completarCPDesdeColonia()" disabled required>
                                    <option value="" selected disabled>Seleccione municipio...</option>
                                </select>
                                <div id="error-colonia" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="calle" class="form-label fw-semibold small mb-1">Calle donde se extravió <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="calle" name="calle" required>
                                <div id="error-calle" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="entre_calle" class="form-label fw-semibold small mb-1">Entre calle (opcional)</label>
                                <input type="text" class="form-control form-control-sm" id="entre_calle" name="entre_calle">
                                <div id="error-entre-calle" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="y_calle" class="form-label fw-semibold small mb-1">Y calle (opcional)</label>
                                <input type="text" class="form-control form-control-sm" id="y_calle" name="y_calle">
                                <div id="error-y-calle" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="comentarios" class="form-label fw-semibold small mb-1">Detalles adicionales del extravío (opcional)</label>
                            <textarea class="form-control form-control-sm" id="comentarios" name="comentarios" rows="2" maxlength="300"
                                placeholder="Ej. Se asustó con cohetes y corrió rumbo al parque..."></textarea>
                            <div id="error-comentarios" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE 3: DATOS DE CONTACTO DEL RESPONSABLE -->
                <div class="card border-0 shadow-sm rounded-3 mb-3">
                    <div class="card-header bg-white border-bottom py-2">
                        <h6 class="fw-bold mb-0" style="color: #0F4264;">3. Datos de Contacto del Responsable</h6>
                    </div>
                    <div class="card-body p-3">
                        <p class="small text-muted mb-3">
                            Por seguridad y privacidad, tu teléfono <strong>no</strong> aparecerá impreso en el cartel público; se resguarda en el sistema para el seguimiento de tu folio.
                        </p>
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label for="nombre_invitado" class="form-label fw-semibold small mb-1">Nombre completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="nombre_invitado" name="nombre_invitado" placeholder="Nombre y apellidos" required>
                                <div id="error-nombre-invitado" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                            <div class="col-md-5">
                                <label for="telefono_invitado" class="form-label fw-semibold small mb-1">Teléfono de contacto (10 dígitos) <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control-sm" id="telefono_invitado" name="telefono_invitado"
                                    maxlength="10" inputmode="numeric" placeholder="Ej. 5512345678" required>
                                <div id="error-telefono" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- BOTONES DE ACCIÓN -->
                <div class="row g-2 mb-5">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-sm w-100 py-2 fw-bold text-dark shadow-sm" style="background-color: #75B0D7;">
                            Generar Reporte
                        </button>
                    </div>
                    <div class="col-md-6">
                        <a href="/RUPE/index.php" class="btn btn-outline-secondary btn-sm w-100 py-2 fw-bold shadow-sm d-flex align-items-center justify-content-center">
                            Cancelar y Regresar
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </section>
</main>

<!-- Modal de Confirmación de Reporte Invitado -->
<div class="modal fade" id="modalConfirmarInvitado" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2 text-white" style="background-color: #387BA7 !important;">
                <h6 class="modal-title fw-bold mb-0">Confirmar reporte</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center py-3 px-3">
                <p class="small mb-0 text-dark">¿Estás seguro de que los datos de la mascota y el lugar de extravío son correctos?</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Revisar</button>
                <button type="button" id="btnConfirmarEnvioInvitado" class="btn btn-sm px-3 fw-bold text-dark" style="background-color: #75B0D7;">
                    Sí, generar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const urlInvitadoCtrl = '/RUPE/controladores/reporteinvitado.php';

    function marcarError(input, divError, mensaje) {
        if (input) input.classList.add('is-invalid');
        if (divError) {
            divError.textContent = mensaje;
            divError.style.display = 'block';
        }
        return false;
    }

    function limpiarError(input, divError) {
        if (input) input.classList.remove('is-invalid');
        if (divError) {
            divError.textContent = '';
            divError.style.display = 'none';
        }
        return true;
    }

    function cargarRazasPorEspecie() {
        const espEl = document.getElementById('id_especie');
        const idEspecie = espEl.value;
        const selectRaza = document.getElementById('id_raza');
        const imgRef = document.getElementById('foto_referencia_raza');

        limpiarError(espEl, document.getElementById('error-id_especie'));
        if (imgRef) imgRef.src = '/RUPE/assets/fotos/Mascota.jpg';

        if (!idEspecie) return;

        selectRaza.innerHTML = '<option value="" selected disabled>Cargando razas...</option>';
        selectRaza.disabled = true;

        fetch(urlInvitadoCtrl + '?action=getRazas&id_especie=' + encodeURIComponent(idEspecie))
            .then(function(res) {
                return res.json();
            })
            .then(function(datos) {
                selectRaza.innerHTML = '<option value="" selected disabled>Seleccione raza...</option>';
                if (Array.isArray(datos)) {
                    datos.forEach(function(r) {
                        const opt = document.createElement('option');
                        opt.value = r.id_catalogo;
                        opt.textContent = r.nom_raza;
                        opt.dataset.foto = r.foto || '/RUPE/assets/fotos/Mascota.jpg';
                        selectRaza.appendChild(opt);
                    });
                }
                selectRaza.disabled = false;
            })
            .catch(function() {
                selectRaza.innerHTML = '<option value="" selected disabled>Error al cargar razas</option>';
                selectRaza.disabled = false;
            });
    }

    function mostrarFotoCatalogo() {
        const selectRaza = document.getElementById('id_raza');
        const imgRef = document.getElementById('foto_referencia_raza');
        limpiarError(selectRaza, document.getElementById('error-id_raza'));

        const optSeleccionada = selectRaza.options[selectRaza.selectedIndex];
        let rutaFoto = (optSeleccionada && optSeleccionada.dataset && optSeleccionada.dataset.foto) ?
            optSeleccionada.dataset.foto.trim() :
            '/RUPE/assets/fotos/Mascota.jpg';

        if (rutaFoto && !rutaFoto.startsWith('/') && !rutaFoto.startsWith('http')) {
            rutaFoto = '/RUPE/' + rutaFoto.replace(/^\.?\//, '');
        }
        if (imgRef) {
            imgRef.src = rutaFoto || '/RUPE/assets/fotos/Mascota.jpg';
        }
    }

    function buscarPorCP() {
        const cpEl = document.getElementById('codigo_postal');
        cpEl.value = cpEl.value.replace(/\D/g, '').slice(0, 5);
        const cp = cpEl.value;
        const msg = document.getElementById('msg-cp');

        if (cp.length !== 5) return;
        limpiarError(cpEl, document.getElementById('error-cp'));

        msg.textContent = 'Buscando...';
        fetch(urlInvitadoCtrl + '?action=getColoniasPorCP&cp=' + encodeURIComponent(cp))
            .then(function(res) {
                return res.json();
            })
            .then(function(datos) {
                if (Array.isArray(datos) && datos.length > 0) {
                    const primero = datos[0];
                    const estEl = document.getElementById('estado_id');
                    estEl.value = primero.id_estado;
                    limpiarError(estEl, document.getElementById('error-estado'));

                    const selectMun = document.getElementById('municipio_id');
                    selectMun.innerHTML = '';
                    const optMun = document.createElement('option');
                    optMun.value = primero.id_alcaldia;
                    optMun.dataset.nombre = primero.alcaldia_mpio;
                    optMun.textContent = primero.alcaldia_mpio;
                    optMun.selected = true;
                    selectMun.appendChild(optMun);
                    selectMun.disabled = false;
                    limpiarError(selectMun, document.getElementById('error-municipio'));

                    const selectCol = document.getElementById('colonia_nombre');
                    selectCol.innerHTML = '<option value="" selected disabled>Seleccione colonia...</option>';
                    datos.forEach(function(c) {
                        const opt = document.createElement('option');
                        opt.value = c.nombre_col;
                        opt.textContent = c.nombre_col;
                        opt.dataset.cp = c.codigo_postal;
                        selectCol.appendChild(opt);
                    });
                    selectCol.disabled = false;
                    msg.textContent = 'Ubicación encontrada';
                    msg.className = 'form-text text-success small fw-bold';
                } else {
                    msg.textContent = 'CP no encontrado';
                    msg.className = 'form-text text-danger small';
                }
            });
    }

    function cargarMunicipios() {
        const estEl = document.getElementById('estado_id');
        const estadoId = estEl.value;
        limpiarError(estEl, document.getElementById('error-estado'));

        const selectMun = document.getElementById('municipio_id');
        const selectCol = document.getElementById('colonia_nombre');

        selectMun.innerHTML = '<option value="" selected disabled>Cargando...</option>';
        selectMun.disabled = true;
        selectCol.innerHTML = '<option value="" selected disabled>Seleccione municipio...</option>';
        selectCol.disabled = true;

        fetch(urlInvitadoCtrl + '?action=getMunicipios&estado_id=' + encodeURIComponent(estadoId))
            .then(function(res) {
                return res.json();
            })
            .then(function(datos) {
                selectMun.innerHTML = '<option value="" selected disabled>Seleccione municipio...</option>';
                if (Array.isArray(datos)) {
                    datos.forEach(function(m) {
                        const opt = document.createElement('option');
                        opt.value = m.id;
                        opt.textContent = m.nombre;
                        opt.dataset.nombre = m.nombre;
                        selectMun.appendChild(opt);
                    });
                }
                selectMun.disabled = false;
            });
    }

    function cargarColoniasPorMunicipio() {
        const selectMun = document.getElementById('municipio_id');
        limpiarError(selectMun, document.getElementById('error-municipio'));

        const optSel = selectMun.options[selectMun.selectedIndex];
        const nombreAlcaldia = (optSel && optSel.dataset && optSel.dataset.nombre) ? optSel.dataset.nombre : '';
        const selectCol = document.getElementById('colonia_nombre');

        selectCol.innerHTML = '<option value="" selected disabled>Cargando colonias...</option>';
        selectCol.disabled = true;

        fetch(urlInvitadoCtrl + '?action=getColoniasPorMunicipio&alcaldia_nombre=' + encodeURIComponent(nombreAlcaldia))
            .then(function(res) {
                return res.json();
            })
            .then(function(datos) {
                selectCol.innerHTML = '<option value="" selected disabled>Seleccione colonia...</option>';
                if (Array.isArray(datos)) {
                    datos.forEach(function(c) {
                        const opt = document.createElement('option');
                        opt.value = c.nombre_col;
                        opt.textContent = c.nombre_col;
                        opt.dataset.cp = c.codigo_postal;
                        selectCol.appendChild(opt);
                    });
                }
                selectCol.disabled = false;
            });
    }

    function completarCPDesdeColonia() {
        const selectCol = document.getElementById('colonia_nombre');
        limpiarError(selectCol, document.getElementById('error-colonia'));

        const optSel = selectCol.options[selectCol.selectedIndex];
        const cp = (optSel && optSel.dataset && optSel.dataset.cp) ? optSel.dataset.cp : '';
        if (cp) {
            const cpEl = document.getElementById('codigo_postal');
            cpEl.value = String(cp).padStart(5, '0');
            limpiarError(cpEl, document.getElementById('error-cp'));
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formReporteInvitado');
        const nombreMascota = document.getElementById('nombre');
        const especie = document.getElementById('id_especie');
        const raza = document.getElementById('id_raza');
        const sexo = document.getElementById('id_sexos');
        const edad = document.getElementById('edad');
        const peso = document.getElementById('peso_aprox');
        const color = document.getElementById('color');
        const tamano = document.getElementById('tamano');
        const senas = document.getElementById('sena_particular');
        const foto = document.getElementById('foto');
        const fecha = document.getElementById('fecha');
        const hora = document.getElementById('hora');
        const cp = document.getElementById('codigo_postal');
        const estado = document.getElementById('estado_id');
        const municipio = document.getElementById('municipio_id');
        const colonia = document.getElementById('colonia_nombre');
        const calle = document.getElementById('calle');
        const entreCalle = document.getElementById('entre_calle');
        const yCalle = document.getElementById('y_calle');
        const comentarios = document.getElementById('comentarios');
        const nombreInv = document.getElementById('nombre_invitado');
        const telInv = document.getElementById('telefono_invitado');

        function validarNombreMascota(vacio = false) {
            const val = nombreMascota.value.trim();
            const err = document.getElementById('error-nombre');
            if (val === '') {
                return vacio ? marcarError(nombreMascota, err, 'Ingresa el nombre de la mascota.') : limpiarError(nombreMascota, err);
            }
            if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/.test(val) || /(.)\1{2,}/i.test(val)) {
                return marcarError(nombreMascota, err, 'Usa solo letras y espacios reales.');
            }
            return limpiarError(nombreMascota, err);
        }

        function validarSelect(el, errId, msg) {
            const err = document.getElementById(errId);
            return el.value ? limpiarError(el, err) : marcarError(el, err, msg);
        }

        // OPCIONAL: Edad (solo valida si el usuario escribe algo)
        function validarEdadOpcional() {
            const val = edad.value.trim();
            const err = document.getElementById('error-edad');
            if (val === '') return limpiarError(edad, err);
            const num = Number(val);
            if (!Number.isInteger(num) || num < 0 || num > 30) {
                return marcarError(edad, err, 'Ingresa una edad entera entre 0 y 30 años.');
            }
            return limpiarError(edad, err);
        }

        // OPCIONAL: Peso aproximado (solo valida si el usuario escribe algo)
        function validarPesoOpcional() {
            const val = peso.value.trim();
            const err = document.getElementById('error-peso_aprox');
            if (val === '') return limpiarError(peso, err);
            const num = Number(val);
            if (isNaN(num) || num < 0.5 || num > 120) {
                return marcarError(peso, err, 'Ingresa un peso válido entre 0.5 y 120 kg.');
            }
            return limpiarError(peso, err);
        }

        function validarSenas(vacio = false) {
            const val = senas.value.trim();
            const err = document.getElementById('error-senas');
            if (val === '') {
                return vacio ? marcarError(senas, err, 'Describe las señas particulares de la mascota.') : limpiarError(senas, err);
            }
            const palabras = val.match(/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/g) || [];
            if (val.length < 6 || palabras.length < 2 || /(.)\1{3,}/i.test(val)) {
                return marcarError(senas, err, 'Describe al menos dos palabras reales (ej. Collar rojo, mancha blanca).');
            }
            return limpiarError(senas, err);
        }

        function validarFoto(vacio = false) {
            const err = document.getElementById('error-foto');
            if (!foto.files || foto.files.length === 0) {
                return vacio ? marcarError(foto, err, 'La fotografía de la mascota es obligatoria.') : limpiarError(foto, err);
            }
            const archivo = foto.files[0];
            if (!['image/jpeg', 'image/png'].includes(archivo.type)) {
                return marcarError(foto, err, 'Solo se aceptan imágenes JPG o PNG.');
            }
            if (archivo.size > 2 * 1024 * 1024) {
                return marcarError(foto, err, 'La imagen no debe superar los 2 MB.');
            }
            return limpiarError(foto, err);
        }

        function validarFechaHora() {
            const errF = document.getElementById('error-fecha');
            const errH = document.getElementById('error-hora');
            const hoy = new Date();
            const yyyy = hoy.getFullYear();
            const mm = String(hoy.getMonth() + 1).padStart(2, '0');
            const dd = String(hoy.getDate()).padStart(2, '0');
            const fechaHoy = yyyy + '-' + mm + '-' + dd;

            let okF = true;
            if (!fecha.value || fecha.value < '2026-01-01' || fecha.value > fechaHoy) {
                okF = marcarError(fecha, errF, 'Selecciona una fecha válida (no futura).');
            } else {
                limpiarError(fecha, errF);
            }

            let okH = true;
            if (!hora.value) {
                okH = marcarError(hora, errH, 'Ingresa la hora aproximada.');
            } else if (fecha.value === fechaHoy) {
                const horaActual = String(hoy.getHours()).padStart(2, '0') + ':' + String(hoy.getMinutes()).padStart(2, '0');
                if (hora.value > horaActual) {
                    okH = marcarError(hora, errH, 'La hora no puede ser mayor a la hora actual.');
                } else {
                    limpiarError(hora, errH);
                }
            } else {
                limpiarError(hora, errH);
            }
            return okF && okH;
        }

        function validarCalleCampo(el, errId, obligatoria = false) {
            const val = el.value.trim();
            const err = document.getElementById(errId);
            if (val === '') {
                return obligatoria ? marcarError(el, err, 'Ingresa la calle donde se extravió.') : limpiarError(el, err);
            }
            if (!/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.]+$/.test(val) || /(.)\1{3,}/i.test(val)) {
                return marcarError(el, err, 'Nombre de calle no válido (sin símbolos especiales).');
            }
            return limpiarError(el, err);
        }

        function validarComentarios() {
            const val = comentarios.value.trim();
            const err = document.getElementById('error-comentarios');
            if (val === '') return limpiarError(comentarios, err);
            const palabras = val.match(/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/g) || [];
            if (val.length < 8 || palabras.length < 2 || /(.)\1{3,}/i.test(val)) {
                return marcarError(comentarios, err, 'Escribe detalles reales con al menos dos palabras.');
            }
            return limpiarError(comentarios, err);
        }

        function validarNombreInvitado(vacio = false) {
            const val = nombreInv.value.trim();
            const err = document.getElementById('error-nombre-invitado');
            if (val === '') {
                return vacio ? marcarError(nombreInv, err, 'Ingresa tu nombre completo.') : limpiarError(nombreInv, err);
            }
            const palabras = val.split(/\s+/).filter(Boolean);
            if (palabras.length < 2 || !/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/.test(val) || /(.)\1{2,}/i.test(val)) {
                return marcarError(nombreInv, err, 'Ingresa nombre y apellido reales (solo letras).');
            }
            return limpiarError(nombreInv, err);
        }

        function validarTelefono(vacio = false) {
            telInv.value = telInv.value.replace(/\D/g, '').slice(0, 10);
            const val = telInv.value;
            const err = document.getElementById('error-telefono');
            if (val === '') {
                return vacio ? marcarError(telInv, err, 'Ingresa tu teléfono de 10 dígitos.') : limpiarError(telInv, err);
            }
            if (val.length !== 10 || /^(\d)\1{9}$/.test(val)) {
                return marcarError(telInv, err, 'Ingresa un número telefónico válido de 10 dígitos.');
            }
            return limpiarError(telInv, err);
        }

        // Eventos en tiempo real
        nombreMascota.addEventListener('blur', function() {
            validarNombreMascota(true);
        });
        nombreMascota.addEventListener('input', function() {
            validarNombreMascota(false);
        });
        sexo.addEventListener('change', function() {
            validarSelect(sexo, 'error-sexo', 'Selecciona el sexo.');
        });
        edad.addEventListener('blur', validarEdadOpcional);
        edad.addEventListener('input', validarEdadOpcional);
        peso.addEventListener('blur', validarPesoOpcional);
        peso.addEventListener('input', validarPesoOpcional);
        color.addEventListener('change', function() {
            validarSelect(color, 'error-color', 'Selecciona el color.');
        });
        tamano.addEventListener('change', function() {
            validarSelect(tamano, 'error-tamano', 'Selecciona el tamaño.');
        });
        senas.addEventListener('blur', function() {
            validarSenas(true);
        });
        senas.addEventListener('input', function() {
            validarSenas(false);
        });
        foto.addEventListener('change', function() {
            validarFoto(true);
        });
        fecha.addEventListener('change', validarFechaHora);
        hora.addEventListener('change', validarFechaHora);
        calle.addEventListener('blur', function() {
            validarCalleCampo(calle, 'error-calle', true);
        });
        calle.addEventListener('input', function() {
            validarCalleCampo(calle, 'error-calle', false);
        });
        entreCalle.addEventListener('blur', function() {
            validarCalleCampo(entreCalle, 'error-entre-calle', false);
        });
        yCalle.addEventListener('blur', function() {
            validarCalleCampo(yCalle, 'error-y-calle', false);
        });
        comentarios.addEventListener('blur', validarComentarios);
        nombreInv.addEventListener('blur', function() {
            validarNombreInvitado(true);
        });
        nombreInv.addEventListener('input', function() {
            validarNombreInvitado(false);
        });
        telInv.addEventListener('input', function() {
            validarTelefono(false);
        });
        telInv.addEventListener('blur', function() {
            validarTelefono(true);
        });

        let envioConfirmado = false;

        form.addEventListener('submit', function(e) {
            if (envioConfirmado) return;
            e.preventDefault();

            const ok1 = validarNombreMascota(true);
            const ok2 = validarSelect(especie, 'error-id_especie', 'Selecciona la especie.');
            const ok3 = validarSelect(raza, 'error-id_raza', 'Selecciona la raza.');
            const ok4 = validarSelect(sexo, 'error-sexo', 'Selecciona el sexo.');
            const ok5 = validarEdadOpcional();
            const ok6 = validarPesoOpcional();
            const ok7 = validarSelect(color, 'error-color', 'Selecciona el color.');
            const ok8 = validarSelect(tamano, 'error-tamano', 'Selecciona el tamaño.');
            const ok9 = validarSenas(true);
            const ok10 = validarFoto(true);
            const ok11 = validarFechaHora();
            const ok12 = /^\d{5}$/.test(cp.value) ?
                limpiarError(cp, document.getElementById('error-cp')) :
                marcarError(cp, document.getElementById('error-cp'), 'Ingresa un Código Postal de 5 dígitos.');
            const ok13 = validarSelect(estado, 'error-estado', 'Selecciona el estado.');
            const ok14 = validarSelect(municipio, 'error-municipio', 'Selecciona el municipio.');
            const ok15 = validarSelect(colonia, 'error-colonia', 'Selecciona la colonia.');
            const ok16 = validarCalleCampo(calle, 'error-calle', true);
            const ok17 = validarCalleCampo(entreCalle, 'error-entre-calle', false);
            const ok18 = validarCalleCampo(yCalle, 'error-y-calle', false);
            const ok19 = validarComentarios();
            const ok20 = validarNombreInvitado(true);
            const ok21 = validarTelefono(true);

            if (!ok1 || !ok2 || !ok3 || !ok4 || !ok5 || !ok6 || !ok7 || !ok8 || !ok9 || !ok10 ||
                !ok11 || !ok12 || !ok13 || !ok14 || !ok15 || !ok16 || !ok17 || !ok18 || !ok19 || !ok20 || !ok21) {
                const primerInvalido = form.querySelector('.is-invalid');
                if (primerInvalido) primerInvalido.focus();
                return;
            }

            const modalEl = document.getElementById('modalConfirmarInvitado');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                envioConfirmado = true;
                HTMLFormElement.prototype.submit.call(form);
            }
        });

        const btnConfirmar = document.getElementById('btnConfirmarEnvioInvitado');
        if (btnConfirmar) {
            btnConfirmar.addEventListener('click', function() {
                envioConfirmado = true;
                HTMLFormElement.prototype.submit.call(form);
            });
        }
    });
</script>