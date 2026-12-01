<title>Perfil Usuario</title>
<link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/checkout/">
<!-- Bootstrap core CSS -->
<link href="/RUPE/assets/css/bootstrap.min.css" rel="stylesheet">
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
<link href="/RUPE/assets/css/form-validation.css" rel="stylesheet">

<body class="bg-light">
  <div class="container">
    <main>
      <form id="formaPerfil" action="/RUPE/controladores/usuarios/personalusu.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <section class="py-5">
          <div class="col-md-8 mx-auto bg-white p-5 rounded border shadow-sm">

            <!-- Espacio de la Foto de Perfil e información personal -->
            <div class="row align-items-center justify-content-center g-3">
              <div class="col-auto text-center">
                <div class="mb-2 position-relative d-inline-block">
                  <img id="img-visualizacion" class="d-block mx-auto rounded-circle border shadow-sm"
                    src="<?= htmlspecialchars(!empty($perfil['foto']) ? $perfil['foto'] : ($_SESSION['usuario_foto'] ?? '/RUPE/assets/fotos/avatar-de-perfil.png')); ?>"
                    alt="Foto de perfil"
                    width="120" height="120" style="object-fit: cover;">
                </div>
              </div>

              <div class="col-md-7">
                <h3 class="mb-2 text-md-start text-center">Información Personal</h3>
                <p class="text-muted fs-6 mb-2 text-md-start text-center">Ingrese su información personal y seleccione una fotografía para su perfil.</p>

                <!-- Botón para seleccionar foto -->
                <div>
                  <label for="foto" class="form-label fw-bold mb-1 small">Seleccione su Foto de Perfil</label>
                  <input class="form-control form-control-sm" type="file" id="foto" name="foto"
                    accept=".jpg,.jpeg,.png,image/jpeg,image/png" onchange="visualizarFoto(this)">
                  <div id="error-foto" class="text-danger small mt-1" style="display:none;">
                    Se permiten formatos: JPG, PNG. Máximo 2MB.
                  </div>
                  <div class="form-text" style="font-size: 0.75rem;">Se permiten formatos: JPG, PNG. Máximo 2MB.</div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Encabezado datos personales -->
        <div class="col-12 mx-auto">
          <h3 class="mb-2" style="color: #0f4264;">Datos Personales</h3>

          <!-- Primera línea del formulario -->
          <div class="row g-4">
            <div class="col-md-4">
              <label for="nombre" class="form-label">Nombre Completo</label>
              <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars(
                                                                                          $perfil['nombre_usuario'] ?? ''
                                                                                        ); ?>" placeholder="Ejemplo: Juan Antonio">
              <div id="error-nombre" class="text-danger small mt-1" style="display:none;">
                Solo se permiten letras y espacios (no números ni símbolos).
              </div>
            </div>

            <div class="col-md-3">
              <label for="appaterno" class="form-label">Apellido Paterno</label>
              <input type="text" class="form-control" id="appaterno" name="appaterno" value="<?= htmlspecialchars(
                                                                                                $perfil['ap_paterno'] ?? ''
                                                                                              ); ?>" placeholder="">
              <div id="error-appaterno" class="text-danger small mt-1" style="display:none;">
                Solo se permiten letras y espacios (no números ni símbolos).
              </div>
            </div>

            <div class="col-md-3">
              <label for="apmaterno" class="form-label">Apellido Materno</label>
              <input type="text" class="form-control" id="apmaterno" name="apmaterno"
                value="<?= htmlspecialchars($perfil['ap_materno'] ?? ''); ?>">
              <div id="error-apmaterno" class="text-danger small mt-1" style="display:none;">
                Solo se permiten letras y espacios (no números ni símbolos).
              </div>
            </div>

            <div class="col-md-2">
              <label for="edad" class="form-label">Edad</label>
              <input type="number" class="form-control" id="edad" name="edad" min="18" max="99" step="1"
                value="<?= htmlspecialchars($perfil['edad'] ?? ''); ?>">
              <div id="error-edad" class="text-danger small mt-1" style="display:none;">
                La edad permitida es de 18 a 99 años.
              </div>
            </div>
          </div>

          <!-- Segunda línea del formulario -->
          <div class="row g-4 my-1">
            <div class="col-md-3">
              <label for="curp" class="form-label">CURP</label>
              <input type="text" class="form-control" text-uppercase id="curp" name="curp" maxlength="18" oninput="this.value = this.value.toUpperCase()"
                value="<?= htmlspecialchars($perfil['curp'] ?? ''); ?>" data-autojump="18">
              <div id="error-curp" class="text-danger small mt-1" style="display:none;">
                Son 18 caracteres de la CURP con formato oficial válido.
              </div>
            </div>

            <div class="col-md-2">
              <label for="telefono" class="form-label">Teléfono</label>
              <input type="text" class="form-control" id="telefono" maxlength="10" name="telefono"
                value="<?= htmlspecialchars($perfil['num_telefono'] ?? $perfil['telefono'] ?? ''); ?>" placeholder="5555555555" data-autojump="10">
              <div id="error-telefono" class="text-danger small mt-1" style="display:none;">
                El teléfono debe contener 10 dígitos numéricos.
              </div>
            </div>

            <!-- El correo no puede ser modificado -->
            <div class="col-md-5">
              <label for="correo" class="form-label">Correo electrónico</label>
              <input type="email" class="form-control bg-light" id="correo"
                value="<?= htmlspecialchars($_SESSION['correo'] ?? $perfil['correo_electronico'] ?? ''); ?>" reandonly disabled>
              <div class="form-text small">El correo no puede modificarse ni borrar.</div>

            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Sexo</label>
              <select id="sexo" name="sexo" class="form-select">
                <option value="" <?= empty($perfil['genero']) ? 'selected' : ''; ?>
                  >Seleccione...</option>
                <option value="Femenino" <?= ($perfil['genero'] ?? '') === 'Femenino' ? 'selected' : ''; ?>>Femenino</option>
                <option value="Masculino" <?= ($perfil['genero'] ?? '') === 'Masculino' ? 'selected' : ''; ?>>Masculino</option>
              </select>
            </div>
          </div>

          <!-- Tercera línea del formulario -->
          <div class="row g-4 my-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Ocupación</label>
              <select id="selocupacion" name="ocupacion" class="form-select">
                <option value="" <?= empty($perfil['ocupacion']) ? 'selected' : ''; ?>
                 >Seleccione una ocupación</option>
                <option value="Estudiante" <?= (($perfil['ocupacion'] ?? '') === 'Estudiante')
                                              ? 'selected' : ''; ?>>Estudiante</option>
                <option value="Empleado" <?= (($perfil['ocupacion'] ?? '') === 'Empleado')
                                            ? 'selected' : ''; ?>>Empleado(a)</option>
                <option value="Emprendedor" <?= (($perfil['ocupacion'] ?? '') === 'Emprendedor')
                                              ? 'selected' : ''; ?>>Emprendedor(a)/Comerciante</option>
                <option value="AmaCasa" <?= (($perfil['ocupacion'] ?? '') === 'AmaCasa')
                                          ? 'selected' : ''; ?>>Ama de Casa</option>
                <option value="Jubilado" <?= (($perfil['ocupacion'] ?? '') === 'Jubilado')
                                            ? 'selected' : ''; ?>>Jubilado(a)/Pensionado(a)</option>
              </select>
            </div>

            <div class="col-md-5">
              <label for="calle" class="form-label">Dirección (nombre de la calle)</label>
              <input type="text" class="form-control" id="calle" name="calle"
                value="<?= htmlspecialchars($perfil['calle'] ?? ''); ?>">
              <div id="error-calle" class="text-danger small mt-1" style="display:none;">
                Solo se permiten letras, números y espacios (sin símbolos especiales).
              </div>
            </div>

            <div class="col-md-2">
              <label for="numext" class="form-label">No.ext</label>
              <input type="text" class="form-control" id="numext" name="numext" inputmode="numeric" maxlength="10"
                value="<?= htmlspecialchars($perfil['num_exterior'] ?? ''); ?>">
              <div id="error-numext" class="text-danger small mt-1" style="display:none;">
                Solo se permiten números.
              </div>
            </div>

            <div class="col-md-1">
              <label for="numint" class="form-label">No.int</label>
              <input type="text" class="form-control" id="numint" name="numint" maxlength="5"
                value="<?= htmlspecialchars($perfil['num_interior'] ?? ''); ?>">
              <div id="error-numint" class="text-danger small mt-1" style="display:none;">
                Se permiten letras y números (sin símbolos).
              </div>
            </div>
          </div>

          <!-- Guía rápida para el usuario sobre cómo llenar su domicilio -->
          <div class="alert alert-info py-2 px-3 mb-2 d-flex align-items-center justify-content-center small text-center" role="alert" style="background-color: #eef6fb; border-color: #75B0D7; color: #0F4264;">
            <i class="bi bi-info-circle-fill me-2 fs-5 flex-shrink-0" style="color: #387BA7;"></i>
            <div>
              <strong>¿Cómo llenar tu dirección?</strong> Escribe tu <strong>Código Postal</strong> para llenar todo automáticamente.
              <br>Si no lo conoces, selecciona primero el <strong>Estado</strong> (abajo) para elegir Alcaldía y Colonia.
            </div>
          </div>

          <!-- Cuarta línea del formulario -->
          <div class="row g-3 my-1">
            <div class="col-md-2">
              <label for="codigo_postal" class="form-label">Código Postal</label>
              <input type="text" class="form-control" id="codigo_postal" name="codigo_postal"
                value="<?= htmlspecialchars($perfil['codigo_postal'] ?? ''); ?>" maxlength="5">
              <div id="codigoError" class="form-text text-danger" style="display: none;">Ingrese código postal válido.</div>
            </div>

            <div class="col-md-5">
              <label for="colonia_nombre" class="form-label">Colonia</label>
              <select id="colonia_nombre" name="colonia_nombre" class="form-select"
                data-colonia="<?= htmlspecialchars($perfil['nombre_col'] ?? '') ?>"
                onchange="completarCPDesdeColonia()"
                <?= empty($listaColonias) ?: '' ?>>
                <option value="" disabled <?= empty($perfil['nombre_col']) ? 'selected' : '' ?>>
                  Ingresa CP o elige Alcaldía...
                </option>
                <?php if (!empty($listaColonias)): ?>
                  <?php foreach ($listaColonias as $col): ?>
                    <?php $selCol = (!empty($perfil['nombre_col']) && $perfil['nombre_col'] === $col['nombre_col']) ? 'selected' : ''; ?>
                    <option value="<?= htmlspecialchars($col['nombre_col']) ?>"
                      data-cp="<?= htmlspecialchars($col['codigo_postal'] ?? '') ?>"
                      <?= $selCol ?>>
                      <?= htmlspecialchars($col['nombre_col']) ?>
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>


            <div class="col-md-5">
              <label for="alcaldia" class="form-label">Alcaldía/Mpio</label>
              <select id="alcaldia" name="alcaldia_id" class="form-select"
                onchange="cargarColoniasPorAlcaldia()">
                <?= empty($listaMunicipios) ?: '' ?>>
                <option value="" disabled <?= empty($perfil['alcaldia_mpio']) ? 'selected' : '' ?>>
                  Ingresa CP o elige Estado...</option>
                <?php if (!empty($listaMunicipios)): ?>
                  <?php foreach ($listaMunicipios as $mun): ?>
                    <?php $selMun = (!empty($perfil['alcaldia_mpio']) && trim($perfil['alcaldia']) === trim($mun['nombre'])) ? 'selected' : ''; ?>
                    <option value="<?= $mun['id'] ?>" <?= $selMun ?>>
                      <?= htmlspecialchars($mun['nombre']) ?>
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
          </div>

          <!-- Quinta línea del formulario -->
          <div class="row g-3 my-1">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Estado</label>
              <select id="estado" name="estado_id" class="form-select" onchange="cargarMunicipios()">
                <option value="" selected disabled <?= empty($perfil['id_estado']) ? 'selected' : '' ?>>Seleccione...</option>
                <?php if (!empty($listaEstados)): ?>
                  <?php foreach ($listaEstados as $e): ?>
                    <option value="<?= $e['id'] ?>" <?= (isset($perfil['id_estado']) && $perfil['id_estado'] == $e['id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($e['nombre']) ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
          </div>

          <div class="row g-2 my-1">
            <div class="col-md-6">
              <button id="btnGuardar" class="w-100 btn btn-lg fw-bold shadow-sm btn-rupe" style="background-color: #75b0d7;" type="submit">Guardar</button>
            </div>
            <div class="col-md-6">
              <a href="/RUPE/index.php?c=perfilusuario&a=Inicio" class="btn btn-rupe btn-lg w-100 py-2 fw-bold shadow-sm" style="background-color: #75b0d7;">Regresar</a>
            </div>

      </form>
    </main>
  </div>
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/form-validation.js"></script>

</body>


<!-- JAVASCRIPT DE CONTROL  -->
<script>
  //se intenta con esta variable ingresar a la ruta correcta
  const urlControlador = '/RUPE/controladores/usuarios/personalusu.php';

  //Visualizar la foto al seleccionarla
  function visualizarFoto(input) {
    const errorfoto = document.getElementById('error-foto');
    input.classList.remove('is-invalid');
    if (errorfoto) errorfoto.style.display = 'none';

    if (!input.files || !input.files[0]) return;

    const archivo = input.files[0];
    const permitidos = ['image/jpeg', 'image/png'];
    const extesionvalida = /\.(jpg|jpeg|png)$/i.test(archivo.name);
    const maxbytes = 2 * 1024 * 1024; // 2MB

    //Validar el tipo de archivo
    if (!permitidos.includes(archivo.type) || !extesionvalida) {
      input.classList.add('is-invalid');
      //alert('Formato no válido, solo imagenes JPG o PNG');
      if (errorfoto) {
        errorfoto.textContent = 'Formato no válido, solo imagenes JPG o PNG';
        errorfoto.style.display = 'block';
      }
      input.value = ''; //para limpiar el campo y no enviar el archivo
      return;
    }
    //validar el tamaño del archivo
    if (archivo.size > maxbytes) {
      input.classList.add('is-invalid');
      //alert('Imagen excede el tamaño permitido de 2MB');
      if (errorfoto) {
        errorfoto.textContent = 'Imagen excede el tamaño permitido de 2MB';
        errorfoto.style.display = 'block';
      }
      input.value = '';
      return;
    }
    //Muestra una vista previa si es valida la imagen
    const lector = new FileReader();
    lector.onload = function(e) {
      const imgprevia = document.getElementById('FotoPrevia'); //ajusta la etiqueta img
      if (imgprevia) imgprevia.src = e.target.result;
    };
    lector.readAsDataURL(archivo);
  }

  //Para validar los campos de nombre, apellidos y los datos ingresados
  function configurarValidacionSoloLetras(idInput, idError) {
    const input = document.getElementById(idInput);
    const errorDiv = document.getElementById(idError);
    if (!input || !errorDiv) return;

    // Permite letras (con acentos y ñ/ü) y espacios
    const regexInvalidos = /[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g;

    input.addEventListener('input', function() {
      if (regexInvalidos.test(this.value)) {
        this.value = this.value.replace(regexInvalidos, '');
        this.classList.add('is-invalid');
        errorDiv.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorDiv.style.display = 'none';
      }
    });

    // Al salir del campo: oculta el aviso y aplica Inicial Mayúscula
    input.addEventListener('blur', function() {
      this.classList.remove('is-invalid');
      errorDiv.style.display = 'none';
      if (this.value.trim() !== '') {
        this.value = this.value
          .trim()
          .toLocaleLowerCase('es-MX')
          .replace(/(^|\s)([a-záéíóúüñ])/g, (m, esp, letra) => esp + letra.toLocaleUpperCase('es-MX'));
      }
    });
  }

  // Activar en los tres campos
  configurarValidacionSoloLetras('nombre', 'error-nombre');
  configurarValidacionSoloLetras('appaterno', 'error-appaterno');
  configurarValidacionSoloLetras('apmaterno', 'error-apmaterno');

  //validar el campo de la edad
  const inputEdad = document.getElementById('edad');
  const errorEdad = document.getElementById('error-edad');

  if (inputEdad && errorEdad) {
    //Para bloquear signos, puntos y letras
    inputEdad.addEventListener('keydown', function(e) {
      if (['-', '+', 'e', 'E', '.', ','].includes(e.key)) {
        e.preventDefault();
      }
    });

    //Valida mientras se escribe 99 o empieza con 0
    inputEdad.addEventListener('input', function() {
      this.value = this.value.replace(/[^0-9]/g, '');

      if (this.value === '') {
        this.classList.remove('is-invalid');
        errorEdad.style.display = 'none';
        return;
      }

      const valor = parseInt(this.value, 10);
      if (valor > 99 || valor === 18) {
        this.classList.add('is-invalid');
        errorEdad.textContent = 'La edad máxima permitida es 99 años.';
        errorEdad.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorEdad.style.display = 'none';
      }
    });

    //validar el mínimo de 18 años
    inputEdad.addEventListener('blur', function() {
      if (this.value === '') {
        this.classList.remove('is-invalid');
        errorEdad.style.display = 'none';
        return;
      }

      const valor = parseInt(this.value, 10);
      if (valor < 18 || valor > 99) {
        this.classList.add('is-invalid');
        errorEdad.textContent = 'La edad debe estar entre 18 y 99 años.';
        errorEdad.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorEdad.style.display = 'none';
      }
    });
  }

  //Validar CURP 
  const inputCurp = document.getElementById('curp');
  const errorCurp = document.getElementById('error-curp');
  const regexCurpOficial = /^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[0-9A-Z]{2}$/;

  if (inputCurp && errorCurp) {
    inputCurp.addEventListener('input', function() {
      // Convierte a mayúsculas y elimina espacios o símbolos
      const limpio = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
      if (this.value.toUpperCase() !== limpio) {
        this.classList.add('is-invalid');
        errorCurp.textContent = 'La CURP solo acepta letras y números (sin espacios ni símbolos).';
        errorCurp.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorCurp.style.display = 'none';
      }
      this.value = limpio;
    });

    inputCurp.addEventListener('blur', function() {
      if (this.value === '') {
        this.classList.remove('is-invalid');
        errorCurp.style.display = 'none';
        return;
      }
      if (!regexCurpOficial.test(this.value)) {
        this.classList.add('is-invalid');
        errorCurp.textContent = 'CURP inválida: debe tener 18 caracteres con estructura oficial.';
        errorCurp.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorCurp.style.display = 'none';
      }
    });
  }

  //Validar Telefóno
  const inputTel = document.getElementById('telefono');
  const errorTel = document.getElementById('error-telefono');

  if (inputTel && errorTel) {
    inputTel.addEventListener('input', function() {
      const soloNumeros = this.value.replace(/[^0-9]/g, '');
      if (this.value !== soloNumeros) {
        this.classList.add('is-invalid');
        errorTel.textContent = 'Solo se permiten números del 0 al 9.';
        errorTel.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorTel.style.display = 'none';
      }
      this.value = soloNumeros;
    });

    inputTel.addEventListener('blur', function() {
      if (this.value === '') {
        this.classList.remove('is-invalid');
        errorTel.style.display = 'none';
        return;
      }
      if (!/^[0-9]{10}$/.test(this.value)) {
        this.classList.add('is-invalid');
        errorTel.textContent = 'El teléfono debe tener exactamente 10 dígitos.';
        errorTel.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorTel.style.display = 'none';
      }
    });
  }

  // Calle: letras, números, espacios y Inicial Mayúscula
  const inputCalle = document.getElementById('calle');
  const errorCalle = document.getElementById('error-calle');

  if (inputCalle && errorCalle) {
    const regexCalleInvalidos = /[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]/g;

    inputCalle.addEventListener('input', function() {
      if (regexCalleInvalidos.test(this.value)) {
        this.value = this.value.replace(regexCalleInvalidos, '');
        this.classList.add('is-invalid');
        errorCalle.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorCalle.style.display = 'none';
      }
    });

    inputCalle.addEventListener('blur', function() {
      this.classList.remove('is-invalid');
      errorCalle.style.display = 'none';
      if (this.value.trim() !== '') {
        this.value = this.value
          .trim()
          .toLocaleLowerCase('es-MX')
          .replace(/(^|\s)([a-záéíóúüñ])/g, (m, esp, letra) => esp + letra.toLocaleUpperCase('es-MX'));
      }
    });
  }

  //Número Exterior: números del 0 al 9
  const inputNumExt = document.getElementById('numext');
  const errorNumExt = document.getElementById('error-numext');
  if (inputNumExt && errorNumExt) {
    inputNumExt.addEventListener('input', function() {
      const limpio = this.value.replace(/[^0-9]/g, '');
      if (this.value !== limpio) {
        this.classList.add('is-invalid');
        errorNumExt.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorNumExt.style.display = 'none';
      }
      this.value = limpio;
    });
    inputNumExt.addEventListener('blur', function() {
      this.classList.remove('is-invalid');
      errorNumExt.style.display = 'none';
    });
  }

  //Número Interior: letras y números (alfanumérico en mayúsculas)
  const inputNumInt = document.getElementById('numint');
  const errorNumInt = document.getElementById('error-numint');
  if (inputNumInt && errorNumInt) {
    inputNumInt.addEventListener('input', function() {
      const limpio = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
      if (this.value.toUpperCase() !== limpio) {
        this.classList.add('is-invalid');
        errorNumInt.style.display = 'block';
      } else {
        this.classList.remove('is-invalid');
        errorNumInt.style.display = 'none';
      }
      this.value = limpio;
    });
    inputNumInt.addEventListener('blur', function() {
      this.classList.remove('is-invalid');
      errorNumInt.style.display = 'none';
    });
  }

  //Llenado manual de alcaldias/municipios ya que el usuario tendra la opción de elegir que campos llenar
  function cargarMunicipios() {
    const estadoId = document.getElementById('estado').value;
    const selectAlcaldia = document.getElementById('alcaldia');
    const selectColonia = document.getElementById('colonia_nombre');

    selectAlcaldia.innerHTML = '<option value="" selected disabled>Cargando...</option>';
    selectAlcaldia.disabled = true;
    selectColonia.innerHTML = '<option value="" selected disable>Ingresa CP o elige Alcaldía...</option>';
    selectColonia.disabled = true;

    if (!estadoId) return;

    fetch(`${urlControlador}?action=getMunicipios&estado_id=${estadoId}`)
      .then(res => res.json())
      .then(municipios => {
        //.then(data => {
        selectAlcaldia.innerHTML = '<option value="" selected disabled>Ingresa CP o elige Estado primero...</option>';
        if (Array.isArray(municipios) && municipios.length > 0) {
          municipios.forEach(m => {
            const option = document.createElement('option');
            option.value = m.id;
            option.textContent = m.nombre;
            selectAlcaldia.appendChild(option);
          });
          selectAlcaldia.disabled = false;
        }
      })
      .catch(err => console.error('Error al cargar alcaldías:', err));
  }
  //En caso de requerir llenar Colonias al elegir Alcaldía y no codigo postal
  function cargarColoniasPorAlcaldia() {
    const selectAlcaldia = document.getElementById('alcaldia');
    const selectColonia = document.getElementById('colonia_nombre');
    const alcaldiaNombre = selectAlcaldia.options[selectAlcaldia.selectedIndex].text;

    selectColonia.innerHTML = '<option value="" selected disabled>Cargando colonias...</option>';
    selectColonia.disabled = true;

    if (!alcaldiaNombre || alcaldiaNombre === 'Seleccione...') return;

    fetch(`${urlControlador}?action=getColoniasPorAlcaldia&alcaldia_nombre=${encodeURIComponent(alcaldiaNombre)}`)
      .then(res => res.json())
      .then(data => {
        selectColonia.innerHTML = '<option value="" selected disabled>Seleccione una colonia...</option>';
        if (Array.isArray(data) && data.length > 0) {
          data.forEach(registro => {
            const option = document.createElement('option');
            option.value = registro.nombre_col;
            option.textContent = registro.nombre_col;
            option.dataset.cp = registro.codigo_postal; // Guarda el CP oculto
            selectColonia.appendChild(option);
          });
          selectColonia.disabled = false;
        } else {
          selectColonia.innerHTML = '<option value="" selected disabled>Sin colonias registradas</option>';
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
      if (inputCP) {
        inputCP.value = String(cp).padStart(5, '0');
      }
    }
  }
  //Para obtener el CP al elegir la Colonia
  function autocompletarCP() {
    const selectColonia = document.getElementById('colonia_nombre');
    const inputCodigo = document.getElementById('codigo_postal');
    const errorDiv = document.getElementById('codigoError');
    const opcion = selectColonia.options[selectColonia.selectedIndex];

    if (opcion && opcion.dataset.cp) {
      inputCodigo.value = opcion.dataset.cp;
      if (errorDiv) errorDiv.style.display = 'none';
      //inputCodigo.dispatchEvent(new Event('change'));
    }
  }

  //Validar y/o seleccionar al ingresar codigo postal
  document.getElementById('codigo_postal').addEventListener('input', function(e) {
    const valorOriginal = e.target.value;
    const cp = valorOriginal.replace(/[^0-9]/g, '').slice(0, 5); //Elimina letras y simbolos del CP y limita a 5 digitos
    const selectColonia = document.getElementById('colonia_nombre');
    const selectEstado = document.getElementById('estado');
    const selectAlcaldia = document.getElementById('alcaldia');
    const errorDiv = document.getElementById('codigoError');

    //Validar que solo se reciban números y que sean 5 dígitos
    if (valorOriginal !== cp) {
      e.target.value = cp;
      e.target.classList.add('is-invalid');
      if (errorDiv) {
        errorDiv.textContent = 'Solo se permiten números del 0 al 9.';
        errorDiv.style.display = 'block';
      }
      return;
    }
    //si ingreso números validos, quitar el error
    e.target.classList.remove('is-invalid');
    if (errorDiv) {
      errorDiv.style.display = 'none';
      errorDiv.textContent = '';
    }
    //busca colonias cuando hay 5 digitos y que sean números
    if (cp.length === 5 && /^\d+$/.test(cp)) {
      selectColonia.innerHTML = '<option value="">Cargando...</option>';
      selectColonia.disabled = true;

      fetch(`${urlControlador}?action=getColoniasPorCP&cp=${cp}`)
        .then(response => response.json())
        .then(data => {
          if (Array.isArray(data) && data.length > 0) {
            const primerRegistro = data[0];
            const nombreEstado = primerRegistro.nombre_edo ? primerRegistro.nombre_edo.trim() : "";
            const alcaldiaNombreTarget = primerRegistro.alcaldia_mpio ? primerRegistro.alcaldia_mpio.trim() : "";

            //Restricción para Ciudad de México y Estado de México
            if (nombreEstado !== "Ciudad de México" && nombreEstado !== "México") {
              mostrarError('RUPE solo opera en Ciudad de México y Estado de México.');
              bloquearControles();
              return;
            }
            //Para la seleccion de Estado
            selectEstado.value = primerRegistro.id_estado;
            selectEstado.style.pointerEvents = "none";
            selectEstado.style.backgroundColor = "#e9ecef";

            //Seleccion de alcaldia por nombre
            fetch(`${urlControlador}?action=getMunicipios&estado_id=${primerRegistro.id_estado}`)
              .then(res => res.json())
              .then(municipios => {
                selectAlcaldia.innerHTML = '<option value="" selected disabled>Seleccione...</option>';
                if (Array.isArray(municipios) && municipios.length > 0) {
                  municipios.forEach(m => {
                    const option = document.createElement('option');
                    option.value = m.id;
                    option.textContent = m.nombre;
                    if (m.nombre.trim().toUpperCase() === alcaldiaNombreTarget.toUpperCase()) {
                      option.selected = true;
                    }
                    selectAlcaldia.appendChild(option);
                  });
                  selectAlcaldia.disabled = false;
                  selectAlcaldia.style.pointerEvents = "none";
                  selectAlcaldia.style.backgroundColor = "#e9ecef";
                }
              });
            //Mostrar y habilitar colonias
            const coloniaGuardada = selectColonia.dataset.colonia || "";
            selectColonia.innerHTML = '<option value="" selected disabled>Seleccione una colonia...</option>';
            data.forEach(registro => {
              const option = document.createElement('option');
              option.value = registro.nombre_col;
              option.textContent = registro.nombre_col;
              if (coloniaGuardada && registro.nombre_col.trim().toUpperCase() === coloniaGuardada.trim().toUpperCase()) {
                option.selected = true;
              }
              selectColonia.appendChild(option);
            });
            selectColonia.disabled = false;
          } else {
            mostrarError('Código postal no encontrado para la zona');
            bloquearControles();
          }
        })
        .catch(err => {
          mostrarError('Error al conectar a la base de datos');
          console.error(err);
        });
    } else {
      //restaurar si se borran digitos
      selectEstado.value = "";
      selectEstado.style.pointerEvents = "";
      selectEstado.style.backgroundColor = "";
      selectAlcaldia.innerHTML = '<option value="" selected disabled>Ingresa CP o elige Estado...</option>';
      selectAlcaldia.disabled = true;
      selectAlcaldia.style.pointerEvents = "";
      selectAlcaldia.style.backgroundColor = "";
      selectColonia.innerHTML = '<option value="" selected disabled>Ingresa CP o elige Alcaldía...</option>';
      selectColonia.disabled = true;
    }
  });

  function mostrarError(mensaje) {
    const inputCP = document.getElementById('codigo_postal');
    const errorDiv = document.getElementById('codigoError');
    const selectColonia = document.getElementById('colonia_nombre');

    if (inputCP) {
      inputCP.classList.add('is-invalid');
    }
    if (errorDiv) {
      errorDiv.textContent = mensaje;
      errorDiv.style.display = 'block';
    }
    if (selectColonia) {
      selectColonia.innerHTML = '<option value="" selected disabled>CP no permitido</option>';
      selectColonia.disabled = true;
    }   
  }

  function bloquearControles() {
    const selectEstado = document.getElementById('estado');
    const selectAlcaldia = document.getElementById('alcaldia');
    
    if (selectEstado) {
      selectEstado.value = "";
      selectEstado.style.pointerEvents = "none";
      selectEstado.style.backgroundColor = "#e9ecef";
    }
    if (selectAlcaldia) {
      selectAlcaldia.innerHTML = '<option value="" selected disabled>No permitido</option>';
      selectAlcaldia.disabled = true;
      selectAlcaldia.style.backgroundColor = "#e9ecef";
    }    
  }  

  //Cargar ubicación al ingresar al formulario si existe un codigo postal
  window.addEventListener('load', function() {
    const inputCP = document.getElementById('codigo_postal');
    if (inputCP && inputCP.value.trim().length === 5) {
      inputCP.dispatchEvent(new Event('input'));
    }
  });

  //Confirmar que los select se envien por POST al guardar
  document.querySelector('form.needs-validation').addEventListener('submit', function(e) {
    document.getElementById('colonia_nombre').disabled = false;
    document.getElementById('alcaldia').disabled = false;
    document.getElementById('estado').disabled = false;
    if (col) col.disabled = false;
    if (alc) alc.disabled = false;
    if (edo) edo.disabled = false;
    
    const inputCP = document.getElementById('codigo_postal');
    const errorCP = document.getElementById('codigoError');
    if (inputCP && inputCP.value.trim() !== '' && !/^[0-9]{5}$/.test(inputCP.value.trim())) {
      inputCP.classList.add('is-invalid');
      if (errorCP) {
        errorCP.textContent = 'El código postal debe tener 5 dígitos';
        errorCP.style.display = 'block';
      }
      e.preventDefault();
      inputCP.focus();
      return;
    }
  });
  //validar que los campos fueron llenados y pasar automaticamente al siguiente
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formPerfil') || document.querySelector('form');
    if (!form) return;

    // Función auxiliar para mover el foco al siguiente campo visible y habilitado
    function enfocarSiguienteCampo(actual) {
      const campos = Array.from(form.querySelectorAll('input:not([type="hidden"]):not([readonly]):not([disabled]), select:not([disabled]), textarea:not([disabled]), button[type="submit"]'))
        .filter(el => el.offsetParent !== null);
      const indice = campos.indexOf(actual);
      if (indice > -1 && indice + 1 < campos.length) {
        campos[indice + 1].focus();
      }
    }

    //Auto-avance cuando longitud fija como CP, Teléfono, CURP está completo y sin errores
    form.querySelectorAll('[data-autojump]').forEach(input => {
      input.addEventListener('input', function() {
        const longitudRequerida = parseInt(this.dataset.autojump, 10);
        if (this.value.length === longitudRequerida && !this.classList.contains('is-invalid')) {
          enfocarSiguienteCampo(this);
        }
      });
    });

    //Auto-avance al elegir una opción en menús desplegables
    form.querySelectorAll('select').forEach(select => {
      select.addEventListener('change', function() {
        if (this.value !== '') {
          setTimeout(() => enfocarSiguienteCampo(this), 150);
        }
      });
    });

    //Al presionar "Enter" en cualquier campo de texto válido, pasa al siguiente campo
    form.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && e.target.type !== 'submit') {
        e.preventDefault();
        if (!e.target.classList.contains('is-invalid')) {
          enfocarSiguienteCampo(e.target);
        }
      }
    });
  });

  (function() {
    const urlActual = window.location.href;

    //Para aplilar varios estados inciales y absorber clics repetidos
    for (let i = 0; i < 5; i++) {
      window.history.pushState(null, "", urlActual);
    }
    //Insertar estado actual en el historial para neutralizar el botón "Atrás"
    //window.history.pushState(null, "", window.location.href);

    //Cada que se presione atras o adelante, vuelve a apilar
    window.addEventListener("popstate", function() {
      window.history.pushState(null, "", urlActual);
      window.history.pushState(null, "", urlActual);
    });

    //Si el navegador intenta cargar la vista desde caché al usar las flechas, forzar recarga limpia
    window.addEventListener("pageshow", function(event) {
      const nav = performance.getEntriesByType("navigation");
      if (event.persisted || (nav.length > 0 && nav[0].type === "bac_forward")) {
        window.location.replace(urlActual);
      }
    });
  })();
</script>