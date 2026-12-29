<?php
$errorActualServidor  = $_SESSION['error_contrasena_actual'] ?? '';
$errorNuevaServidor   = $_SESSION['error_contrasena_nueva'] ?? '';
$errorConfirmServidor = $_SESSION['error_contrasena_confirm'] ?? '';

unset(
    $_SESSION['error_contrasena_actual'],
    $_SESSION['error_contrasena_nueva'],
    $_SESSION['error_contrasena_confirm']
);
?>

<main class="container py-5 mt-3">
    <section class="pt-3">
        <div class="col-md-7 col-lg-5 mx-auto">
            <div class="p-2 mb-1 text-black rounded-3 shadow-sm" style="background-color: #75b0d7;">
                <h4 class="fw-bold mb-1">Cambiar Contraseña</h4>
                <p class="mb-0 small">Modifica tu contraseña para mayor seguridad en tu cuenta RUPE.</p>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <form id="formCambiarContrasena" action="/RUPE2/index.php?c=cuentasusu&a=guardarContrasena" method="POST" novalidate>

                        <div class="mb-3">
                            <label for="contrasena_actual" class="form-label fw-semibold">Contraseña actual</label>
                            <input type="password" class="form-control <?= $errorActualServidor !== '' ? 'is-invalid' : '' ?>"
                                id="contrasena_actual" name="contrasena_actual" required>
                            <div id="error-actual" class="text-danger small mt-1" style="display: <?= $errorActualServidor !== '' ? 'block' : 'none' ?>;">
                                <?= htmlspecialchars($errorActualServidor) ?>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="mb-3">
                            <label for="contrasena_nueva" class="form-label fw-semibold">Nueva contraseña</label>
                            <input type="password" class="form-control <?= $errorNuevaServidor !== '' ? 'is-invalid' : '' ?>"
                                id="contrasena_nueva" name="contrasena_nueva" minlength="8" required>
                            <div class="form-text small">Mínimo 8 caracteres, incluyendo al menos una letra, un número y un símbolo (ej. @, #, $, %, &amp;).</div>
                            <div id="error-nueva" class="text-danger small mt-1" style="display: <?= $errorNuevaServidor !== '' ? 'block' : 'none' ?>;">
                                <?= htmlspecialchars($errorNuevaServidor) ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="contrasena_confirm" class="form-label fw-semibold">Confirmar nueva contraseña</label>
                            <input type="password" class="form-control <?= $errorConfirmServidor !== '' ? 'is-invalid' : '' ?>"
                                id="contrasena_confirm" name="contrasena_confirm" minlength="8" required>
                            <div id="error-confirm" class="text-danger small mt-1" style="display: <?= $errorConfirmServidor !== '' ? 'block' : 'none' ?>;">
                                <?= htmlspecialchars($errorConfirmServidor) ?>
                            </div>
                        </div>

                        <?php
                        $urlPerfil = (!empty($_SESSION['id_roles']) && ($_SESSION['id_roles'] == 1 || $_SESSION['id_roles'] === 'administrador'))
                            ? '/RUPE2/index.php?c=perfiladministrador&a=Inicio'
                            : '/RUPE2/index.php?c=perfilusuario&a=Inicio';
                        ?>
                        <div class="d-flex flex-nowrap gap-2">
                            <button type="submit" class="btn btn-sm fw-bold text-dark w-50 d-flex align-items-center justify-content-center shadow-sm" style="background-color: #75B0D7;">
                                Guardar
                            </button>
                            <a href="<?= $urlPerfil ?>" class="btn btn-outline-secondary btn-sm fw-bold w-50 d-flex align-items-center justify-content-center">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Modal de Confirmación para Cambiar Contraseña -->
<div class="modal fade" id="modalConfirmarContrasena" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2 text-white" style="background-color: #387ba7 !important;">
                <h6 class="modal-title fw-bold mb-0">Confirmar cambio</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center py-3 px-3">
                <p class="small mb-0 text-dark">¿Estás seguro de que deseas modificar tu contraseña actual?</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btnConfirmarCambioPass" class="btn btn-sm px-3 fw-bold text-dark" style="background-color: #75b0d7;">
                    Sí, cambiar
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form         = document.getElementById('formCambiarContrasena');
        const actualInput  = document.getElementById('contrasena_actual');
        const nuevaInput   = document.getElementById('contrasena_nueva');
        const confirmInput = document.getElementById('contrasena_confirm');

        const errActual  = document.getElementById('error-actual');
        const errNueva   = document.getElementById('error-nueva');
        const errConfirm = document.getElementById('error-confirm');

        // Mínimo 8 caracteres, al menos una letra, un número y un símbolo, sin espacios
        const regexContrasenaSegura = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,}$/;

        function marcarError(input, divError, mensaje) {
            input.classList.add('is-invalid');
            divError.textContent = mensaje;
            divError.style.display = 'block';
            return false;
        }

        function limpiarError(input, divError) {
            input.classList.remove('is-invalid');
            divError.textContent = '';
            divError.style.display = 'none';
            return true;
        }

        function validarActual(mostrarVacio = false) {
            if (actualInput.value.trim() === '') {
                return mostrarVacio
                    ? marcarError(actualInput, errActual, 'Ingresa tu contraseña actual.')
                    : limpiarError(actualInput, errActual);
            }
            return limpiarError(actualInput, errActual);
        }

        function validarNueva(mostrarVacio = false) {
            const val = nuevaInput.value;
            if (val === '') {
                return mostrarVacio
                    ? marcarError(nuevaInput, errNueva, 'Ingresa una nueva contraseña.')
                    : limpiarError(nuevaInput, errNueva);
            }
            if (/\s/.test(val)) {
                return marcarError(nuevaInput, errNueva, 'La contraseña no debe contener espacios.');
            }
            if (!regexContrasenaSegura.test(val)) {
                return marcarError(nuevaInput, errNueva, 'Debe tener mínimo 8 caracteres e incluir al menos una letra, un número y un símbolo (ej. @, #, $, %, &).');
            }
            if (actualInput.value !== '' && val === actualInput.value) {
                return marcarError(nuevaInput, errNueva, 'La nueva contraseña debe ser diferente a la actual.');
            }
            return limpiarError(nuevaInput, errNueva);
        }

        function validarConfirmacion(mostrarVacio = false) {
            const val = confirmInput.value;
            if (val === '') {
                return mostrarVacio
                    ? marcarError(confirmInput, errConfirm, 'Confirma tu nueva contraseña.')
                    : limpiarError(confirmInput, errConfirm);
            }
            if (val !== nuevaInput.value) {
                return marcarError(confirmInput, errConfirm, 'Las contraseñas no coinciden.');
            }
            return limpiarError(confirmInput, errConfirm);
        }

        // --- VERIFICACIÓN EN SERVIDOR AL DAR TAB O SALIR DEL CAMPO ACTUAL ---
        let actualVerificadaOk = false;

        async function verificarActualEnServidor() {
            if (!validarActual(true)) {
                actualVerificadaOk = false;
                return false;
            }

            const datos = new FormData();
            datos.append('contrasena_actual', actualInput.value);

            try {
                const res  = await fetch('/RUPE2/index.php?c=cuentasusu&a=verificarActual', {
                    method: 'POST',
                    body: datos
                });
                const resp = await res.json();

                if (resp.ok) {
                    actualVerificadaOk = true;
                    limpiarError(actualInput, errActual);
                    return true;
                } else {
                    actualVerificadaOk = false;
                    marcarError(actualInput, errActual, resp.mensaje || 'La contraseña actual ingresada es incorrecta.');
                    return false;
                }
            } catch (e) {
                actualVerificadaOk = false;
                marcarError(actualInput, errActual, 'No se pudo verificar la contraseña actual.');
                return false;
            }
        }
        let temporizadorVerif = null;

        actualInput.addEventListener('input', () => {
            actualVerificadaOk = false;
            clearTimeout(temporizadorVerif);
            limpiarError(actualInput, errActual);

            if (nuevaInput.value !== '') validarNueva(false);

            //solo verifica automaticamente cuando ya escribio al menos 8 caracteres
            if (actualInput.value.length >= 8) {
                temporizadorVerif = setTimeout(() => {
                    verificarActualEnServidor();
                }, 600);                
            }                
        });

        actualInput.addEventListener('blur', () => {
            clearTimeout(temporizadorVerif);
            verificarActualEnServidor();
        });

        nuevaInput.addEventListener('input', () => {
            validarNueva(false);
            if (confirmInput.value !== '') validarConfirmacion(false);
        });
        nuevaInput.addEventListener('blur', () => validarNueva(true));

        confirmInput.addEventListener('input', () => validarConfirmacion(false));
        confirmInput.addEventListener('blur', () => validarConfirmacion(true));

        let envioConfirmadoPass = false;

        form.addEventListener('submit', async function(e) {
            if (envioConfirmadoPass) return;
            e.preventDefault();

            const btnGuardar = form.querySelector('button[type="submit"]');
            if (btnGuardar) {
                btnGuardar.disabled = true;
                btnGuardar.textContent = 'Verificando...';
            }

            const okActual  = actualVerificadaOk ? true : await verificarActualEnServidor();
            const okNueva   = validarNueva(true);
            const okConfirm = validarConfirmacion(true);

            if (btnGuardar) {
                btnGuardar.disabled = false;
                btnGuardar.textContent = 'Guardar';
            }

            if (!okActual || !okNueva || !okConfirm) {
                const primerInvalido = form.querySelector('.is-invalid');
                if (primerInvalido) primerInvalido.focus();
                return;
            }

            const modalEl = document.getElementById('modalConfirmarContrasena');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                envioConfirmadoPass = true;
                HTMLFormElement.prototype.submit.call(form);
            }
        });

        const btnConfirmarPass = document.getElementById('btnConfirmarCambioPass');
        if (btnConfirmarPass) {
            btnConfirmarPass.addEventListener('click', function() {
                envioConfirmadoPass = true;
                HTMLFormElement.prototype.submit.call(form);
            });
        }
    });
</script>
