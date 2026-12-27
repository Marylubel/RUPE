<?php $urlRegreso = !empty($_SESSION['id_usuario']) ? '/RUPE/index.php?c=perfilusuario&a=Inicio' : '/RUPE/index.php'; ?>

<main class="container py-3 mt-0">
    <section class="pt-3">
        <div class="col-lg-8 mx-auto">

            <?php if (empty($reporte)): ?>
                <div class="alert alert-warning text-center p-5 shadow-sm rounded-3">
                    <h4 class="fw-bold">Reporte no encontrado o ya finalizado</h4>
                    <p class="mb-3">El código QR escaneado no corresponde a un reporte de extravío activo en el sistema RUPE.</p>
                    <a href="<?= $urlRegreso ?>" class="btn btn-primary fw-bold">
                        <?= !empty($_SESSION['id_usuario']) ? 'Regresar a mi Perfil' : 'Ir al Inicio de RUPE' ?>
                    </a>
                </div>
            <?php elseif ($reporte['estado_reporte'] === 'recuperado'): ?>
                <div class="alert alert-success text-center p-5 shadow-sm rounded-3">
                    <h3 class="fw-bold">¡Buenas noticias! Esta mascota ya fue localizada</h3>
                    <p class="mb-3">El dueño de <strong><?= htmlspecialchars($reporte['nombre_mascota']) ?></strong> ya marcó este reporte como recuperado. ¡Gracias por tu interés en ayudar!</p>
                    <a href="<?= $urlRegreso ?>" class="btn btn-success fw-bold">
                        <?= !empty($_SESSION['id_usuario']) ? 'Regresar a mi Perfil' : 'Ir al Inicio de RUPE' ?>
                    </a>
                </div>
            <?php else: ?>
                <?php
                $folioFormateado = "RUPE-" . str_pad($reporte['id_reporte'], 4, '0', STR_PAD_LEFT);

                // Normaliza rutas eliminando /RUPE/ si quedó guardado así desde localhost
                $rutaRep  = !empty($reporte['foto_reporte']) ? '/' . ltrim(str_replace('/RUPE/', '/', $reporte['foto_reporte']), '/') : '';
                $rutaMasc = !empty($reporte['foto_mascota']) ? '/' . ltrim(str_replace('/RUPE/', '/', $reporte['foto_mascota']), '/') : '';

                $fotoMascota = $rutaRep !== '' ? $rutaRep : ($rutaMasc !== '' ? $rutaMasc : '/assets/fotos/Mascota.jpg');

                $old = $_SESSION['form_localizacion_old'] ?? [];
                unset($_SESSION['form_localizacion_old']);
                $resguardoOld = ($old['en_resguardo'] ?? '0') === '1';
                ?>

                <!-- Encabezado de Alerta -->
                <div class="p-3 mb-4 bg-danger text-white rounded-3 shadow-sm text-center">
                    <h3 class="fw-bold mb-1">¡Gracias por ayudar a localizarla!</h3>
                    <p class="mb-0 small">Folio de búsqueda: <strong><?= $folioFormateado ?></strong></p>
                </div>

                <!-- Ficha resumida de identificación de la mascota -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-4 col-sm-3 text-center">
                                <img src="<?= htmlspecialchars($fotoMascota) ?>"
                                    onerror="this.onerror=null; this.src='/assets/fotos/Mascota.jpg'" ;
                                    alt="<?= htmlspecialchars($reporte['nombre_mascota']) ?>"
                                    class="img-fluid rounded border shadow-sm"
                                    style="height: 120px; width: 120px; object-fit: cover;">
                            </div>
                            <div class="col-8 col-sm-9">
                                <h4 class="fw-bold text-danger mb-1"><?= htmlspecialchars($reporte['nombre_mascota'] ?: 'Mascota Extraviada') ?></h4>
                                <p class="small text-muted mb-1">
                                    <strong><?= htmlspecialchars(($reporte['nom_especie'] ?? '') . ' • ' . ($reporte['nom_raza'] ?? '')) ?></strong>
                                    (<?= htmlspecialchars($reporte['sexos'] ?? '') ?>, Color: <?= htmlspecialchars($reporte['color'] ?? '-') ?>)
                                </p>
                                <?php if (!empty($reporte['sena_particular'])): ?>
                                    <p class="small mb-0"><strong>Señas:</strong> <?= htmlspecialchars($reporte['sena_particular']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulario exclusivo para el ciudadano que localizó a la mascota -->
                <div class="card border-0 shadow-sm rounded-3 mb-5">
                    <div class="card-header bg-white border-bottom py-2">
                        <h5 class="fw-bold mb-0" style="color: #0f4264;">Reportar Ubicación de la Mascota</h5>
                    </div>
                    <div class="card-body p-4">
                        <form id="form-localizacion-qr" action="/RUPE/controladores/localizacion.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id_reporte_padre" value="<?= $reporte['id_reporte'] ?>">

                            <!-- Tipo de reporte -->
                            <div class="mb-3 p-3 bg-light border rounded-3">
                                <label class="form-label fw-bold d-block mb-2">¿Tienes a la mascota en tu resguardo actualmente? <span class="text-danger">*</span></label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="en_resguardo" id="resguardo_no" value="0" <?= !$resguardoOld ? 'checked' : '' ?> required onchange="alternarCamposContacto()">
                                    <label class="form-check-label fw-semibold text-secondary" for="resguardo_no">
                                        No, solo fue un avistamiento (no requiere tus datos personales)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="en_resguardo" id="resguardo_si" value="1" <?= $resguardoOld ? 'checked' : '' ?> required onchange="alternarCamposContacto()">
                                    <label class="form-check-label fw-semibold" style="color: #065688;" for="resguardo_si">
                                        Sí, la tengo resguardada conmigo (ingresar datos de contacto)
                                    </label>
                                </div>
                            </div>

                            <!-- 2. Nombre completo y teléfono de contacto (aparece encima de la calle al marcar Resguardo) -->
                            <div id="bloque-contacto-resguardo" class="row g-3 mb-3 p-3 border border-success-subtle bg-success-subtle bg-opacity-10 rounded-3 <?= $resguardoOld ? '' : 'd-none' ?>">
                                <div class="col-12 mb-1">
                                    <span class="small fw-bold" style="color: #065688;">Datos de contacto para que el dueño pueda comunicarse contigo:</span>
                                </div>
                                <div class="col-md-7">
                                    <label for="nombre_invitado" class="form-label fw-bold">Tu nombre completo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombre_invitado" name="nombre_invitado" maxlength="60"
                                        value="<?= htmlspecialchars($old['nombre_invitado'] ?? '') ?>"
                                        placeholder="Ej. María González Pérez">
                                    <div id="error_nombre_invitado" class="text-danger small mt-1" style="display:none;"></div>
                                </div>
                                <div class="col-md-5">
                                    <label for="telefono_invitado" class="form-label fw-bold">Teléfono de contacto (10 dígitos) <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="telefono_invitado" name="telefono_invitado"
                                        value="<?= htmlspecialchars($old['telefono_invitado'] ?? '') ?>"
                                        maxlength="10" pattern="[0-9]{10}" placeholder="Ej. 5512345678"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    <div id="error_telefono_invitado" class="text-danger small mt-1" style="display:none;"></div>
                                </div>
                            </div>
                            <!-- 3. Calle donde se localizó -->
                            <div class="mb-3">
                                <label for="calle" class="form-label fw-bold">Calle y referencias donde la viste o localizaste <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="calle" name="calle" maxlength="120"
                                    value="<?= htmlspecialchars($old['calle'] ?? '') ?>"
                                    placeholder="Ej. Calle Hidalgo #120, esquina con Morelos, frente al parque..." required>
                                <div id="error_calle" class="text-danger small mt-1" style="display:none;"></div>
                            </div>


                            <!-- Fotografía de evidencia: TUS DOS BOTONES ORIGINALES -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Fotografía de la mascota <span class="text-muted fw-normal small">(opcional)</span></label>

                                <!-- Sin capture="environment" para que Android no mate la pestaña por falta de RAM -->
                                <input type="file" class="visually-hidden" id="foto_camara" name="foto" accept="image/*" capture onchange="seleccionarEvidencia(this, 'foto_galeria')">
                                <input type="file" class="visually-hidden" id="foto_galeria" name="foto" accept="image/jpeg,image/png,image/webp" onchange="seleccionarEvidencia(this, 'foto_camara')">

                                <!-- Usa <label for="..."> en lugar de <button onclick="..."> para que el navegador móvil nunca bloquee la apertura de cámara -->
                                <div class="d-flex flex-wrap gap-2">
                                    <label for="foto_camara" class="btn btn-outline-primary btn-sm fw-semibold mb-0" style="cursor: pointer;">
                                        <i class="bi bi-camera-fill me-1"></i> Tomar foto con cámara
                                    </label>
                                    <label for="foto_galeria" class="btn btn-outline-secondary btn-sm fw-semibold mb-0" style="cursor: pointer;">
                                        <i class="bi bi-image me-1"></i> Subir desde galería / archivo
                                    </label>
                                    <button type="button" id="btn_quitar_foto" class="btn btn-outline-danger btn-sm d-none" onclick="quitarEvidencia()">
                                        <i class="bi bi-trash me-1"></i> Quitar
                                    </button>
                                </div>

                                <div class="form-text small">Puedes tomar una foto con tu cámara o seleccionarla de tu galería (máx. 8MB).</div>
                                <div id="aviso_foto_lista" class="text-success small fw-semibold mt-1" style="display:none;"></div>
                                <div id="error_foto" class="text-danger small mt-1" style="display:none;"></div>
                            </div>

                            <!-- Comentarios -->
                            <div class="mb-4">
                                <label for="comentarios" class="form-label fw-semibold">Observaciones adicionales <span class="text-muted fw-normal small">(opcional)</span></label>
                                <textarea class="form-control" id="comentarios" name="comentarios" rows="2" maxlength="300"
                                    placeholder="Ej. Iba caminando hacia el sur, parece cansada pero tranquila..."><?= htmlspecialchars($old['comentarios'] ?? '') ?></textarea>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <div id="error_comentarios" class="text-danger small" style="display:none;"></div>
                                    <div id="contador_comentarios" class="form-text small ms-auto">0 / 300 caracteres</div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" id="btnEnviarLocalizacion" class="btn btn-sm fw-bold text-dark w-50 d-flex align-items-center justify-content-center" style="background-color: #75b0d7;">
                                    Enviar Reporte de Avistamiento
                                </button>
                                <a href="/RUPE/index.php" class="btn btn-outline-secondary btn-sm fw-bold w-50 d-flex align-items-center justify-content-center">
                                    Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<script>
    function alternarCamposContacto() {
        const radioSi = document.getElementById('resguardo_si');
        const bloque = document.getElementById('bloque-contacto-resguardo');
        const inpNombre = document.getElementById('nombre_invitado');
        const inpTelefono = document.getElementById('telefono_invitado');
        const errNombre = document.getElementById('error_nombre_invitado');
        const errTelefono = document.getElementById('error_telefono_invitado');
        const btnEnviar = document.getElementById('btnEnviarLocalizacion');

        if (!radioSi || !bloque || !inpNombre || !inpTelefono) return;

        if (radioSi.checked) {
            bloque.classList.remove('d-none');
            inpNombre.setAttribute('required', 'required');
            inpTelefono.setAttribute('required', 'required');
            if (btnEnviar) btnEnviar.textContent = 'Enviar Reporte de Resguardo';
        } else {
            bloque.classList.add('d-none');
            inpNombre.removeAttribute('required');
            inpTelefono.removeAttribute('required');
            inpNombre.value = '';
            inpTelefono.value = '';
            inpNombre.classList.remove('is-invalid');
            inpTelefono.classList.remove('is-invalid');
            if (errNombre) errNombre.style.display = 'none';
            if (errTelefono) errTelefono.style.display = 'none';
            if (btnEnviar) btnEnviar.textContent = 'Enviar Reporte de Avistamiento';
        }
    }


    function seleccionarEvidencia(inputActivo, idOtroInput) {
        const otroInput = document.getElementById(idOtroInput);
        const errorDiv = document.getElementById('error_foto');
        const avisoDiv = document.getElementById('aviso_foto_lista');
        const btnQuitar = document.getElementById('btn_quitar_foto');

        if (errorDiv) errorDiv.style.display = 'none';
        if (avisoDiv) avisoDiv.style.display = 'none';

        if (!inputActivo.files || !inputActivo.files[0]) return;

        const archivo = inputActivo.files[0];

        if (!archivo.type.startsWith('image/')) {
            if (errorDiv) {
                errorDiv.textContent = 'El archivo seleccionado no es una imagen válida.';
                errorDiv.style.display = 'block';
            }
            quitarEvidencia();
            return;
        }

        if (archivo.size > 8 * 1024 * 1024) {
            if (errorDiv) {
                errorDiv.textContent = 'La fotografía supera el límite de 8MB.';
                errorDiv.style.display = 'block';
            }
            quitarEvidencia();
            return;
        }

        // Solo el input con foto conserva name="foto"
        inputActivo.setAttribute('name', 'foto');
        if (otroInput) {
            otroInput.value = '';
            otroInput.removeAttribute('name');
        }

        if (avisoDiv) {
            avisoDiv.textContent = '✓ Fotografía seleccionada: ' + archivo.name;
            avisoDiv.style.display = 'block';
        }
        if (btnQuitar) btnQuitar.classList.remove('d-none');
    }

    function quitarEvidencia() {
        const inpCamara = document.getElementById('foto_camara');
        const inpGaleria = document.getElementById('foto_galeria');
        const errorDiv = document.getElementById('error_foto');
        const avisoDiv = document.getElementById('aviso_foto_lista');
        const btnQuitar = document.getElementById('btn_quitar_foto');

        if (inpCamara) {
            inpCamara.value = '';
            inpCamara.setAttribute('name', 'foto');
        }
        if (inpGaleria) {
            inpGaleria.value = '';
            inpGaleria.setAttribute('name', 'foto');
        }
        if (avisoDiv) avisoDiv.style.display = 'none';
        if (btnQuitar) btnQuitar.classList.add('d-none');
        if (errorDiv) errorDiv.style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {
        alternarCamposContacto();

        const inpCalle = document.getElementById('calle');
        const errCalle = document.getElementById('error_calle');
        const inpNombre = document.getElementById('nombre_invitado');
        const errNombre = document.getElementById('error_nombre_invitado');
        const inpTelefono = document.getElementById('telefono_invitado');
        const errTelefono = document.getElementById('error_telefono_invitado');
        const radioSi = document.getElementById('resguardo_si');

        const formatearTitulo = (texto) => {
            return texto
                .toLocaleLowerCase('es-MX')
                .replace(/(^|\s)([a-záéíóúüñ])/g, (m, esp, letra) => esp + letra.toLocaleUpperCase('es-MX'));
        };

        // Validación de calle y referencias
        function validarCalleLocalizacion(esBlur = false) {
            if (!inpCalle) return true;
            const val = inpCalle.value;
            const valTrim = val.trim();

            if (valTrim === '') {
                if (esBlur) {
                    inpCalle.value = '';
                    inpCalle.classList.add('is-invalid');
                    if (errCalle) {
                        errCalle.textContent = 'La calle y referencias son obligatorias.';
                        errCalle.style.display = 'block';
                    }
                    return false;
                }
                inpCalle.classList.remove('is-invalid');
                if (errCalle) errCalle.style.display = 'none';
                return false;
            }

            // Permite letras, números, espacios, punto, coma y #
            if (/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,#]/.test(val)) {
                inpCalle.classList.add('is-invalid');
                if (errCalle) {
                    errCalle.textContent = 'Solo se permiten letras, números, espacios, comas, puntos y #.';
                    errCalle.style.display = 'block';
                }
                return false;
            }

            // Bloquea 3 o más letras, números o signos repetidos seguidos
            if (/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ.,#])\1{4,}/i.test(valTrim)) {
                inpCalle.classList.add('is-invalid');
                if (errCalle) {
                    errCalle.textContent = 'No repitas la misma letra, número o signo varias veces seguidas.';
                    errCalle.style.display = 'block';
                }
                return false;
            }

            // Exige separación entre palabras (máx. 18 caracteres sin espacio)
            if (/[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{18,}/.test(valTrim)) {
                inpCalle.classList.add('is-invalid');
                if (errCalle) {
                    errCalle.textContent = 'Separa las palabras y referencias con espacios.';
                    errCalle.style.display = 'block';
                }
                return false;
            }

            // Al salir o enviar, verifica que exista al menos una palabra real con vocales y mín. 2 letras
            if (esBlur) {
                const palabras = valTrim.split(/\s+/).filter(Boolean);
                const tienePalabraValida = palabras.some(p => {
                    const soloLetras = p.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]/g, '');
                    return soloLetras.length >= 2 && /[aeiouáéíóúü]/i.test(soloLetras);
                });

                if (valTrim.length < 5 || !tienePalabraValida) {
                    inpCalle.classList.add('is-invalid');
                    if (errCalle) {
                        errCalle.textContent = 'Ingresa una calle o referencia válida (ej. Calle Hidalgo #120).';
                        errCalle.style.display = 'block';
                    }
                    return false;
                }

                inpCalle.value = formatearTitulo(valTrim.replace(/\s{2,}/g, ' '));
            }

            inpCalle.classList.remove('is-invalid');
            if (errCalle) errCalle.style.display = 'none';
            return true;
        }

        // Validación de nombre completo cuando se selecciona resguardo
        function validarNombreLocalizacion(esBlur = false) {
            if (!inpNombre || !radioSi || !radioSi.checked) return true;
            const val = inpNombre.value;
            const valTrim = val.trim();

            if (valTrim === '') {
                if (esBlur) {
                    inpNombre.value = '';
                    inpNombre.classList.add('is-invalid');
                    if (errNombre) {
                        errNombre.textContent = 'Tu nombre completo es obligatorio al tenerla en resguardo.';
                        errNombre.style.display = 'block';
                    }
                    return false;
                }
                inpNombre.classList.remove('is-invalid');
                if (errNombre) errNombre.style.display = 'none';
                return false;
            }

            // Solo letras y espacios (sin números ni símbolos)
            if (/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/.test(val)) {
                inpNombre.classList.add('is-invalid');
                if (errNombre) {
                    errNombre.textContent = 'El nombre solo debe contener letras y espacios (sin números ni símbolos).';
                    errNombre.style.display = 'block';
                }
                return false;
            }

            // Bloquea 3 o más letras iguales seguidas
            if (/([a-zA-ZáéíóúÁÉÍÓÚñÑüÜ])\1{2,}/i.test(valTrim)) {
                inpNombre.classList.add('is-invalid');
                if (errNombre) {
                    errNombre.textContent = 'No repitas la misma letra varias veces seguidas.';
                    errNombre.style.display = 'block';
                }
                return false;
            }

            // Exige separación entre nombres y apellidos (máx. 15 letras por palabra)
            if (/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{16,}/.test(valTrim)) {
                inpNombre.classList.add('is-invalid');
                if (errNombre) {
                    errNombre.textContent = 'Separa tu nombre y apellidos con espacios (máx. 15 letras por palabra).';
                    errNombre.style.display = 'block';
                }
                return false;
            }

            if (esBlur) {
                const conectores = ['y', 'de', 'la', 'el', 'del', 'los', 'las'];
                const palabras = valTrim.split(/\s+/).filter(Boolean);
                const palabrasValidas = palabras.every(p => {
                    const lower = p.toLowerCase();
                    if (conectores.includes(lower)) return true;
                    return lower.length >= 2 && /[aeiouáéíóúü]/i.test(lower);
                });

                if (palabras.length < 2 || !palabrasValidas) {
                    inpNombre.classList.add('is-invalid');
                    if (errNombre) {
                        errNombre.textContent = 'Ingresa tu nombre y apellido reales separados por espacio.';
                        errNombre.style.display = 'block';
                    }
                    return false;
                }

                inpNombre.value = formatearTitulo(valTrim.replace(/\s{2,}/g, ' '));
            }

            inpNombre.classList.remove('is-invalid');
            if (errNombre) errNombre.style.display = 'none';
            return true;
        }

        function validarTelefonoLocalizacion(esBlur = false) {
            if (!inpTelefono || !radioSi || !radioSi.checked) return true;

            const telVal = inpTelefono.value.replace(/[^0-9]/g, '');
            inpTelefono.value = telVal;

            if (telVal === '') {
                if (esBlur) {
                    inpTelefono.classList.add('is-invalid');
                    if (errTelefono) {
                        errTelefono.textContent = 'El teléfono de contacto es obligatorio al tenerla en resguardo.';
                        errTelefono.style.display = 'block';
                    }
                    return false;
                }
                inpTelefono.classList.remove('is-invalid');
                if (errTelefono) errTelefono.style.display = 'none';
                return false;
            }

            if (telVal.length < 10) {
                if (esBlur) {
                    inpTelefono.classList.add('is-invalid');
                    if (errTelefono) {
                        errTelefono.textContent = 'El teléfono debe tener exactamente 10 dígitos.';
                        errTelefono.style.display = 'block';
                    }
                    return false;
                }
                inpTelefono.classList.remove('is-invalid');
                if (errTelefono) errTelefono.style.display = 'none';
                return false;
            }

            if (/^(\d)\1{9}$/.test(telVal)) {
                inpTelefono.classList.add('is-invalid');
                if (errTelefono) {
                    errTelefono.textContent = 'Ingresa un número de teléfono real (no repitas el mismo dígito).';
                    errTelefono.style.display = 'block';
                }
                return false;
            }

            inpTelefono.classList.remove('is-invalid');
            if (errTelefono) errTelefono.style.display = 'none';
            return true;
        }

        if (inpTelefono) {
            inpTelefono.addEventListener('input', () => validarTelefonoLocalizacion(false));
            inpTelefono.addEventListener('blur', () => validarTelefonoLocalizacion(true));
        }


        if (inpCalle) {
            inpCalle.addEventListener('input', () => validarCalleLocalizacion(false));
            inpCalle.addEventListener('blur', () => validarCalleLocalizacion(true));
        }

        if (inpNombre) {
            inpNombre.addEventListener('input', () => validarNombreLocalizacion(false));
            inpNombre.addEventListener('blur', () => validarNombreLocalizacion(true));
        }

        // Validación completa al enviar el formulario
        // Validación completa al enviar el formulario
        const formLoc = document.getElementById('form-localizacion-qr');
        if (formLoc) {
            formLoc.addEventListener('submit', function(e) {
                const calleOk = validarCalleLocalizacion(true);
                const nombreOk = validarNombreLocalizacion(true);
                const telOk = validarTelefonoLocalizacion(true);
                const comentOk = typeof validarComentariosLocalizacion === 'function'
                    ? validarComentariosLocalizacion(true)
                    : true;

                if (!calleOk || !nombreOk || !telOk || !comentOk) {
                    e.preventDefault();
                    const primerInvalido = formLoc.querySelector('.is-invalid');
                    if (primerInvalido) primerInvalido.focus();
                }
            });
        }

        const txtComentarios = document.getElementById('comentarios');
        const errComentarios = document.getElementById('error_comentarios');
        const contadorComentarios = document.getElementById('contador_comentarios');

        const formatearTipoOracion = (texto) => {
            return texto
                .toLocaleLowerCase('es-MX')
                .replace(/(^\s*|[.!?]\s*|\n\s*)([a-záéíóúüñ])/g, (m, separador, letra) => separador + letra.toLocaleUpperCase('es-MX'));
        };

        function actualizarContadorComentarios() {
            if (!txtComentarios || !contadorComentarios) return;
            const len = txtComentarios.value.length;
            contadorComentarios.textContent = `${len} / 300 caracteres`;
            contadorComentarios.classList.toggle('text-danger', len >= 300);
        }
        actualizarContadorComentarios();

        function validarComentariosLocalizacion(esBlur = false) {
            if (!txtComentarios) return true;

            if (txtComentarios.value.length > 300) {
                txtComentarios.value = txtComentarios.value.slice(0, 300);
            }
            actualizarContadorComentarios();

            const val = txtComentarios.value;
            const valTrim = val.trim();

            // Como es opcional, si queda vacío es válido
            if (valTrim === '') {
                if (esBlur) {
                    txtComentarios.value = '';
                    actualizarContadorComentarios();
                }
                txtComentarios.classList.remove('is-invalid');
                if (errComentarios) errComentarios.style.display = 'none';
                return true;
            }

            // Permite letras, números, espacios y signos de puntuación básicos
            if (/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:¡!¿?()-]/.test(val)) {
                txtComentarios.classList.add('is-invalid');
                if (errComentarios) {
                    errComentarios.textContent = 'Solo se permiten letras, números, espacios y puntuación básica (.,;:!?()-).';
                    errComentarios.style.display = 'block';
                }
                return false;
            }

            // Bloquea 4 o más caracteres iguales seguidos (permite puntos suspensivos "...")
            if (/([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ.,;:!?()-])\1{3,}/i.test(valTrim)) {
                txtComentarios.classList.add('is-invalid');
                if (errComentarios) {
                    errComentarios.textContent = 'No repitas el mismo carácter 4 o más veces seguidas.';
                    errComentarios.style.display = 'block';
                }
                return false;
            }

            // Exige separación entre palabras (máx. 20 caracteres sin espacio)
            if (/[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{20,}/.test(valTrim)) {
                txtComentarios.classList.add('is-invalid');
                if (errComentarios) {
                    errComentarios.textContent = 'Separa las palabras con espacios.';
                    errComentarios.style.display = 'block';
                }
                return false;
            }

            // Al salir o enviar, verifica longitud mínima (5 caracteres) y al menos una palabra con vocales
            if (esBlur) {
                const palabras = valTrim.split(/\s+/).filter(Boolean);
                const tienePalabraReal = palabras.some(p => {
                    const soloLetras = p.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]/g, '');
                    return soloLetras.length >= 2 && /[aeiouáéíóúü]/i.test(soloLetras);
                });

                if (valTrim.length < 5 || !tienePalabraReal) {
                    txtComentarios.classList.add('is-invalid');
                    if (errComentarios) {
                        errComentarios.textContent = 'Ingresa una observación clara (mínimo 5 caracteres con palabras reales).';
                        errComentarios.style.display = 'block';
                    }
                    return false;
                }

                // Aplica formato Tipo Oración y limpia espacios dobles al salir
                txtComentarios.value = formatearTipoOracion(valTrim.replace(/\s{2,}/g, ' '));
                actualizarContadorComentarios();
            } else {
                // Aplica formato Tipo Oración en tiempo real mientras escribe
                const pos = txtComentarios.selectionStart;
                const textoFormateado = formatearTipoOracion(txtComentarios.value);
                if (txtComentarios.value !== textoFormateado) {
                    txtComentarios.value = textoFormateado;
                    txtComentarios.setSelectionRange(pos, pos);
                }
            }

            txtComentarios.classList.remove('is-invalid');
            if (errComentarios) errComentarios.style.display = 'none';
            return true;
        }

        if (txtComentarios) {
            txtComentarios.addEventListener('input', () => validarComentariosLocalizacion(false));
            txtComentarios.addEventListener('blur', () => validarComentariosLocalizacion(true));
        }
    });
</script>