<?php
if (!isset($listaEspecies) || !isset($listaSexos) || !isset($listaEstados)) {
    require_once __DIR__ . '/../../modelos/reporteinvitado.php';
    require_once __DIR__ . '/../../modelos/personal.php';

    $modeloInv = new Reporteinvitado();
    $modeloPer = new Personal();

    $listaEspecies = $listaEspecies ?? $modeloInv->obtenerEspecies();
    $listaSexos    = $listaSexos    ?? $modeloInv->obtenerSexos();
    $listaEstados  = $listaEstados  ?? ($modeloPer->obtenerEstados() ?? []);
}
?>

<main class="container py-3" style="margin-top: 20px;">
    <section class="pt-1">
        <div class="col-lg-10 mx-auto">
            <div class="p-3 mb-4 text-black rounded-3 shadow-sm" style="background-color: #75b0d7;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h3 class="fw-bold mb-1" style="color: #0F4264;">Reportar Mascota Extraviada (Sin Cuenta)</h3>
                        <p class="mb-0 small">Completa los datos de tu mascota y el lugar donde se extravió para generar tu folio oficial y cartel con código QR.</p>
                    </div>
                    <a href="/RUPE2/index.php" class="btn btn-light btn-sm fw-bold shadow-sm">Regresar al Inicio</a>
                </div>
            </div>

            <form id="formReporteInvitado" action="/RUPE2/controladores/reporteinvitado.php" method="POST" enctype="multipart/form-data" novalidate>

                <!-- formulario mascota -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom py-2">
                        <h5 class="fw-bold mb-0" style="color: #065688;">1. Datos de la Mascota</h5>
                    </div>
                    <div class="card-body p-4">
                        <!-- 1ra linea del formulario mascota -->
                        <div class="row g-3 mb-3 aling-items-start">
                            <div class="col-md-3">
                                <label for="nombre_mascota" class="form-label">Nombre de su Mascota <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nombre_mascota" name="nombre_mascota" placeholder="Pequitas" maxlength="50" required>
                                <div id="error_nombre_mascota" class="text-danger small mt-1" style="display:none;">
                                    Solo se permiten letras y espacios.
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="id_especie" class="form-label fw-semibold">Especie<span class="text-danger">*</span></label>
                                <select id="id_especie" name="id_especie" class="form-select" onchange="cargarRazasPorEspecie()" required>
                                    <option value="" <?= empty($mascota['id_especie']) ? 'selected' : '' ?> disabled>Seleccione especie</option>
                                    <?php if (!empty($listaEspecies)): ?>
                                        <?php foreach ($listaEspecies as $esp): ?>
                                            <option value="<?= $esp['id_especie'] ?>" <?= (isset($mascota['id_especie']) && $mascota['id_especie'] == $esp['id_especie']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($esp['nom_especie']) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div id="error_id_especie" class="text-danger small mt-1" style="display:none;">
                                    La especie es obligatoria antes de continuar.
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="id_catalogos" class="form-label fw-semibold">Razas<span class="text-danger">*</span></label>
                                <select id="id_catalogos" name="id_catalogos" class="form-select" data-raza="<?= htmlspecialchars($mascota['id_catalogos'] ?? '') ?>" disabled onchange="mostrarFotoCatalogo()" required>
                                    <option value="" selected disabled>Seleccione raza...</option>
                                </select>
                                <div id="error_id_catalogos" class="text-danger small mt-1 invalid-feedback" style="display:none;">
                                    La raza es obligatoria antes de continuar.
                                </div>
                            </div>

                            <div class="col-md-2 text-center">
                                <label class="form-label fw-semibold d-block small mb-1">Referencia raza</label>
                                <img id="img-referencia-raza"
                                    src="/RUPE2/assets/fotos/Mascota.jpg"
                                    onerror="this.onerror=null; this.src='/RUPE2/assets/fotos/Mascota.jpg';"
                                    alt="Referencia de raza"
                                    class="img-thumbnail shadow-sm"
                                    style="width: 72px; height: 72px; object-fit: cover;">
                            </div>
                        </div>

                        <!-- 2da línea del formulario mascota -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-2">
                                <label for="id_sexos" class="form-label fw-semibold">Sexo <span class="text-danger">*</span></label>
                                <select id="id_sexos" name="id_sexos" class="form-select" required>
                                    <option value="" <?= empty($mascota['id_sexos']) ? 'selected' : '' ?> disabled>Seleccione...</option>
                                    <?php if (!empty($listaSexos)): ?>
                                        <?php foreach ($listaSexos as $s): ?>
                                            <option value="<?= $s['id_sexo_masc'] ?>" <?= (isset($mascota['id_sexos']) && $mascota['id_sexos'] == $s['id_sexo_masc']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($s['sexos']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div id="error_id_sexos" class="text-danger small mt-1" style="display:none;">
                                    Seleccione el sexo de la mascota.
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="color" class="form-label fw-semibold">Color <span class="text-danger">*</span></label>
                                <?php
                                $colores = [
                                    'negro',
                                    'blanco',
                                    'café / chocolate',
                                    'miel / dorado / beige',
                                    'gris / plata',
                                    'rojizo / canela',
                                    'negro con blanco',
                                    'café con blanco',
                                    'miel con blanco',
                                    'negro con café (fuego)',
                                    'atigrado',
                                    'tricolor',
                                    'manchado / pinto'
                                ];
                                $colorGuardado = $mascota['color'] ?? '';
                                ?>
                                <select id="color" name="color" class="form-select" required>
                                    <option value="" <?= empty($colorGuardado) ? 'selected' : '' ?> disabled>Seleccione color</option>
                                    <?php foreach ($colores as $c): ?>
                                        <option value="<?= $c ?>" <?= ($colorGuardado === $c) ? 'selected' : '' ?>><?= $c ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="error_color" class="text-danger small mt-1" style="display:none;">
                                    Seleccione el color de la mascota.
                                </div>
                            </div>

                            <div class="col-md-3">
                                <label for="tamano" class="form-label fw-semibold">Tamaño <span class="text-danger">*</span></label>
                                <?php
                                $tamanos = ['grande', 'mediano', 'pequeño'];
                                $tamanoGuardado = $mascota['tamano'] ?? '';
                                ?>
                                <select id="tamano" name="tamano" class="form-select" required>
                                    <option value="" <?= empty($tamanoGuardado) ? 'selected' : '' ?> disabled>Seleccione...</option>
                                    <?php foreach ($tamanos as $t): ?>
                                        <option value="<?= $t ?>" <?= ($tamanoGuardado === $t) ? 'selected' : '' ?>><?= $t ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="error_tamano" class="text-danger small mt-1" style="display:none;">
                                    Seleccione el tamaño de la mascota.
                                </div>
                            </div>

                            <div class="col-md-2">
                                <label for="peso_aprox" class="form-label fw-semibold">Peso (kg)</label>
                                <input type="number" class="form-control" id="peso_aprox" name="peso_aprox" min="0.1" max="120" step="0.1"
                                    placeholder="Ej. 12.5" value="<?= htmlspecialchars($mascota['peso_aprox'] ?? ''); ?>">
                                <div id="error_peso_aprox" class="text-danger small mt-1" style="display:none;">
                                    Ingrese un peso válido.
                                </div>
                            </div>

                            <div class="col-md-2">
                                <label for="edad" class="form-label fw-semibold">Edad (años)</label>
                                <input type="number" class="form-control" id="edad" name="edad" min="0" max="30" step="0.5"
                                    placeholder="0 - 30" value="<?= htmlspecialchars($mascota['edad'] ?? ''); ?>">
                                <div id="error_edad" class="text-danger small mt-1" style="display:none;">
                                    Ingrese una edad válida.
                                </div>
                            </div>
                        </div>

                        <!--3ra línea del formulario mascota -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="sena_particular" class="form-label fw-semibold">Señas particulares de su Mascota<span class="text-danger">*</span></label>
                                <textarea class="form-control" id="sena_particular" name="sena_particular" rows="4" maxlength="250" style="max-height: 150px; resize:vertical;" oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"
                                    placeholder="Describa a su mascota: manchas, cicatrices, collar que usa, etc. Todo detalle que ayude a identificarlo" required><?= htmlspecialchars($mascota['sena_particular'] ?? ''); ?></textarea>
                                <div id="error_sena_particular" class="text-danger small" style="display:none;">
                                    No se permiten caracteres especiales. Máximo 250 caracteres.
                                </div>
                                <div id="contador-senas" class="form-text ms-auto">0 / 250 caracteres</div>
                            </div>

                            <div class="col-md-6">
                                <label for="foto" class="form-label fw-semibold">Fotografía de la mascota <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                                <div id="error_foto" class="text-danger small mt-1" style="display:none;">
                                    La fotografía de la mascota es obligatoria.
                                </div>
                                <div class="form-text small">Aparecerá en el cartel de búsqueda (JPG, PNG, máx. 8MB).</div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 2: LUGAR Y FECHA DEL EXTRAVÍO -->
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-header bg-white border-bottom py-2">
                            <h5 class="fw-bold mb-0" style="color: #065688;">2. Lugar y Fecha del Extravío</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fecha" class="form-label fw-semibold">Fecha en que se extravió <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha" name="fecha" min="2026-01-01" max="<?= date('Y-m-d') ?>" required>
                                    <div id="error_fecha" class="text-danger small mt-1" style="display:none;">
                                        Indique una fecha válida.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="hora" class="form-label fw-semibold">Hora aproximada <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" id="hora" name="hora" required>
                                    <div id="error_hora" class="text-danger small mt-1" style="display:none;">
                                        Indique la hora aproximada del extravío.
                                    </div>
                                </div>
                            </div>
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
                                    <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" maxlength="5"
                                        placeholder="Ej. 06700" oninput="buscarPorCP()">
                                    <div id="msg-cp" class="form-text text-muted small">5 dígitos para autocompletar</div>
                                    <div id="error_codigo_postal" class="text-danger small mt-1" style="display:none;">
                                        Ingrese un código postal válido de 5 dígitos.
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label for="estado_id" class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                                    <select id="estado_id" name="estado_id" class="form-select" onchange="cargarMunicipios()" required>
                                        <option value="" selected disabled>Seleccione...</option>
                                        <?php foreach ($listaEstados as $est): ?>
                                            <option value="<?= $est['id'] ?>"><?= htmlspecialchars($est['nombre']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div id="error_estado_id" class="text-danger small mt-1" style="display:none;">
                                        Seleccione el estado donde se extravió.
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label for="municipio_id" class="form-label fw-semibold">Municipio / Alcaldía <span class="text-danger">*</span></label>
                                    <select id="municipio_id" name="municipio_id" class="form-select" onchange="cargarColoniasPorMunicipio()" disabled required>
                                        <option value="" selected disabled>Seleccione estado...</option>
                                    </select>
                                    <div id="error_municipio_id" class="text-danger small mt-1" style="display:none;">
                                        Seleccione el municipio o alcaldía.
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label for="colonia_nombre" class="form-label fw-semibold">Colonia <span class="text-danger">*</span></label>
                                    <select id="colonia_nombre" name="colonia_nombre" class="form-select" onchange="completarCPDesdeColonia()" disabled required>
                                        <option value="" selected disabled>Seleccione municipio...</option>
                                    </select>
                                    <div id="error_colonia_nombre" class="text-danger small mt-1" style="display:none;">
                                        Seleccione la colonia.
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="calle" class="form-label fw-semibold">Calle donde se extravió <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="calle" name="calle" maxlength="100" required>
                                    <div id="error_calle" class="text-danger small mt-1" style="display:none;">
                                        Ingrese el nombre real de la calle (mínimo 4 caracteres).
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="entre_calle" class="form-label fw-semibold">Entre calle</label>
                                    <input type="text" class="form-control" id="entre_calle" name="entre_calle" maxlength="100">
                                    <div id="error_entre_calle" class="text-danger small mt-1" style="display:none;">
                                        Ingrese un nombre de calle válido (sin símbolos ni letras repetidas).
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="y_calle" class="form-label fw-semibold">Y calle</label>
                                    <input type="text" class="form-control" id="y_calle" name="y_calle" maxlength="100">
                                    <div id="error_y_calle" class="text-danger small mt-1" style="display:none;">
                                        Ingrese un nombre de calle válido (sin símbolos ni letras repetidas).
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label for="comentarios" class="form-label fw-semibold">Detalles adicionales del extravío</label>
                                <textarea class="form-control" id="comentarios" name="comentarios" rows="2" maxlength="300"
                                    placeholder="Ej. Se asustó con cohetes y corrió rumbo al parque..."></textarea>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <div id="error_comentarios" class="text-danger small" style="display:none;">
                                        Escriba palabras reales sin símbolos especiales ni letras repetidas.
                                    </div>
                                    <div id="contador-comentarios" class="form-text small ms-auto">0 / 300 caracteres</div>
                                </div>
                            </div>

                            <!-- BLOQUE 3: DATOS DE CONTACTO DEL RESPONSABLE -->
                            <div class="card border-0 shadow-sm rounded-3 mb-4">
                                <div class="card-header bg-white border-bottom py-2">
                                    <h5 class="fw-bold mb-0" style="color: #065688;">3. Datos de Contacto del Responsable</h5>
                                </div>
                                <div class="card-body p-4">
                                    <p class="small text-muted mb-3">
                                        Por seguridad y privacidad, tu teléfono <strong>no</strong> aparecerá impreso en el cartel público; se resguarda en el sistema para el seguimiento de tu folio.
                                    </p>
                                    <div class="row g-3">
                                        <div class="col-md-7">
                                            <label for="nombre_invitado" class="form-label fw-semibold">Nombre completo <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="nombre_invitado" name="nombre_invitado" maxlength="60" required>
                                            <div id="error_nombre_invitado" class="text-danger small mt-1" style="display:none;">
                                                Ingrese su nombre completo (nombre y apellido, solo letras).
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <label for="telefono_invitado" class="form-label fw-semibold">Teléfono de contacto (10 dígitos) <span class="text-danger">*</span></label>
                                            <input type="tel" class="form-control" id="telefono_invitado" name="telefono_invitado"
                                                maxlength="10" pattern="[0-9]{10}" placeholder="Ej. 5512345678"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                            <div id="error_telefono_invitado" class="text-danger small mt-1" style="display:none;">
                                                Ingrese un teléfono válido de 10 dígitos reales.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- BOTONES DE ACCIÓN -->
                            <div class="row g-3 mb-5">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-lg w-100 fw-bold shadow-sm" style="background-color: #75b0d7;">
                                        Generar Reporte
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="/RUPE2/index.php" class="btn btn-outline-secondary btn-lg w-100 fw-bold shadow-sm">
                                        Cancelar y Regresar
                                    </a>
                                </div>
                            </div>

            </form>
        </div>
    </section>
    <!-- Modal de Confirmación antes de Generar Reporte -->
    <div class="modal fade" id="modalConfirmarReporteInvitado" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header py-2 text-white" style="background-color: #387ba7;">
                    <h6 class="modal-title fw-bold mb-0">Confirmar reporte</h6>
                    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center py-3 px-3">
                    <p class="small mb-0 text-dark">
                        ¿Confirmas que los datos de tu mascota y de contacto son correctos para generar el reporte de extravío y su cartel con código QR?
                    </p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Revisar datos</button>
                    <button type="button" id="btnConfirmarEnvioInvitado" class="btn btn-sm px-3 fw-bold text-white bg-danger">
                        Sí, generar reporte
                    </button>
                </div>
            </div>
        </div>
    </div>

</main>
<script>
    const urlInvitadoCtrl = '/RUPE2/controladores/reporteinvitado.php';
    const formReporteInvitado = document.getElementById('formReporteInvitado');
    let envioConfirmado = false;
    let ultimoCPConsultado = '';

    // 1. Validar nombre de la mascota
    const inputNombre = document.getElementById('nombre_mascota');
    const errorNombre = document.getElementById('error_nombre_mascota');

    if (inputNombre && errorNombre) {
        const regexLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/;
        const alMenosUnaLetra = /[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]/;

        const formatearNombre = (texto) => {
            return texto
                .toLocaleLowerCase('es-MX')
                .replace(/(^|\s)([a-záéíóúñü])/g, (m, esp, letra) => esp + letra.toLocaleUpperCase('es-MX'));
        };

        inputNombre.addEventListener('input', function() {
            const valor = this.value;
            if (valor === '') {
                this.classList.remove('is-invalid');
                errorNombre.style.display = 'none';
                return;
            }
            if (!regexLetras.test(valor) || !alMenosUnaLetra.test(valor)) {
                this.classList.add('is-invalid');
                errorNombre.textContent = 'Solo se permiten letras y espacios (no números ni símbolos).';
                errorNombre.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                errorNombre.style.display = 'none';
                const posCursor = this.selectionStart;
                this.value = formatearNombre(valor);
                this.setSelectionRange(posCursor, posCursor);
            }
        });

        inputNombre.addEventListener('blur', function() {
            const valorCorrecto = this.value.trim();
            if (valorCorrecto === '') {
                this.value = '';
                return;
            }
            if (!regexLetras.test(valorCorrecto) || !alMenosUnaLetra.test(valorCorrecto)) {
                this.classList.add('is-invalid');
                errorNombre.textContent = 'Valores no válidos: solo se permiten letras.';
                errorNombre.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                errorNombre.style.display = 'none';
                this.value = formatearNombre(valorCorrecto);
            }
        });

                inputNombre.addEventListener('blur', function () {
            const valorCorrecto = this.value.trim();
            if (valorCorrecto === '') {
                this.value = '';
                this.classList.add('is-invalid');
                errorNombre.textContent = 'El nombre de la mascota es obligatorio.';
                errorNombre.style.display = 'block';
                return;
            }
            if (!regexLetras.test(valorCorrecto) || !alMenosUnaLetra.test(valorCorrecto)) {
                this.classList.add('is-invalid');
                errorNombre.textContent = 'Valores no válidos: solo se permiten letras y espacios.';
                errorNombre.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                errorNombre.style.display = 'none';
                this.value = formatearNombre(valorCorrecto);
            }
        });
    }

    // 2. Cargar razas y foto de catálogo al seleccionar especie
    function cargarRazasPorEspecie() {
        const selectEspecie = document.getElementById('id_especie');
        const errorEspecie = document.getElementById('error_id_especie');
        const especieId = selectEspecie.value;
        const selectRaza = document.getElementById('id_catalogos');
        const razaGuardada = selectRaza.dataset.raza || '';

        if (especieId !== '') {
            selectEspecie.classList.remove('is-invalid');
            if (errorEspecie) errorEspecie.style.display = 'none';
        }

        selectRaza.innerHTML = '<option value="" selected disabled>Cargando razas...</option>';
        selectRaza.disabled = true;

        if (!especieId) return;

        fetch(`${urlInvitadoCtrl}?action=getRazas&especie_id=${encodeURIComponent(especieId)}`)
            .then(res => res.json())
            .then(razas => {
                selectRaza.innerHTML = '<option value="" selected disabled>Seleccione una raza...</option>';
                if (Array.isArray(razas) && razas.length > 0) {
                    razas.forEach(r => {
                        const option = document.createElement('option');
                        option.value = r.id_catalogo || r.id_raza;
                        option.textContent = r.nom_raza;
                        option.dataset.foto = r.foto || '/RUPE2/assets/fotos/Mascota.jpg';

                        if (razaGuardada && String(r.id_catalogo) === String(razaGuardada)) {
                            option.selected = true;
                        }
                        selectRaza.appendChild(option);
                    });
                    selectRaza.disabled = false;
                    selectRaza.classList.remove('is-invalid');
                    mostrarFotoCatalogo();

                    if (!razaGuardada) {
                        setTimeout(() => selectRaza.focus(), 100);
                    }
                } else {
                    selectRaza.innerHTML = '<option value="" selected disabled>No hay razas registradas</option>';
                }
            })
            .catch(err => {
                console.error('Error al cargar razas:', err);
                selectRaza.innerHTML = '<option value="" selected disabled>Error al cargar razas</option>';
            });
    }

    function mostrarFotoCatalogo() {
        const selectRaza = document.getElementById('id_catalogos');
        const imgRef = document.getElementById('img-referencia-raza');
        if (!selectRaza || !imgRef) return;

        const opcion = selectRaza.options[selectRaza.selectedIndex];
        const rutaDefecto = '/RUPE2/assets/fotos/Mascota.jpg';

        imgRef.onerror = function() {
            this.onerror = null;
            this.src = rutaDefecto;
        };

        let fotoCatalogo = (opcion && opcion.dataset.foto) ? opcion.dataset.foto : rutaDefecto;
        if (fotoCatalogo && !fotoCatalogo.startsWith('/RUPE2/')) {
            fotoCatalogo = '/RUPE2/' + fotoCatalogo.replace(/^\/?(RUPE\/)?/, '');
        }
        imgRef.src = fotoCatalogo;
    }
        // Validar Especie y Raza al salir sin seleccionar o al intentar avanzar
    const selEspecieVal = document.getElementById('id_especie');
    const errEspecieVal = document.getElementById('error_id_especie');
    const selRazaVal = document.getElementById('id_catalogos');
    const errRazaVal = document.getElementById('error_id_catalogos');

    if (selEspecieVal) {
        selEspecieVal.addEventListener('blur', function () {
            if (!this.value) {
                this.classList.add('is-invalid');
                if (errEspecieVal) {
                    errEspecieVal.textContent = 'La especie es obligatoria.';
                    errEspecieVal.style.display = 'block';
                }
            }
        });

        selEspecieVal.addEventListener('change', function () {
            if (this.value !== '') {
                this.classList.remove('is-invalid');
                if (errEspecieVal) errEspecieVal.style.display = 'none';
            }
        });
    }

    if (selRazaVal) {
        // Si hacen clic en el contenedor de Raza mientras sigue deshabilitado, marca Especie en rojo
        selRazaVal.parentElement?.addEventListener('click', function () {
            if (selRazaVal.disabled && selEspecieVal && !selEspecieVal.value) {
                selEspecieVal.classList.add('is-invalid');
                if (errEspecieVal) {
                    errEspecieVal.textContent = 'Seleccione primero una especie para habilitar las razas.';
                    errEspecieVal.style.display = 'block';
                }
            }
        });

        selRazaVal.addEventListener('blur', function () {
            if (!this.disabled && !this.value) {
                this.classList.add('is-invalid');
                if (errRazaVal) {
                    errRazaVal.textContent = 'La raza es obligatoria.';
                    errRazaVal.style.display = 'block';
                }
            }
        });

        selRazaVal.addEventListener('change', function () {
            if (this.value !== '') {
                this.classList.remove('is-invalid');
                if (errRazaVal) errRazaVal.style.display = 'none';
            }
        });
    }


    // 3. Validar Sexo, Color y Tamaño
    [{
            id: 'id_sexos',
            msg: 'Seleccione el sexo de la mascota.'
        },
        {
            id: 'color',
            msg: 'Seleccione el color de la mascota.'
        },
        {
            id: 'tamano',
            msg: 'Seleccione el tamaño de la mascota.'
        }
    ].forEach(item => {
        const select = document.getElementById(item.id);
        const errorDiv = document.getElementById('error_' + item.id);
        if (!select) return;

        select.addEventListener('blur', function() {
            if (this.value === '') {
                this.classList.add('is-invalid');
                if (errorDiv) {
                    errorDiv.textContent = item.msg;
                    errorDiv.style.display = 'block';
                }
            }
        });

        select.addEventListener('change', function() {
            if (this.value !== '') {
                this.classList.remove('is-invalid');
                if (errorDiv) errorDiv.style.display = 'none';
            }
        });
    });

    // 4. Edad y Peso OPCIONALES (solo validan rango si el usuario escribe un número)
    const inputEdad = document.getElementById('edad');
    const errorEdad = document.getElementById('error_edad');
    if (inputEdad) {
        inputEdad.addEventListener('keydown', e => {
            if (['-', '+', 'e', 'E', '.', ','].includes(e.key)) e.preventDefault();
        });
        const validarEdadOpcional = () => {
            const val = inputEdad.value.trim();
            if (val === '') {
                inputEdad.classList.remove('is-invalid');
                if (errorEdad) errorEdad.style.display = 'none';
                return true;
            }
            const num = parseInt(val, 10);
            if (isNaN(num) || num < 0 || num > 30) {
                inputEdad.classList.add('is-invalid');
                if (errorEdad) {
                    errorEdad.textContent = 'La edad debe ser entre 0 y 30 años.';
                    errorEdad.style.display = 'block';
                }
                return false;
            }
            inputEdad.classList.remove('is-invalid');
            if (errorEdad) errorEdad.style.display = 'none';
            return true;
        };
        inputEdad.addEventListener('input', validarEdadOpcional);
        inputEdad.addEventListener('blur', validarEdadOpcional);
    }

    const inputPesoMasc = document.getElementById('peso_aprox');
    const errorPesoMasc = document.getElementById('error_peso_aprox');
    if (inputPesoMasc) {
        inputPesoMasc.addEventListener('keydown', e => {
            if (['-', '+', 'e', 'E'].includes(e.key)) e.preventDefault();
        });
        const validarPesoOpcional = () => {
            const val = inputPesoMasc.value.trim();
            if (val === '') {
                inputPesoMasc.classList.remove('is-invalid');
                if (errorPesoMasc) errorPesoMasc.style.display = 'none';
                return true;
            }
            const num = parseFloat(val);
            if (isNaN(num) || num < 0.1 || num > 120) {
                inputPesoMasc.classList.add('is-invalid');
                if (errorPesoMasc) {
                    errorPesoMasc.textContent = 'Ingrese un peso válido entre 0.1 y 120 kg.';
                    errorPesoMasc.style.display = 'block';
                }
                return false;
            }
            inputPesoMasc.classList.remove('is-invalid');
            if (errorPesoMasc) errorPesoMasc.style.display = 'none';
            return true;
        };
        inputPesoMasc.addEventListener('input', validarPesoOpcional);
        inputPesoMasc.addEventListener('blur', validarPesoOpcional);
    }
    // 5. Validar Señas Particulares
    const inputSenasMasc = document.getElementById('sena_particular');
    const errorSenasMasc = document.getElementById('error_sena_particular');
    const contadorSenas = document.getElementById('contador-senas');

    if (inputSenasMasc) {
        const regexPermitidosSenas = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()-]+$/;
        const regexSignosContinuos = /[.,;:()-]{2,}/;
        const regexRepetidos = /([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/i;
        const regexPalabrasPegadas = /[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/;

        const palabrasVocal = (texto) => {
            const palabras = texto.match(/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/g) || [];
            return palabras.filter(p => /[aeiouáéíóúü]/i.test(p)).length >= 2;
        };

        const actualizarContadorSenas = () => {
            if (contadorSenas) {
                const actual = inputSenasMasc.value.length;
                contadorSenas.textContent = `${actual} / 250 caracteres`;
                contadorSenas.classList.toggle('text-danger', actual >= 250);
            }
        };
        actualizarContadorSenas();

        const validarSenas = (mostrarSiVacio = false) => {
            const val = inputSenasMasc.value;
            const valTrim = val.trim();

            if (valTrim === '') {
                if (mostrarSiVacio) {
                    inputSenasMasc.classList.add('is-invalid');
                    if (errorSenasMasc) {
                        errorSenasMasc.textContent = 'Las señas particulares son obligatorias.';
                        errorSenasMasc.style.display = 'block';
                    }
                } else {
                    inputSenasMasc.classList.remove('is-invalid');
                    if (errorSenasMasc) errorSenasMasc.style.display = 'none';
                }
                return false;
            }
            if (!regexPermitidosSenas.test(val) || regexSignosContinuos.test(val) || regexRepetidos.test(valTrim) || regexPalabrasPegadas.test(valTrim)) {
                inputSenasMasc.classList.add('is-invalid');
                if (errorSenasMasc) {
                    errorSenasMasc.textContent = 'Describa señas reales sin símbolos especiales ni letras repetidas.';
                    errorSenasMasc.style.display = 'block';
                }
                return false;
            }
            if (mostrarSiVacio && (valTrim.length < 8 || !palabrasVocal(valTrim))) {
                inputSenasMasc.classList.add('is-invalid');
                if (errorSenasMasc) {
                    errorSenasMasc.textContent = 'Describa las señas con al menos dos palabras reales.';
                    errorSenasMasc.style.display = 'block';
                }
                return false;
            }
            inputSenasMasc.classList.remove('is-invalid');
            if (errorSenasMasc) errorSenasMasc.style.display = 'none';
            return true;
        };

        inputSenasMasc.addEventListener('input', function() {
            if (/\s{2,}/.test(this.value)) {
                const pos = this.selectionStart;
                this.value = this.value.replace(/\s{2,}/g, ' ');
                this.setSelectionRange(pos - 1, pos - 1);
            }
            actualizarContadorSenas();
            validarSenas(false);
        });

        inputSenasMasc.addEventListener('blur', function() {
            this.value = this.value.trim();
            actualizarContadorSenas();
            if (validarSenas(true)) {
                this.value = this.value
                    .toLocaleLowerCase('es-MX')
                    .replace(/(^\s*|[.!?]\s+)([a-záéíóúñü])/g, (m, inicio, letra) => inicio + letra.toLocaleUpperCase('es-MX'));
            }
        });
    }

    // 6. Validar fotografía obligatoria (JPG/PNG real por bytes, máx. 2MB)
    const inputFotoReporte = document.getElementById('foto');
    const errorFotoReporte = document.getElementById('error_foto');

    function fotoObligatoria(ejecutarAvance = false) {
        if (!inputFotoReporte || !errorFotoReporte) return true;

        inputFotoReporte.classList.remove('is-invalid');
        errorFotoReporte.style.display = 'none';

        if (!inputFotoReporte.files || !inputFotoReporte.files[0]) {
            inputFotoReporte.classList.add('is-invalid');
            errorFotoReporte.textContent = 'La fotografía de la mascota es obligatoria.';
            errorFotoReporte.style.display = 'block';
            return false;
        }

        const archivo = inputFotoReporte.files[0];
        const permitidos = ['image/jpeg', 'image/png'];
        const extValida = /\.(jpg|jpeg|png)$/i.test(archivo.name);

        if (!permitidos.includes(archivo.type) || !extValida) {
            inputFotoReporte.classList.add('is-invalid');
            errorFotoReporte.textContent = 'Formato no permitido. Solo se aceptan imágenes JPG y PNG.';
            errorFotoReporte.style.display = 'block';
            inputFotoReporte.value = '';
            return false;
        }

        if (archivo.size > 2 * 1024 * 1024) {
            inputFotoReporte.classList.add('is-invalid');
            errorFotoReporte.textContent = 'La fotografía supera el máximo permitido de 2MB.';
            errorFotoReporte.style.display = 'block';
            inputFotoReporte.value = '';
            return false;
        }

        // Validación real de cabecera binaria (Magic Bytes)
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
                errorFotoReporte.textContent = 'El archivo no es una imagen JPG o PNG válida.';
                errorFotoReporte.style.display = 'block';
                inputFotoReporte.value = '';
                return;
            }

            if (ejecutarAvance) {
                const sig = document.getElementById('fecha') || document.getElementById('codigo_postal');
                if (sig) sig.focus();
            }
        };
        lector.readAsArrayBuffer(archivo.slice(0, 4));

        return true;
    }

    if (inputFotoReporte) {
        inputFotoReporte.addEventListener('change', () => fotoObligatoria(true));
        inputFotoReporte.addEventListener('blur', () => fotoObligatoria(false));
    }

    // 7. Ubicación SEPOMEX (CP, Estado, Municipio y Colonia con restricción CDMX / Edomex)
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
        if (val.trim() === '') {
            cpInput.classList.add('is-invalid');
            errorDiv.textContent = 'El Código Postal es obligatorio.';
            errorDiv.style.display = 'block';
            if (msgCp) msgCp.textContent = 'Escriba 5 dígitos para autocompletar';
            restaurarControlesUbicacion();
            return;
        }

        if (/[^0-9]/.test(val)) {
            mostrarErrorCP('Solo se permiten números del 0 al 9 (sin letras ni símbolos).');
            restaurarControlesUbicacion();
            return;
        }

        if (val.length < 5) {
            mostrarErrorCP(`El Código Postal debe tener 5 dígitos (lleva ${val.length}).`);
            restaurarControlesUbicacion();
            return;
        }

        cpInput.classList.remove('is-invalid');
        errorDiv.style.display = 'none';
        if (msgCp) msgCp.textContent = 'Buscando CP...';
        selectColonia.innerHTML = '<option value="">Cargando...</option>';
        selectColonia.disabled = true;

        fetch(`${urlInvitadoCtrl}?action=getColoniasPorCP&cp=${val}`)
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data) && data.length > 0) {
                    const primerRegistro = data[0];
                    const nombreEstado = primerRegistro.nombre_edo ? primerRegistro.nombre_edo.trim() : '';
                    const alcaldiaTarget = primerRegistro.alcaldia_mpio ? primerRegistro.alcaldia_mpio.trim() : '';

                    if (nombreEstado !== 'Ciudad de México' && nombreEstado !== 'México') {
                        mostrarErrorCP('RUPE solo opera en Ciudad de México y Estado de México.');
                        restaurarControlesUbicacion();
                        return;
                    }

                    selectEstado.value = primerRegistro.id_estado;
                    selectEstado.classList.remove('is-invalid');
                    selectEstado.style.pointerEvents = 'none';
                    selectEstado.style.backgroundColor = '#e9ecef';

                    fetch(`${urlInvitadoCtrl}?action=getMunicipios&estado_id=${primerRegistro.id_estado}`)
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
            if (this.value.trim() === '' || this.value.length < 5 || !selectCol || selectCol.options.length <= 1) {
                buscarPorCP();
            }
        });
    }

    function cargarMunicipios() {
        const estadoId = document.getElementById('estado_id').value;
        const selectMun = document.getElementById('municipio_id');
        const selectCol = document.getElementById('colonia_nombre');

        selectMun.innerHTML = '<option value="" selected disabled>Cargando...</option>';
        selectMun.disabled = true;
        selectCol.innerHTML = '<option value="" selected disabled>Seleccione municipio...</option>';
        selectCol.disabled = true;

        fetch(`${urlInvitadoCtrl}?action=getMunicipios&estado_id=${estadoId}`)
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

    function cargarColoniasPorMunicipio() {
        const selectMun = document.getElementById('municipio_id');
        const opcionMun = selectMun.options[selectMun.selectedIndex];
        const nombreAlcaldia = opcionMun ? (opcionMun.dataset.nombre || opcionMun.textContent) : '';
        const selectCol = document.getElementById('colonia_nombre');

        selectCol.innerHTML = '<option value="" selected disabled>Cargando colonias...</option>';
        selectCol.disabled = true;

        fetch(`${urlInvitadoCtrl}?action=getColoniasPorMunicipio&alcaldia_nombre=${encodeURIComponent(nombreAlcaldia)}`)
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
            const inputCalle = document.getElementById('calle');
            if (inputCalle) {
                setTimeout(() => inputCalle.focus(), 50);
            }
        }
    }

        // Marcar Estado, Municipio y Colonia en rojo al salir sin seleccionar
    [
        { id: 'estado_id', msg: 'El estado es obligatorio.' },
        { id: 'municipio_id', msg: 'El municipio o alcaldía es obligatorio.' },
        { id: 'colonia_nombre', msg: 'La colonia es obligatoria.' }
    ].forEach(item => {
        const sel = document.getElementById(item.id);
        const err = document.getElementById('error_' + item.id);
        if (!sel) return;

        sel.addEventListener('blur', function () {
            if (!this.disabled && !this.value) {
                this.classList.add('is-invalid');
                if (err) {
                    err.textContent = item.msg;
                    err.style.display = 'block';
                }
            }
        });

        sel.addEventListener('change', function () {
            if (this.value !== '') {
                this.classList.remove('is-invalid');
                if (err) err.style.display = 'none';
            }
        });
    });

    // 8. Validación de Calles (calle obligatoria; entre_calle y y_calle opcionales)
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

    // 9. Comentarios adicionales del extravío (opcionales, máx. 300 caracteres)
    const inputComentarios = document.getElementById('comentarios');
    const errorComentarios = document.getElementById('error_comentarios');
    const contadorComentarios = document.getElementById('contador-comentarios');

    if (inputComentarios && errorComentarios) {
        const regexPermitidos = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()-]+$/;
        const regexSignos = /[.,;:()-]{2,}/;
        const regexRepetidos = /([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/i;
        const regexPegados = /[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/;

        const palabrasConVocal = (texto) => {
            const palabras = texto.match(/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/g) || [];
            return palabras.filter(p => /[aeiouáéíóúü]/i.test(p)).length >= 2;
        };

        const actualizarContador = () => {
            if (contadorComentarios) {
                const len = inputComentarios.value.length;
                contadorComentarios.textContent = `${len} / 300 caracteres`;
                contadorComentarios.classList.toggle('text-danger', len >= 300);
            }
        };
        actualizarContador();

        const validarComentarios = (esBlur = false) => {
            const val = inputComentarios.value;
            const valTrim = val.trim();

            if (valTrim === '') {
                inputComentarios.classList.remove('is-invalid');
                errorComentarios.style.display = 'none';
                return true;
            }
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
                errorComentarios.textContent = 'No repita la misma letra o número varias veces seguida.';
                errorComentarios.style.display = 'block';
                return false;
            }
            if (regexPegados.test(valTrim)) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'Separe las palabras con espacios.';
                errorComentarios.style.display = 'block';
                return false;
            }
            if (/^[\d\s.,;:()-]+$/.test(valTrim) || /\d{5,}/.test(valTrim)) {
                inputComentarios.classList.add('is-invalid');
                errorComentarios.textContent = 'No escriba solo números o cifras largas.';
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

        inputComentarios.addEventListener('keydown', function(e) {
            if ((e.key === 'Enter' && !e.shiftKey) || e.key === 'Tab') {
                e.preventDefault();
                this.value = this.value.trim();
                actualizarContador();
                if (validarComentarios(true)) {
                    if (this.value !== '') {
                        this.value = this.value
                            .toLocaleLowerCase('es-MX')
                            .replace(/(^\s*|[.!?]\s+)([a-záéíóúñü])/g, (m, inicio, letra) => inicio + letra.toLocaleUpperCase('es-MX'));
                    }
                    document.getElementById('nombre_invitado')?.focus();
                }
            }
        });

        inputComentarios.addEventListener('input', () => {
            actualizarContador();
            validarComentarios(false);
        });

        inputComentarios.addEventListener('blur', () => {
            inputComentarios.value = inputComentarios.value.trim();
            actualizarContador();
            if (validarComentarios(true) && inputComentarios.value !== '') {
                inputComentarios.value = inputComentarios.value
                    .toLocaleLowerCase('es-MX')
                    .replace(/(^\s*|[.!?]\s+)([a-záéíóúñü])/g, (m, inicio, letra) => inicio + letra.toLocaleUpperCase('es-MX'));
            }
        });
    }

    // 10. Validación de Fecha, Hora, Contacto del Responsable y Envío con Modal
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
                    errorFecha.textContent = 'La fecha del extravío es obligatoria.';
                    errorFecha.style.display = 'block';
                }
                return false;
            }
            const anio = parseInt(val.split('-')[0], 10);
            if (isNaN(anio) || anio < 2026 || val < fechaMinima) {
                inputFecha.classList.add('is-invalid');
                if (errorFecha) {
                    errorFecha.textContent = 'La fecha no puede ser anterior al 01/01/2026.';
                    errorFecha.style.display = 'block';
                }
                return false;
            }
            if (val > fechaMaxima) {
                inputFecha.classList.add('is-invalid');
                if (errorFecha) {
                    errorFecha.textContent = 'La fecha de extravío no puede ser mayor al día de hoy.';
                    errorFecha.style.display = 'block';
                }
                return false;
            }
            inputFecha.classList.remove('is-invalid');
            if (errorFecha) errorFecha.style.display = 'none';
            if (avanzar && val.length === 10) siguienteCampo(inputFecha);
            return true;
        };
        inputFecha.addEventListener('input', () => validarFecha(true));
        inputFecha.addEventListener('change', () => validarFecha(true));
        inputFecha.addEventListener('blur', () => validarFecha(false));
    }
        const inputHoraReporte = document.getElementById('hora');
    const errorHoraReporte = document.getElementById('error_hora');
    if (inputHoraReporte) {
        const validarHoraReporte = (esBlur = false, avanzar = false) => {
            const valHora = inputHoraReporte.value;
            const valFecha = document.getElementById('fecha')?.value || '';

            if (!valHora || !/^([01]\d|2[0-3]):[0-5]\d$/.test(valHora)) {
                if (esBlur || inputHoraReporte.validity.badInput) {
                    inputHoraReporte.classList.add('is-invalid');
                    if (errorHoraReporte) {
                        errorHoraReporte.textContent = valHora === '' 
                        ? 'La hora aproximada del extravío es obligatoria'
                        : 'Ingrese una hora válida completa.';
                        errorHoraReporte.style.display = 'block';
                    }
                }
                return false;
            }
            const ahora = new Date();
            const hoyLocal = ahora.getFullYear() + '-' + String(ahora.getMonth() + 1).padStart(2, '0') + '-' + String(ahora.getDate()).padStart(2, '0');
            if (valFecha === hoyLocal) {
                const horaActual = String(ahora.getHours()).padStart(2, '0') + ':' + String(ahora.getMinutes()).padStart(2, '0');
                if (valHora > horaActual) {
                    inputHoraReporte.classList.add('is-invalid');
                    if (errorHoraReporte) {
                        errorHoraReporte.textContent = 'Si el extravío fue hoy, la hora no puede ser mayor a la actual.';
                        errorHoraReporte.style.display = 'block';
                    }
                    return false;
                }
            }
            inputHoraReporte.classList.remove('is-invalid');
            if (errorHoraReporte) errorHoraReporte.style.display = 'none';
            if (avanzar && valHora.length === 5) siguienteCampo(inputHoraReporte);
            return true;
        };
        inputHoraReporte.addEventListener('input', () => validarHoraReporte(false));
        inputHoraReporte.addEventListener('change', () => validarHoraReporte(true, true));
        inputHoraReporte.addEventListener('blur', () => validarHoraReporte(true));
    }

    // Bloque 3: Nombre completo y Teléfono del responsable
    const inputNomInv = document.getElementById('nombre_invitado');
    const errorNomInv = document.getElementById('error_nombre_invitado');
    if (inputNomInv) {
        const validarNomInv = (esBlur = false) => {
            const val = inputNomInv.value.trim().replace(/\s{2,}/g, ' ');
            if (val === '') {
                if (esBlur) {
                    inputNomInv.classList.add('is-invalid');
                    if (errorNomInv) {
                        errorNomInv.textContent = 'Su nombre completo es obligatorio.';
                        errorNomInv.style.display = 'block';
                    }
                }
                return false;
            }
            const palabras = val.split(' ').filter(Boolean);
            const soloLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/.test(val);
            const sinRepetidos = !/([a-zA-ZáéíóúÁÉÍÓÚñÑüÜ])\1{2,}/i.test(val);
            if (!soloLetras || !sinRepetidos || (esBlur && palabras.length < 2)) {
                inputNomInv.classList.add('is-invalid');
                if (errorNomInv) {
                    errorNomInv.textContent = 'Ingrese nombre y apellido reales (solo letras, mínimo 2 palabras).';
                    errorNomInv.style.display = 'block';
                }
                return false;
            }
            inputNomInv.classList.remove('is-invalid');
            if (errorNomInv) errorNomInv.style.display = 'none';
            if (esBlur) {
                inputNomInv.value = val.toLocaleLowerCase('es-MX').replace(/(^|\s)([a-záéíóúñü])/g, (m, esp, l) => esp + l.toLocaleUpperCase('es-MX'));
            }
            return true;
        };
        inputNomInv.addEventListener('input', () => validarNomInv(false));
        inputNomInv.addEventListener('blur', () => validarNomInv(true));
    }

    const inputTelInv = document.getElementById('telefono_invitado');
    const errorTelInv = document.getElementById('error_telefono_invitado');
    if (inputTelInv) {
        const validarTelInv = (esBlur = false) => {
            const tel = inputTelInv.value.replace(/\D/g, '');
            if (tel === '') {
                if (esBlur) {
                    inputTelInv.classList.add('is-invalid');
                    if (errorTelInv) {
                        errorTelInv.textContent = 'El teléfono de contacto es obligatorio.';
                        errorTelInv.style.display = 'block';
                    }
                }
                return false;
            }
            if ((esBlur && tel.length !== 10) || /^(\d)\1{9}$/.test(tel)) {
                inputTelInv.classList.add('is-invalid');
                if (errorTelInv) {
                    errorTelInv.textContent = 'Ingrese un teléfono válido de 10 dígitos.';
                    errorTelInv.style.display = 'block';
                }
                return false;
            }
            if (tel.length === 10) {
                inputTelInv.classList.remove('is-invalid');
                if (errorTelInv) errorTelInv.style.display = 'none';
                return true;
            }
            return false;
        };
        inputTelInv.addEventListener('input', () => validarTelInv(false));
        inputTelInv.addEventListener('blur', () => validarTelInv(true));
    }

    function siguienteCampo(elementoActual) {
        const formulario = elementoActual.closest('form');
        if (!formulario) return;
        const campos = Array.from(formulario.querySelectorAll('input:not([type="hidden"]), select, textarea'))
            .filter(el => !el.disabled && el.offsetParent !== null);
        const indice = campos.indexOf(elementoActual);
        if (indice > -1 && indice + 1 < campos.length) {
            setTimeout(() => campos[indice + 1].focus(), 80);
        }
    }

    if (formReporteInvitado) {
        formReporteInvitado.addEventListener('submit', function (e) {
            if (envioConfirmado) return;
            e.preventDefault();

            let valido = true;
            let primerInvalido = null;

            if (typeof fotoObligatoria === 'function' && !fotoObligatoria(false)) {
                valido = false;
                primerInvalido = document.getElementById('foto');
            }

            this.querySelectorAll('input:not([type="hidden"]):not([type="file"]), textarea').forEach(campo => {
                campo.dispatchEvent(new Event('blur'));
            });

            this.querySelectorAll('input:not([type="hidden"]), select, textarea').forEach(campo => {
                if (campo.id === 'foto') return;
                const obligatorioVacio = campo.hasAttribute('required') && (!campo.value || campo.value.trim() === '');
                const errDiv = document.getElementById('error_' + campo.id);

                if (obligatorioVacio || campo.classList.contains('is-invalid')) {
                    campo.classList.add('is-invalid');
                    if (errDiv) errDiv.style.display = 'block';
                    valido = false;
                    if (!primerInvalido) primerInvalido = campo;
                }
            });

            if (!valido) {
                if (primerInvalido) {
                    if (primerInvalido.disabled) {
                        document.getElementById('codigo_postal')?.focus();
                    } else {
                        primerInvalido.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        primerInvalido.focus();
                    }
                }
                return;
            }

            const modalConfirmEl = document.getElementById('modalConfirmarReporteInvitado');
            if (modalConfirmEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalConfirmEl).show();
            } else if (confirm('¿Desea guardar el reporte de extravío?')) {
                document.getElementById('id_catalogos').disabled = false;
                envioConfirmado = true;
                HTMLFormElement.prototype.submit.call(formReporteInvitado);
            }
        });

        const btnConfirmar = document.getElementById('btnConfirmarEnvioInvitado');
        if (btnConfirmar) {
            btnConfirmar.addEventListener('click', function () {
                const selRaza = document.getElementById('id_catalogos');
                const selMun = document.getElementById('municipio_id');
                if (selRaza) selRaza.disabled = false;
                if (selMun) selMun.disabled = false;
                envioConfirmado = true;
                HTMLFormElement.prototype.submit.call(formReporteInvitado);
            });
        }
    }
</script>
