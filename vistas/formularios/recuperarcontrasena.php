<?php
$paso         = $_SESSION['recup_paso'] ?? 1;
$correoGuard  = $_SESSION['recup_correo'] ?? '';
$codigoLocal  = $_SESSION['codigo_prueba_local'] ?? '';

$errCorreo    = $_SESSION['error_recup_correo'] ?? '';
$errCodigo    = $_SESSION['error_recup_codigo'] ?? '';
$errNueva     = $_SESSION['error_recup_nueva'] ?? '';
$errConfirm   = $_SESSION['error_recup_confirm'] ?? '';

unset(
    $_SESSION['error_recup_correo'],
    $_SESSION['error_recup_codigo'],
    $_SESSION['error_recup_nueva'],
    $_SESSION['error_recup_confirm']
);
?>

<main class="container py-5 mt-3">
    <section class="pt-3">
        <div class="col-md-7 col-lg-5 mx-auto">
            <div class="p-2 mb-1 text-black rounded-3 shadow-sm" style="background-color: #75b0d7;">
                <h4 class="fw-bold mb-1">Recuperar Contraseña</h4>
                <p class="mb-0 small">Restablece el acceso a tu cuenta RUPE mediante un código de verificación.</p>
            </div>

            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">

                    <?php if ($paso === 1): ?>
                        <!-- PASO 1: SOLICITAR CÓDIGO -->
                        <form id="formSolicitarCodigo" action="/RUPE2/index.php?c=recuperar&a=enviarCodigo" method="POST" novalidate>
                            <div class="mb-3">
                                <label for="correo_recup" class="form-label fw-semibold">Correo Electrónico registrado</label>
                                <input type="email"
                                    class="form-control <?= $errCorreo !== '' ? 'is-invalid' : '' ?>"
                                    id="correo_recup"
                                    name="correo"
                                    value="<?= htmlspecialchars($correoGuard) ?>"
                                    placeholder="ejemplo@correo.com"
                                    required>
                                <div class="form-text small">Te enviaremos un código de 6 dígitos válido por 15 minutos.</div>
                                <div id="err-correo-recup" class="text-danger small mt-1" style="display: <?= $errCorreo !== '' ? 'block' : 'none' ?>;">
                                    <?= htmlspecialchars($errCorreo) ?>
                                </div>
                            </div>

                            <div class="d-flex flex-nowrap gap-2 mt-4">
                                <button type="submit" class="btn btn-sm fw-bold text-dark w-50 py-2 shadow-sm" style="background-color: #75B0D7;">
                                    Enviar código
                                </button>
                                <a href="/RUPE2/index.php?c=iniciarsesion&a=Inicio" class="btn btn-outline-secondary btn-sm fw-bold w-50 py-2 d-flex align-items-center justify-content-center">
                                    Cancelar
                                </a>
                            </div>
                        </form>

                    <?php else: ?>
                        <!-- PASO 2: INGRESAR CÓDIGO Y NUEVA CONTRASEÑA -->
                        <div class="alert alert-light border small py-2 px-3 mb-3">
                            Código enviado a: <strong><?= htmlspecialchars($correoGuard) ?></strong>
                            <a href="/RUPE2/index.php?c=recuperar&a=reiniciar" class="float-end text-decoration-none" style="color: #0f4264;">Cambiar correo</a>
                        </div>

                        <?php if ($codigoLocal !== ''): ?>
                            <div class="alert alert-info small py-2 px-3 mb-3 text-center">
                                <strong>Modo pruebas (localhost):</strong><br>
                                Tu código de verificación es: <span class="badge bg-dark fs-6"><?= htmlspecialchars($codigoLocal) ?></span>
                            </div>
                        <?php endif; ?>

                        <form id="formRestablecer" action="/RUPE2/index.php?c=recuperar&a=restablecer" method="POST" novalidate>
                            <input type="hidden" name="correo" value="<?= htmlspecialchars($correoGuard) ?>">

                            <div class="mb-3">
                                <label for="codigo_recup" class="form-label fw-semibold">Código de verificación (6 dígitos)</label>
                                <input type="text"
                                    class="form-control text-center fw-bold <?= $errCodigo !== '' ? 'is-invalid' : '' ?>"
                                    id="codigo_recup"
                                    name="codigo"
                                    maxlength="6"
                                    inputmode="numeric"
                                    placeholder="000000"
                                    required>
                                <div id="err-codigo-recup" class="text-danger small mt-1" style="display: <?= $errCodigo !== '' ? 'block' : 'none' ?>;">
                                    <?= htmlspecialchars($errCodigo) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="nueva_recup" class="form-label fw-semibold">Nueva contraseña</label>
                                <input type="password"
                                    class="form-control <?= $errNueva !== '' ? 'is-invalid' : '' ?>"
                                    id="nueva_recup"
                                    name="contrasena_nueva"
                                    minlength="8"
                                    required>
                                <div class="form-text small">Mínimo 8 caracteres: mayúscula, minúscula, número y símbolo (ej. @, #, $, %, &amp;).</div>
                                <div id="err-nueva-recup" class="text-danger small mt-1" style="display: <?= $errNueva !== '' ? 'block' : 'none' ?>;">
                                    <?= htmlspecialchars($errNueva) ?>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="confirm_recup" class="form-label fw-semibold">Confirmar nueva contraseña</label>
                                <input type="password"
                                    class="form-control <?= $errConfirm !== '' ? 'is-invalid' : '' ?>"
                                    id="confirm_recup"
                                    name="contrasena_confirm"
                                    minlength="8"
                                    required>
                                <div id="err-confirm-recup" class="text-danger small mt-1" style="display: <?= $errConfirm !== '' ? 'block' : 'none' ?>;">
                                    <?= htmlspecialchars($errConfirm) ?>
                                </div>
                            </div>

                            <div class="d-flex flex-nowrap gap-2">
                                <button type="submit" class="btn btn-sm fw-bold text-dark w-50 py-2 shadow-sm" style="background-color: #75B0D7;">
                                    Restablecer
                                </button>
                                <a href="/RUPE2/index.php?c=recuperar&a=reiniciar" class="btn btn-outline-secondary btn-sm fw-bold w-50 py-2 d-flex align-items-center justify-content-center">
                                    Cancelar
                                </a>
                            </div>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>
</main>

<script>
    window.addEventListener("pageshow", function(event) {
        if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
            window.location.replace("/RUPE2/index.php?c=iniciarsesion&a=Inicio");
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        const regexCorreo = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        const regexPass = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,}$/;

        function marcarError(input, div, msg) {
            if (input) input.classList.add("is-invalid");
            if (div) {
                div.textContent = msg;
                div.style.display = "block";
            }
            return false;
        }

        function limpiarError(input, div) {
            if (input) input.classList.remove("is-invalid");
            if (div) {
                div.textContent = "";
                div.style.display = "none";
            }
            return true;
        }

        // Validación Paso 1
        const formPaso1 = document.getElementById("formSolicitarCodigo");
        if (formPaso1) {
            const correo = document.getElementById("correo_recup");
            const errC = document.getElementById("err-correo-recup");

            const valCorreo = (vacio = false) => {
                const v = correo.value.trim();
                if (v === "") return vacio ? marcarError(correo, errC, "Ingresa tu correo electrónico.") : limpiarError(correo, errC);
                if (!regexCorreo.test(v)) return marcarError(correo, errC, "Ingresa un correo electrónico válido.");
                return limpiarError(correo, errC);
            };

            correo.addEventListener("input", () => valCorreo(false));
            correo.addEventListener("blur", () => {
                correo.value = correo.value.trim().toLowerCase();
                valCorreo(true);
            });
            formPaso1.addEventListener("submit", (e) => {
                if (!valCorreo(true)) {
                    e.preventDefault();
                    correo.focus();
                }
            });
        }

        // Validación Paso 2
        const formPaso2 = document.getElementById("formRestablecer");
        if (formPaso2) {
            const codigo = document.getElementById("codigo_recup");
            const nueva = document.getElementById("nueva_recup");
            const confirm = document.getElementById("confirm_recup");

            const errCod = document.getElementById("err-codigo-recup");
            const errNva = document.getElementById("err-nueva-recup");
            const errConf = document.getElementById("err-confirm-recup");

            codigo.addEventListener("input", () => {
                codigo.value = codigo.value.replace(/\D/g, "").slice(0, 6);
                if (codigo.value.length === 6) limpiarError(codigo, errCod);
            });
            const valCodigo = () => /^\d{6}$/.test(codigo.value) ?
                limpiarError(codigo, errCod) :
                marcarError(codigo, errCod, "Ingresa el código numérico de 6 dígitos.");
            const valNueva = (vacio = false) => {
                const v = nueva.value;
                if (v === "") return vacio ? marcarError(nueva, errNva, "Ingresa tu nueva contraseña.") : limpiarError(nueva, errNva);
                if (/\s/.test(v)) return marcarError(nueva, errNva, "La contraseña no debe contener espacios.");
                if (!regexPass.test(v)) return marcarError(nueva, errNva, "Mínimo 8 caracteres: mayúscula, minúscula, número y símbolo (ej. @, #, $, %, &).");
                return limpiarError(nueva, errNva);
            };
            const valConfirm = (vacio = false) => {
                const v = confirm.value;
                if (v === "") return vacio ? marcarError(confirm, errConf, "Confirma tu nueva contraseña.") : limpiarError(confirm, errConf);
                if (v !== nueva.value) return marcarError(confirm, errConf, "Las contraseñas no coinciden.");
                return limpiarError(confirm, errConf);
            };
            codigo.addEventListener("blur", valCodigo);
            nueva.addEventListener("input", () => {
                valNueva(false);
                if (confirm.value !== "") valConfirm(false);
            });
            nueva.addEventListener("blur", () => valNueva(true));
            confirm.addEventListener("input", () => valConfirm(false));
            confirm.addEventListener("blur", () => valConfirm(true));
            formPaso2.addEventListener("submit", (e) => {
                const ok1 = valCodigo();
                const ok2 = valNueva(true);
                const ok3 = valConfirm(true);
                if (!ok1 || !ok2 || !ok3) {
                    e.preventDefault();
                    const inv = formPaso2.querySelector(".is-invalid");
                    if (inv) inv.focus();
                }
            });
        }
    });
</script>