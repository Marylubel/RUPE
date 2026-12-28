<title>Registro de Mascota</title>

<link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/checkout/">



<!-- Bootstrap core CSS -->
<link href="/RUPE2/assets/css/bootstrap.min.css" rel="stylesheet">

<style>
    .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
    }

    @media (min-width: 768px) {
        .bd-placeholder-img-lg {
            font-size: 3.5rem;
        }
    }
</style>

<!-- Estilos de la plantilla -->
<link href="/RUPE2/assets/css/form-validation.css" rel="stylesheet">

<body class="bg-light">

    <div class="container">
        <main>
            <form id="form-mascota" action="/RUPE2/controladores/usuarios/mascotausu.php" method="POST" enctype="multipart/form-data" class="" novalidate>
                <input type="hidden" name="id_mascota" value="<?= htmlspecialchars($mascota['id_mascota']  ?? ''); ?>">

                <section class="py-5">
                    <div class="col-md-8 mx-auto bg-white p-4 rounded border shadow-sm">

                        <!-- Espacio Foto e información de la Mascota  -->
                        <div class="row align-items-center justify-content-center g-3">
                            <div class="col-auto text-center">
                                <div class="mb-2 position-relative d-inline-block">
                                    <?php
                                    $prefijoWeb = (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/RUPE2/') !== false) ? '/RUPE2' : '';
                                    $fotoMascota = !empty($mascota['foto']) ? $mascota['foto'] : '/RUPE2/assets/fotos/Mascota.jpg';
                                    if ($prefijoWeb !== '' && strpos($fotoMascota, '/RUPE2/') !== 0) {
                                        $fotoMascota = $prefijoWeb . '/' . ltrim($fotoMascota, '/');
                                    } elseif ($prefijoWeb === '' && strpos($fotoMascota, '/RUPE2/') === 0) {
                                        $fotoMascota = str_replace('/RUPE2/', '/', $fotoMascota);
                                    }
                                    ?>
                                    <img id="img-visualizacion-mascota" class="d-block mx-auto rounded-circle border shadow-sm"
                                        src="<?= htmlspecialchars($fotoMascota); ?>"
                                        alt="Foto de mascota"
                                        width="120" height="120" style="object-fit: cover;">
                                </div>

                            </div>

                            <div class="col-md-7">
                                <h4 class="mb-2 text-md-start text-center">Registro de Mascota</h4>
                                <p class="text-muted fs-6 mb-2 text-md-start text-center">Ingrese la información de su Mascota y suba una fotografía reciente para su identificación.</p>

                                <!-- Botón para seleccionar foto -->
                                <div>
                                    <label for="foto" class="form-label fw-bold mb-1 small">Seleccione una foto de su Mascota</label>
                                    <?php
                                    $mensajeErrorFoto = $_SESSION['error_foto'] ?? '';
                                    unset($_SESSION['error_foto']);
                                    $fotoGuardada = !empty($mascota['id_mascota']) && !empty($mascota['foto']);
                                    ?>
                                    <input class="form-control form-control-sm <?= !empty($mensajeErrorFoto) ? 'is-invalid' : '' ?>"
                                        type="file" id="foto" name="foto"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png,"
                                        data-tiene-foto="<?= $fotoGuardada ? '1' : '0' ?>"
                                        <?= !$fotoGuardada ? 'required' : '' ?>
                                        onchange="visualizarFotoMascota(this)">
                                    <div id="errorFoto" class="text-danger small mt-1" style="display: <?= !empty($mensajeErrorFoto) ? 'block' : 'none' ?>;">
                                        <?= htmlspecialchars($mensajeErrorFoto) ?>
                                    </div>
                                    <div class="form-text" style="font-size: 0.75rem;">
                                        <?= $fotoGuardada ? 'Seleccione solo si desea reemplazar la foto actual.' : '' ?><br>Se permiten formatos: JPG, PNG. Máximo 2MB.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Encabezado datos de la mascota -->
                <div class="col-12 mx-auto">
                    <h4 class="mb-1">Datos de su Mascota</h4>
                    <div class="text-danger small mt-2 mb-2">
                        * Campos obligatorios
                    </div>

                    <!-- Primera línea del formulario -->
                    <div class="row g-4">
                        <div class="col-md-3">
                            <label for="nombre" class="form-label">Nombre de su Mascota <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Pequitas" maxlength="50" required
                                value="<?= htmlspecialchars($mascota['nombre'] ?? ''); ?>">
                            <div id="nombreError" class="text-danger small mt-1" style="display:none;">
                                Solo se permiten letras, números y espacios (no símbolos).
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="id_especie" class="form-label fw-semibold">Especie<span class="text-danger">*</span></label>
                            <select id="id_especie" name="id_especie" class="form-select" onchange="cargarRazasPorEspecie()" required>
                                <option value="" <?= empty($mascota['id_especie']) ? 'selected' : '' ?> disabled>Seleccione la especie</option>
                                <?php if (!empty($listaEspecies)): ?>
                                    <?php foreach ($listaEspecies as $esp): ?>
                                        <option value="<?= $esp['id_especie'] ?>" <?= (isset($mascota['id_especie']) && $mascota['id_especie'] == $esp['id_especie']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($esp['nom_especie']) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <div id="error_id_especie" class="text-danger small mt-1 invalid-feedback" style="display:none;">
                                La especie es obligatoria antes de continuar.
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label for="id_raza" class="form-label fw-semibold">Razas<span class="text-danger">*</span></label>
                            <select id="id_raza" name="id_raza" class="form-select" data-raza="<?= htmlspecialchars($mascota['id_raza'] ?? '') ?>" disabled onchange="mostrarFotoCatalogo()" required>
                                <option value="" selected disabled>Seleccione raza...</option>
                            </select>
                            <div id="error_id_raza" class="text-danger small mt-1 invalid-feedback" style="display:none;">
                                La raza es obligatoria antes de continuar.
                            </div>
                        </div>
                        <div class="col-md-2 text-center">
                            <img id="foto_referencia_raza" src="/RUPE2/assets/fotos/Mascota.jpg"
                                onerror="this.onerror=null; this.src='/RUPE2/assets/fotos/Mascota.jpg';"
                                alt="Referencia" class="img-thumbnail shadow-sm" style="height: 65px; width: 65px; object-fit: cover;">
                            <div class="form-text" style="font-size: 0.7rem;">Foto Muestra</div>
                        </div>
                    </div>

                    <!-- Segunda línea del formulario -->
                    <div class="row g-4">
                        <div class="col-md-3">
                            <label for="id_sexos" class="form-label fw-semibold">Sexo<span class="text-danger">*</span></label>
                            <select id="id_sexos" name="id_sexos" class="form-select" required>
                                <option value="" <?= empty($mascota['id_sexos']) ? 'selected' : '' ?> disabled>Seleccione...</option>
                                <?php if (!empty($listaSexos)): ?>
                                    <?php foreach ($listaSexos as $s): ?>
                                        <option value="<?= $s['id_sexo_masc'] ?>" <?= (isset($mascota['id_sexos']) && $mascota['id_sexos'] == $s['id_sexo_masc']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($s['sexos']) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <div id="error_id_sexos" class="text-danger small mt-1" style="display:none;">
                                Seleccione el sexo de la mascota.
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label for="edad" class="form-label">Edad en años<span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edad" name="edad" min="0" max="30" step="1"
                                placeholder="0 - 30" value="<?= htmlspecialchars($mascota['edad'] ?? ''); ?>" required>
                            <div id="error_edad" class="text-danger small mt-1" style="display:none;">
                                Seleccione la edad de la mascota.
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="color" class="form-label fw-semibold">Color<span class="text-danger">*</span></label>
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
                            <label for="tamano" class="form-label fw-semibold">Tamaño<span class="text-danger">*</span></label>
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
                    </div>

                    <!-- Tercera línea del formulario -->
                    <div class="row g-3 my-1">
                        <div class="col-md-2">
                            <label for="peso_aprox" class="form-label">Peso aprox(kg)<span class="text-danger">*</span></label>
                            <input type="number" step="0.1" min="0.5" max="120" class="form-control" id="peso_aprox" name="peso_aprox"
                                placeholder="kg" value="<?= htmlspecialchars($mascota['peso_aprox'] ?? ''); ?>" required>
                            <div id="error_peso_aprox" class="text-danger small mt-1" style="display:none;">
                                Ingrese un peso válido entre 0.5 y 120 kg.
                            </div>
                        </div>

                        <div class="col-md-10">
                            <label for="sena_particular" class="form-label fw-semibold">Señas particulares de su Mascota<span class="text-danger">*</span></label>
                            <textarea class="form-control" id="sena_particular" name="sena_particular" rows="4" maxlength="250" style="max-height: 150px; resize:vertical;" oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"
                                placeholder="Describa a su mascota: manchas, cicatrices, collar que usa, etc. Todo detalle que ayude a identificarlo" required><?= htmlspecialchars($mascota['sena_particular'] ?? ''); ?></textarea>
                            <div id="error_sena_particular" class="text-danger small" style="display:none;">
                                No se permiten caracteres especiales. Máximo 250 caracteres.
                            </div>
                            <div id="contador-senas" class="form-text ms-auto">0 / 250 caracteres</div>
                        </div>
                    </div>                    

                    <!-- Alerta superior para campos faltantes -->
                    <div id="alertaCamposFaltantes" class="alert alert-danger d-none mt-3" role="alert">
                        <strong>Faltan datos:</strong> Complete los campos marcados con <span class="text-danger fw-bold">*</span> antes de guardar.
                    </div>

                    <div class="row g-2 my-1">
                        <div class="col-md-6">
                            <button id="btnGuardar" class="w-100 btn btn-lg fw-bold shadow-sm" style="background-color: #75b0d7;" type="submit">Guardar</button>
                        </div>
                        <div class="col-md-6">
                            <a href="/RUPE2/controladores/usuarios/mascotausu.php?accion=listar" class="btn btn-lg w-100 py-2 fw-bold shadow-sm" style="background-color: #75b0d7;">Ver Registros</a>
                        </div>
                    </div>
                </div>
            </form>
            <!-- Confirmación antes de Guardar Mascota -->
                    <div class="modal fade" id="modalConfirmarMascota" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header py-2 text-white" style="background-color: #387BA7;">
                                    <h6 class="modal-title fw-bold mb-0"><?= !empty($mascota['id_mascota']) ? 'Confirmar modificación' : 'Confirmar registro' ?>
                                    </h6>
                                    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                </div>
                                <div class="modal-body text-center py-3 px-3">
                                    <p class="fs-6 mb-0 text-dark"><?= !empty($mascota['id_mascota'])
                                                                        ? '¿Deseas guardar los cambios realizados?'
                                                                        : '¿Confirma el registro de su mascota?' ?></p>
                                </div>
                                <div class="modal-footer justify-content-center border-0 pb-3 gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="button" id="btnConfirmarEnvioMascota" class="btn btn-sm px-3 fw-bold text-white" style="background-color: #387BA7;">
                                        Sí, guardar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
        </main>
    </div>
</body>


<!-- JAVASCRIPT -->
<script>
    const urlControladorMascota = '/RUPE2/controladores/usuarios/mascotausu.php';

    function fotoObligatoria() {
        const inputFoto = document.getElementById('foto');
        const errorFoto = document.getElementById('errorFoto');
        if (!inputFoto) return true;

        const fotoPrevia = inputFoto.dataset.tieneFoto === '1';
        const archivoNuevo = inputFoto.files && inputFoto.files.length > 0;

        if (!fotoPrevia && !archivoNuevo) {
            inputFoto.classList.add('is-invalid');
            if (errorFoto) {
                errorFoto.textContent = 'La foto de la mascota es obligatoria';
                errorFoto.style.display = 'block';
            }
            return false;
        }
        return true;
    }

    //Visualizar foto de la mascota
    function visualizarFotoMascota(input) {
        const errorFoto = document.getElementById('errorFoto');
        input.classList.remove('is-invalid');
        if (errorFoto) errorFoto.style.display = 'none';

        if (!input.files || !input.files[0]) {
            fotoObligatoria();
            return;
        }

        const archivo = input.files[0];
        const permitidos = ['image/jpeg', 'image/png'];
        const extensionValida = /\.(jpg|jpeg|png)$/i.test(archivo.name);
        const maxTamano = 2 * 1024 * 1024; //2MB

        if (!permitidos.includes(archivo.type) || !extensionValida) {
            input.classList.add('is-invalid');
            if (errorFoto) {
                errorFoto.textContent = 'Formato no permitido. Solo se permiten JPG y PNG.';
                errorFoto.style.display = 'block';
            }
            input.value = '';
            return;
        }
        if (archivo.size > maxTamano) {
            input.classList.add('is-invalid');
            if (errorFoto) {
                const pesoMB = (archivo.size / (1024 * 1024)).toFixed(2);
                errorFoto.textContent = 'El archivo es demasiado grande. Máximo 2MB.';
                errorFoto.style.display = 'block';
            }
            input.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('img-visualizacion-mascota').src = e.target.result;
        };
        reader.readAsDataURL(archivo);
    }
    //Avisa si el usuario llena el formulario sin subir foto
    document.querySelectorAll('#nombre, #id_especie, #id_raza, #id_sexos, #edad, #color, #tamano, #peso_aprox, #sena_particular').forEach(campo => {
        campo.addEventListener('focus', function() {
            fotoObligatoria();
        });
    });

    //Validar nombre de la mascota
    const inputNombre = document.getElementById('nombre');
    const errorNombre = document.getElementById('nombreError');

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
            //En caso de ingresar numeros, simbolos u otro caracter distinto a letras y espacios
            if (!regexLetras.test(valor) || !alMenosUnaLetra.test(valor)) {
                //this.value = this.value.replace(regexMascota, '');
                this.classList.add('is-invalid');
                errorNombre.textContent = 'Solo se permiten letras y espacios (no números ni símbolos).';
                errorNombre.style.display = 'block';
            } else {
                //Al ingresar letras quita rojo y aplica mayuscula inicial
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
            //Mantiene celda roja con datos invalidos
            if (!regexLetras.test(valorCorrecto) || !alMenosUnaLetra.test(valorCorrecto)) {
                this.classList.add('is-invalid');
                errorNombre.textContent = 'Valores no válidos: solo se permiten letras';
                errorNombre.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                errorNombre.style.display = 'none';
                this.value = formatearNombre(valorCorrecto);
            }
        });
        // Validar si el nombre está lleno y es válido
        const validarNombreCompleto = () => {
            const val = inputNombre.value.trim();
            if (val === '') {
                inputNombre.classList.add('is-invalid');
                errorNombre.textContent = 'El nombre de la mascota es obligatorio antes de continuar.';
                errorNombre.style.display = 'block';
                return false;
            }
            if (!regexLetras.test(val) || !alMenosUnaLetra.test(val)) {
                inputNombre.classList.add('is-invalid');
                errorNombre.textContent = 'Valor no válido: solo se permiten letras y espacios (no números ni símbolos).';
                errorNombre.style.display = 'block';
                return false;
            }
            return true;
        };
        // Bloquea el avance Tab si está vacío o inválido
        inputNombre.addEventListener('keydown', function(e) {
            if (e.key === 'Tab' && !e.shiftKey) {
                if (!validarNombreCompleto()) {
                    e.preventDefault();
                }
            }
        });
        // Bloquea el avance si intenta hacer clic o enfocar cualquier campo siguiente (Especie, Raza, etc.)
        const camposPosteriores = document.querySelectorAll('#id_especie, #id_raza, #id_sexos, #edad, #color, #tamano, #peso_aprox, #sena_particular');

        const bloquearSinNombre = function(e) {
            if (typeof fotoObligatoria === 'function' && !fotoObligatoria()) {
                if (e && e.type === 'mousedown') e.preventDefault();
                return;
            }
            if (!validarNombreCompleto()) {
                if (e && e.type === 'mousedown') e.preventDefault();
                inputNombre.focus();
            }
        }
    }
    // --Visualizar razas despues de seleccionar especie
    function cargarRazasPorEspecie() {
        const selectEspecie = document.getElementById('id_especie');
        const errorEspecie = document.getElementById('error_id_especie');
        const especieId = selectEspecie.value;
        const selectRaza = document.getElementById('id_raza');
        const razaGuardada = selectRaza.dataset.raza || '';

        if (especieId !== '') {
            selectEspecie.classList.remove('is-invalid');
            if (errorEspecie) errorEspecie.style.display = 'none';
        }

        selectRaza.innerHTML = '<option value="" selected disabled>Cargando razas...</option>';
        selectRaza.disabled = true;

        if (!especieId) return;

        fetch(`${urlControladorMascota}?action=getRazas&id_especie=${especieId}`)
            .then(res => res.json())
            .then(razas => {
                selectRaza.innerHTML = '<option value="" selected disabled>Seleccione una raza...</option>';
                if (Array.isArray(razas) && razas.length > 0) {
                    razas.forEach(r => {
                        const option = document.createElement('option');
                        option.value = r.id_raza;
                        option.textContent = r.nom_raza;
                        option.dataset.foto = r.foto || '/RUPE2/assets/fotos/Mascota.jpg';

                        // Selecciona automaticamente la raza guardada al editar
                        if (razaGuardada && String(r.id_raza) === String(razaGuardada)) {
                            option.selected = true;
                        }
                        selectRaza.appendChild(option);
                    });
                    selectRaza.disabled = false;
                    selectRaza.classList.remove('is-invalid');
                    mostrarFotoCatalogo();

                    //Pasa el cursor automaticamente al menú de razas
                    if (!razaGuardada) {
                        setTimeout(() => selectRaza.focus(), 100);
                    }
                } else {
                    selectRaza.innerHTML = '<option value="" selected disabled>No hay razas registradas</option>';
                }
            })
            .catch(err => console.error('Error al cargar razas', err));
    }

    // --- Validar sexo, edad, color y tamaño ---
    const camposSelectSegundaFila = [{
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
    ];

    camposSelectSegundaFila.forEach(item => {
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

    // Validación de Edad solo enteros
    const inputEdad = document.getElementById('edad');
    const errorEdad = document.getElementById('error_edad');

    if (inputEdad) {
        inputEdad.addEventListener('keydown', function(e) {
            if (['-', '+', 'e', 'E', '.', ','].includes(e.key)) {
                e.preventDefault();
            }
        });

        const validarEdad = (mostrarSiVacio = false) => {
            const val = inputEdad.value.trim();
            if (val === '') {
                if (mostrarSiVacio) {
                    inputEdad.classList.add('is-invalid');
                    if (errorEdad) {
                        errorEdad.textContent = 'Ingrese la edad de la mascota (obligatorio).';
                        errorEdad.style.display = 'block';
                    }
                }
                return false;
            }
            const num = parseInt(val, 10);
            if (isNaN(num) || num < 0 || num > 30) {
                inputEdad.classList.add('is-invalid');
                if (errorEdad) {
                    errorEdad.textContent = 'La edad debe ser un número entero entre 0 y 30 años.';
                    errorEdad.style.display = 'block';
                }
                return false;
            }
            inputEdad.classList.remove('is-invalid');
            if (errorEdad) errorEdad.style.display = 'none';
            return true;
        };

        inputEdad.addEventListener('input', () => validarEdad(false));
        inputEdad.addEventListener('blur', () => validarEdad(true));
    }
    // --- Validar peso
    const inputPesoMasc = document.getElementById('peso_aprox');
    const errorPesoMasc = document.getElementById('error_peso_aprox');

    if (inputPesoMasc) {
        inputPesoMasc.addEventListener('keydown', function(e) {
            if (['-', '+', 'e', 'E'].includes(e.key)) {
                e.preventDefault();
            }
        });

        const validarPeso = (mostrarSiVacio = false) => {
            const val = inputPesoMasc.value.trim();
            if (val === '') {
                if (mostrarSiVacio) {
                    inputPesoMasc.classList.add('is-invalid');
                    if (errorPesoMasc) {
                        errorPesoMasc.textContent = 'El peso aproximado es obligatorio.';
                        errorPesoMasc.style.display = 'block';
                    }
                }
                return false;
            }
            const num = parseFloat(val);
            if (isNaN(num) || num < 0.5 || num > 120) {
                inputPesoMasc.classList.add('is-invalid');
                if (errorPesoMasc) {
                    errorPesoMasc.textContent = 'Ingrese un peso válido entre 0.5 y 120 kg.';
                    errorPesoMasc.style.display = 'block';
                }
                return false;
            }
            inputPesoMasc.classList.remove('is-invalid');
            if (errorPesoMasc) errorPesoMasc.style.display = 'none';
            return true;
        };

        inputPesoMasc.addEventListener('input', () => validarPeso(false));
        inputPesoMasc.addEventListener('change', () => validarPeso(false));
        inputPesoMasc.addEventListener('blur', () => validarPeso(true));
    }

    // --- Validar señas particulares, solo letras y números
    const inputSenasMasc = document.getElementById('sena_particular');
    const errorSenasMasc = document.getElementById('error_sena_particular');
    const contadorSenas = document.getElementById('contador-senas');

    if (inputSenasMasc) {
        // Caracteres permitidos: letras, acentos, ñ/ü, números, espacios y puntuación simple . , ; : ( ) -
        const regexPermitidosSenas = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s.,;:()-]+$/;
        // Detecta signos de puntuación repetidos de forma continua (ej. .., ,,, ;;, ::, --)
        const regexSignosContinuos = /[.,;:()-]{2,}/;
        //Detecta 3 o más letras o números identicos seguidos
        const regexRepetidos = /([a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ])\1{2,}/i;
        //Detecta palabras sin espacios
        const regexPalabrasPegadas = /[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{19,}/;

        // Exige al menos 2 palabras reales que incluyan vocales
        const palabrasVocal = (texto) => {
            const palabras = texto.match(/[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]{2,}/g) || [];
            const validas = palabras.filter(p => /[aeiouáéíóúü]/i.test(p));
            return validas.length >= 2;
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

            if (!regexPermitidosSenas.test(val)) {
                inputSenasMasc.classList.add('is-invalid');
                if (errorSenasMasc) {
                    errorSenasMasc.textContent = 'No se permiten símbolos especiales (@, #, $, %, &, *, etc.).';
                    errorSenasMasc.style.display = 'block';
                }
                return false;
            }

            if (regexSignosContinuos.test(val)) {
                inputSenasMasc.classList.add('is-invalid');
                if (errorSenasMasc) {
                    errorSenasMasc.textContent = 'No escriba signos de puntuación continuos (ej. ".." o ",,").';
                    errorSenasMasc.style.display = 'block';
                }
                return false;
            }

            if (regexRepetidos.test(valTrim)) {
                inputSenasMasc.classList.add('is-invalid');
                if (errorSenasMasc) {
                    errorSenasMasc.textContent = 'No repita la misma letra o número varias veces seguida.';
                    errorSenasMasc.style.display = 'block';
                }
                return false;
            }
            if (mostrarSiVacio && (valTrim.length < 8 || !palabrasVocal(valTrim))) {
                inputSenasMasc.classList.add('is-invalid');
                if (errorSenasMasc) {
                    errorSenasMasc.textContent = 'Describa las señas con al menos dos palabras';
                    errorSenasMasc.style.display = 'block';
                }
                return false;
            }
            if (regexPalabrasPegadas.test(valTrim)) {
                inputSenasMasc.classList.add('is-invalid');
                if (errorSenasMasc) {
                    errorSenasMasc.textContent = 'Separe las palabras con espacios';
                    errorSenasMasc.style.display = 'block';
                }
                return false;
            }
            inputSenasMasc.classList.remove('is-invalid');
            if (errorSenasMasc) errorSenasMasc.style.display = 'none';
            return true;
        };

        inputSenasMasc.addEventListener('input', function() {
            //Evita multiples espacios seguidos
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
    //Mostrar foto del catalogo
    function mostrarFotoCatalogo() {
        const selectRaza = document.getElementById('id_raza');
        const imgRef = document.getElementById('foto_referencia_raza');
        if (!selectRaza || !imgRef) return;

        const opcion = selectRaza.options[selectRaza.selectedIndex];
        const rutaDefecto = '/RUPE2/assets/fotos/Mascota.jpg';

        imgRef.onerror = function() {
            this.onerror = null;
            this.src = rutaDefecto;
        };

        let fotoCatalogo = (opcion && opcion.dataset.foto) ? opcion.dataset.foto : rutaDefecto;
        if (window.location.pathname.indexOf('/RUPE2/') === -1) {
            fotoCatalogo = fotoCatalogo.replace('/RUPE2/', '/');
        }
        imgRef.src = fotoCatalogo;
    }

    //Para que no haya signos negativos en el peso
    const inputPeso = document.getElementById('peso_aprox');
    if (inputPeso) {
        inputPeso.addEventListener('keydown', function(e) {
            if (['-', '+', 'e', 'E'].includes(e.key)) e.preventDefault();
        });
    }

    window.addEventListener('load', function() {
        const selectEspecie = document.getElementById('id_especie');
        if (selectEspecie && selectEspecie.value !== '') {
            cargarRazasPorEspecie();
        }
    });

    // --Validar y confirmar el guardar la foto
    const formMascota = document.querySelector('form.needs-validation') || document.querySelector('form');
    let envioConfirmado = false;

    if (formMascota) {
        formMascota.addEventListener('submit', function(e) {
            if (envioConfirmado) return;
            e.preventDefault();
            e.stopPropagation();

            this.classList.remove('was-validated');

            const selectEspecie = document.getElementById('id_especie');
            const selectRaza = document.getElementById('id_raza');
            const alertaFaltantes = document.getElementById('alertaCamposFaltantes');

            if (selectRaza && selectEspecie && selectEspecie.value !== '') {
                selectRaza.disabled = false;
            }

            let formularioValido = true;
            let primerCampoVacio = null;

            //Verificar foto obligatoria sin recargar la página
            if (typeof fotoObligatoria === 'function' && !fotoObligatoria()) {
                formularioValido = false;
                primerCampoVacio = document.getElementById('foto');
            }

            //Revisar todos los campos obligatorios 
            this.querySelectorAll('[required]').forEach(campo => {
                if (campo.id === 'foto') return; // Ya se validó arriba

                const vacio = !campo.value || campo.value.trim() === '';
                //busca el error 
                const errDiv = document.getElementById('error_' + campo.id) || document.getElementById(campo.id + 'Error');

                if (vacio || campo.classList.contains('is-invalid')) {
                    campo.classList.add('is-invalid');
                    if (errDiv) errDiv.style.display = 'block';
                    formularioValido = false;
                    if (!primerCampoVacio) primerCampoVacio = campo;
                } else {
                    campo.classList.remove('is-invalid');
                    if (errDiv) errDiv.style.display = 'none';
                }
            });

            // Si falta algún dato, detiene el envío en el navegador
            if (!formularioValido) {
                if (alertaFaltantes) alertaFaltantes.classList.remove('d-none');
                if (primerCampoVacio) primerCampoVacio.focus();
                return;
            }

            if (alertaFaltantes) alertaFaltantes.classList.add('d-none');

            //Si todo está completo, abre el modal de confirmación 
            const modalEl = document.getElementById('modalConfirmarMascota');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                envioConfirmado = true;
                HTMLFormElement.prototype.submit.call(formMascota);
                //this.submit();
            }
        });

        const btnConfirmar = document.getElementById('btnConfirmarEnvioMascota');
        if (btnConfirmar) {
            btnConfirmar.addEventListener('click', function() {
                const selectRaza = document.getElementById('id_raza');
                if (selectRaza) selectRaza.disabled = false;
                envioConfirmado = true;
                HTMLFormElement.prototype.submit.call(formMascota);
                //formMascota.submit();
            });
        }
    }
    // --- Validación de especie y raza
    const selectEspecieMasc = document.getElementById('id_especie');
    const errorEspecieMasc = document.getElementById('error_id_especie');
    const selectRazaMasc = document.getElementById('id_raza');
    const errorRazaMasc = document.getElementById('error_id_raza');

    //Valida Especie al salir del campo si queda vacía
    if (selectEspecieMasc) {
        selectEspecieMasc.addEventListener('blur', function() {
            if (this.value === '') {
                this.classList.add('is-invalid');
                if (errorEspecieMasc) {
                    errorEspecieMasc.textContent = 'Seleccione la especie (obligatorio).';
                    errorEspecieMasc.style.display = 'block';
                }
            }
        });

        selectEspecieMasc.addEventListener('change', function() {
            if (this.value !== '') {
                this.classList.remove('is-invalid');
                if (errorEspecieMasc) errorEspecieMasc.style.display = 'none';
            }
        });
    }

    //Al hacer clic en Razas mientras sigue deshabilitado, avisa que primero debe elegir Especie
    if (selectRazaMasc && selectRazaMasc.parentElement) {
        selectRazaMasc.parentElement.addEventListener('click', function() {
            if (selectRazaMasc.disabled && selectEspecieMasc && selectEspecieMasc.value === '') {
                selectEspecieMasc.classList.add('is-invalid');
                if (errorEspecieMasc) {
                    errorEspecieMasc.textContent = 'Primero seleccione una especie para habilitar las razas.';
                    errorEspecieMasc.style.display = 'block';
                }
                selectEspecieMasc.focus();
            }
        });

        // Validar Raza al salir o cambiar
        selectRazaMasc.addEventListener('blur', function() {
            if (!this.disabled && this.value === '') {
                this.classList.add('is-invalid');
                if (errorRazaMasc) {
                    errorRazaMasc.textContent = 'Seleccione una raza (obligatorio).';
                    errorRazaMasc.style.display = 'block';
                }
            }
        });

        selectRazaMasc.addEventListener('change', function() {
            if (this.value !== '') {
                this.classList.remove('is-invalid');
                if (errorRazaMasc) errorRazaMasc.style.display = 'none';
            }
        });
    }
    // ---Auto avance y guardar
    (function() {
        const ordenFlujo = [
            'id_raza',
            'id_sexos',
            'edad',
            'color',
            'tamano',
            'peso_aprox',
            'sena_particular'
        ];

        function irAlSiguienteCampo(idActual) {
            const idx = ordenFlujo.indexOf(idActual);
            if (idx === -1) return;

            for (let i = idx + 1; i < ordenFlujo.length; i++) {
                const sig = document.getElementById(ordenFlujo[i]);
                if (sig && !sig.disabled) {
                    sig.focus();
                    return;
                }
            }
            // Después de Señas particulares, lleva al botón Guardar
            const btnGuardar = document.getElementById('btnGuardar') || document.querySelector('button[type="submit"]');
            if (btnGuardar) btnGuardar.focus();
        }

        //Menús desplegables salta al elegir una opción
        ['id_raza', 'id_sexos', 'color', 'tamano'].forEach(id => {
            const select = document.getElementById(id);
            if (select) {
                select.addEventListener('change', function() {
                    if (this.value !== '') {
                        setTimeout(() => irAlSiguienteCampo(id), 100);
                    }
                });
            }
        });

        //Campos numéricos saltan al presionar Enter si el valor es válido
        ['edad', 'peso_aprox'].forEach(id => {
            const input = document.getElementById(id);
            if (!input) return;

            let temporizador = null;

            const numeroValido = () => {
                const raw = input.value.trim();
                if (raw === '') return false;
                const num = parseFloat(raw);
                if (isNaN(num)) return false;

                if (id === 'edad') {
                    return Number.isInteger(num) && num >= 0 && num <= 30;
                }
                if (id === 'peso_aprox') {
                    return num >= 0.5 && num <= 120;
                }
                return false;
            };
            //Salto con enter
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(temporizador);
                    if (numeroValido()) {
                        irAlSiguienteCampo(id);
                    }
                }
            });
            //Salto automatico al llenar campo
            input.addEventListener('input', function() {
                clearTimeout(temporizador);
                if (numeroValido()) {
                    temporizador = setTimeout(() => {
                        if (document.activeElement === input && numeroValido()) {
                            irAlSiguienteCampo(id);
                        }
                    }, 700);
                }
            });
        });
    })();
</script>