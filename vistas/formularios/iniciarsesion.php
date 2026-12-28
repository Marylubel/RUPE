<div class="container my-2">
    <div class="card shadow-lg p-2 mx-auto" style="max-width: 900px;">
        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small my-2 fw-bold" role="alert">
                🐾 <?php echo htmlspecialchars($_SESSION['mensaje_exito']); ?>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php
            unset($_SESSION['mensaje_exito']);
        endif;
        ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center py-2 px-2 small fw-bold mb-2">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php
        $valorCorreo = isset($_POST['correo'])
            ? htmlspecialchars(trim($_POST['correo']))
            : (isset($_COOKIE['rupe_usuario']) ? htmlspecialchars($_COOKIE['rupe_usuario']) : '');

        $errorPassServidor = !empty($error) && (
            stripos($error, 'incorrect') !== false || 
            stripos($error, 'contraseña') !== false || 
            stripos($error, 'obligatorios') !== false
        );
        ?>

        <h1 class="text-center mb-0 fw-bold" style="color: #0F4264;">RUPE</h1>
        <h3 class="h6 text-muted mb-3 text-center">INICIAR SESIÓN</h3>
        <form id="formLogin" action="index.php?c=iniciarsesion&a=Validar" method="POST" novalidate>
            <div class="row g-4 align-items-center">

                <div class="col-md-5 text-center d-flex align-items-center justify-content-center">
                    <img src="/RUPE2/assets/imagenes/collageperros.jpg"
                        onerror="this.onerror=null; this.src='/RUPE2/assets/fotos/Mascota.jpg';"
                        alt="Collage Perros"
                        class="img-fluid rounded shadow-sm w-100"
                        style="object-fit: cover; max-height: 430px;">
                </div>

                <div class="col-md-7">
                    <div class="mx-auto" style="max-width: 350px;">
                        <div class="mb-3">
                            <label for="correoInput" class="form-label fw-semibold mb-1">Correo Electrónico</label>
                            <input type="email" name="correo" class="form-control form-control-sm" id="correoInput" value="<?php echo $valorCorreo; ?>" placeholder="name@example.com" required>
                            <div id="errorCorreoLogin" class="text-danger small mt-1" style="display: none;"></div>
                        </div>

                        <div class="mb-2">
                            <label for="floatingPassword" class="form-label fw-semibold mb-1">Contraseña</label>
                            <input type="password" name="contrasena"
                                class="form-control form-control-sm <?php echo $errorPassServidor ? 'is-invalid' : ''; ?>"
                                id="floatingPassword" placeholder="********" required>
                            <div id="errorPassLogin" class="text-danger small mt-1" style="display: <?php echo $errorPassServidor ? 'block' : 'none'; ?>;">
                                <?php echo $errorPassServidor ? 'La contraseña ingresada no coincide con el correo registrado.' : ''; ?>
                            </div>
                        </div>

                        <div class="text-end mb-3">
                            <a href="/RUPE2/index.php?c=recuperar&a=Inicio" style="color: #0F4264;">¿Olvidaste tu contraseña?</a>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <button type="submit" class="btn w-100 py-2 fw-bold text-dark shadow-sm" style="background-color: #75B0D7;">Ingresar</button>
                            </div>
                            <div class="col-6">
                                <a href="/RUPE2/index.php?c=registro" class="btn btn-outline-secondary w-100 py-2 fw-bold shadow-sm d-flex align-items-center justify-content-center">Crear cuenta</a>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="/RUPE2/index.php?c=inicio" style="color: #0F4264;">Regresar</a>
                        </div>
                    </div>
                </div>
            </div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const formLogin = document.getElementById("formLogin");
        const correoInput = document.getElementById("correoInput");
        const passInput = document.getElementById("floatingPassword");
        const errCorreo = document.getElementById("errorCorreoLogin");
        const errPass = document.getElementById("errorPassLogin");

        const regexCorreo = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        const regexContrasenaSegura = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,}$/;

        function marcarError(input, divError, mensaje) {
            if (input) input.classList.add("is-invalid");
            if (divError) {
                divError.textContent = mensaje;
                divError.style.display = "block";
            }
            return false;
        }

        function limpiarError(input, divError) {
            if (input) input.classList.remove("is-invalid");
            if (divError) {
                divError.textContent = "";
                divError.style.display = "none";
            }
            return true;
        }

        function validarCorreo(mostrarVacio = false) {
            const val = correoInput.value.trim();
            if (val === "") {
                return mostrarVacio ?
                    marcarError(correoInput, errCorreo, "Ingresa tu correo electrónico.") :
                    limpiarError(correoInput, errCorreo);
            }
            if (!regexCorreo.test(val)) {
                return marcarError(correoInput, errCorreo, "Ingresa un correo electrónico válido (ej. usuario@dominio.com).");
            }
            return limpiarError(correoInput, errCorreo);
        }

        function validarContrasena(mostrarVacio = false) {
            const val = passInput.value;
            if (val === "") {
                return mostrarVacio ?
                    marcarError(passInput, errPass, "Ingresa tu contraseña.") :
                    limpiarError(passInput, errPass);
            }
            if (/\s/.test(val) || !regexContrasenaSegura.test(val)) {
                return marcarError(passInput, errPass, "Contraseña incorrecta o incompleta.");
            }
            return limpiarError(passInput, errPass);
        }


        correoInput.addEventListener("input", () => validarCorreo(false));
        correoInput.addEventListener("blur", () => {
            correoInput.value = correoInput.value.trim().toLowerCase();
            validarCorreo(true);
        });

        passInput.addEventListener("input", () => validarContrasena(false));
        passInput.addEventListener("blur", () => validarContrasena(true));

        formLogin.addEventListener("submit", function(e) {
            const okCorreo = validarCorreo(true);
            const okPass = validarContrasena(true);

            if (!okCorreo || !okPass) {
                e.preventDefault();
                const primerInvalido = formLogin.querySelector(".is-invalid");
                if (primerInvalido) primerInvalido.focus();
            }
        });
    });
</script>