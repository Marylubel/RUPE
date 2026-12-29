 <div class="container my-2">
     <div class="card shadow-lg p-2 mx-auto" style="max-width: 900px;">
         <h1 class="text-center mb-0 fw-bold" style="color: #0F4264;">RUPE</h1>
         <h3 class="h6 text-muted mb-3 text-center">Registro de Usuarios</h3>

         <form id="formRegistro" action="/RUPE2/index.php?c=registro&a=RegistrarUsuario" method="POST" novalidate>
             <div class="row g-3 align-items-center">
                 <div class="col-md-4 text-center d-flex align-items-center justify-content-center">
                     <img src="/RUPE2/assets/imagenes/collageperros.jpg"
                         onerror="this.onerror=null; this.src='/RUPE2/assets/fotos/Mascota.jpg';"
                         alt="Collage Perros"
                         class="img-fluid rounded shadow-sm w-100"
                         style="object-fit: cover; max-height: 390px;">
                 </div>
                 <div class="col-md-8">
                     <div class="mb-2">
                         <label for="correo" class="form-label fw-semibold small mb-1">Correo Electrónico</label>
                         <input type="email" id="correo" name="correo" class="form-control form-control-sm" placeholder="ejemplo@correo.com" required>
                         <div id="error-correo" class="text-danger small mt-1" style="display: none; font-size: 0.7rem;"></div>
                     </div>
                     <div class="row g-2 mb-2">
                         <div class="col-sm-6">
                             <label for="contrasena" class="form-label fw-semibold small mb-1">Contraseña</label>
                             <input type="password" id="contrasena" name="contrasena" class="form-control form-control-sm" placeholder="********" required>
                             <small class="text-muted d-block mt-1" style="font-size:0.70rem; line-height: 1.2;">Mínimo 8 caracteres: debe incluir mínimo una letra mayúscula, un número y un símbolo (ej. @, #, $, %, &amp;).</small>
                             <div id="error-contrasena" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                         </div>
                         <div class="col-sm-6">
                             <label for="confirmar_contrasena" class="form-label fw-semibold small mb-1">Confirmar Contraseña</label>
                             <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" class="form-control form-control-sm" placeholder="********" required>
                             <div id="error-confirmar" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                         </div>
                     </div>
                     <div class="mb-2">
                         <label for="seleccionrol" class="form-label fw-semibold small mb-1">Rol de Usuario</label>
                         <select id="seleccionrol" name="rol" class="form-select form-select-sm" required>
                             <option value="" selected disabled>Seleccione un rol...</option>
                             <option value="administrador">Administrador</option>
                             <option value="usuario">Usuario</option>
                         </select>
                         <div id="error-rol" class="text-danger small mt-1" style="display: none; font-size: 0.78rem;"></div>
                     </div>

                     <!-- mostrar el campo de contraseña de administrador si se selecciona el rol de administrador-->
                     <input type="hidden" name="contrasena_admin" id="contrasena_admin">


                     <!-- Contenedor para mostrar mensajes de error dinámicos -->
                     <div id="msgError" class="alert alert-danger py-2 px-2 small my-1" style="display:none;">
                     </div>
                     <!-- Captcha: simular en localhost y real en hosting -->
                     <?php
                        $esLocalhost = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'], true)
                            || strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost:') === 0;
                        ?>
                     <div class="mb-2 d-flex flex-column align-items-center">
                         <?php if ($esLocalhost): ?>
                             <div class="border rounded bg-light px-3 py-1 d-flex align-items-center justify-content-between shadow-sm" style="width: 304px; height: 74px;">
                                 <div class="form-check d-flex align-items-center gap-2 mb-0">
                                     <input class="form-check-input border-secondary" type="checkbox" id="checkRobotRegistro"
                                         style="width: 20px; height: 20px; cursor: pointer;"
                                         onchange="document.getElementById('tokenCaptchaRegistro').value = this.checked ? 'TOKEN_LOCAL_DE_PRUEBAS' : '';">
                                     <label class="form-check-label fw-semibold text-dark small ms-1" for="checkRobotRegistro" style="cursor: pointer;">
                                         No soy un robot
                                     </label>
                                 </div>
                                 <div class="text-center text-muted" style="font-size: 0.62rem; line-height: 1.1;">
                                     <i class="bi bi-shield-check fs-5 text-primary d-block"></i>
                                     reCAPTCHA<br>Seguridad RUPE
                                 </div>
                             </div>
                             <input type="hidden" id="tokenCaptchaRegistro" name="g-recaptcha-response" value="">
                         <?php else: ?>
                             <script src="https://google.com" async defer></script>
                             <div class="g-recaptcha" data-sitekey="6LdFjk8uAAAAAN9yCjl7hs7ujv0fDJs_E8kuUo1D"></div>
                         <?php endif; ?>
                         <div id="error-captcha" class="text-danger small mt-1" style="display: none;"></div>
                     </div>

                     <div class="row g-2 mt-1">
                         <div class="col-6">
                             <button type="submit" class="btn btn-sm w-100 py-2 fw-bold text-dark shadow-sm" style="background-color: #75B0D7;">Registrar Usuario</button>
                         </div>
                         <div class="col-6">
                             <a href="/RUPE2/index.php?c=inicio" class="btn btn-outline-secondary btn-sm w-100 py-2 fw-bold shadow-sm d-flex align-items-center justify-content-center">Regresar</a>
                         </div>
                     </div>
                 </div>
             </div>
         </form>
     </div>
 </div>
 <!-- Ventana para autorización del responsable cuando es administrador quien crea su cuenta -->
 <div class="modal fade" id="modalAdmin" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-sm">
         <div class="modal-content border-0 shadow">
             <div class="modal-header py-2 text-white" style="background-color: #387BA7 !important;">
                 <h6 class="modal-title fw-bold mb-0"><i class="bi bi-shield-lock me-2"></i>Autorización Requerida</h6>
                 <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
             </div>
             <div class="modal-body py-3 px-3">
                 <p class="small mb-2 text-dark text-center">
                     Para registrar una cuenta de <strong>Administrador</strong>, ingresa la clave de autorización del responsable:
                 </p>
                 <input type="password" id="tokenAdminInput" class="form-control form-control-sm text-center" placeholder="Clave de autorización">
                 <div id="errorModal" class="text-danger small mt-1 text-center" style="display:none; font-size: 0.78rem;">
                     Por favor, ingresa la clave de autorización.
                 </div>
             </div>
             <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                 <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                 <button type="button" id="btnConfirmarAdmin" class="btn btn-sm fw-bold px-3 text-dark" style="background-color: #75B0D7;">Confirmar</button>
             </div>
         </div>
     </div>
 </div>
 <script src="https://www.google.com/recaptcha/api.js" async defer></script>


 <script>
     document.addEventListener("DOMContentLoaded", function() {
         const form = document.getElementById("formRegistro");
         const correoInput = document.getElementById("correo");
         const passInput = document.getElementById("contrasena");
         const confirmInput = document.getElementById("confirmar_contrasena");
         const selectRol = document.getElementById("seleccionrol");
         const contrasenaAdminOculta = document.getElementById("contrasena_admin");

         const errCorreo = document.getElementById("error-correo");
         const errPass = document.getElementById("error-contrasena");
         const errConfirm = document.getElementById("error-confirmar");
         const errRol = document.getElementById("error-rol");
         const errCaptcha = document.getElementById("error-captcha");

         const modalElement = document.getElementById("modalAdmin");
         const btnConfirmarAdmin = document.getElementById("btnConfirmarAdmin");
         const tokenAdminInput = document.getElementById("tokenAdminInput");
         const errorModal = document.getElementById("errorModal");
         const checkRobot = document.getElementById("checkRobotRegistro");
         const tokenCaptcha = document.getElementById("tokenCaptchaRegistro");
         let bypassModal = false;

         const regexCorreoEstricto = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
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
             if (!regexCorreoEstricto.test(val)) {
                 return marcarError(correoInput, errCorreo, "Ingresa un correo electrónico válido (ej. usuario@dominio.com).");
             }
             return limpiarError(correoInput, errCorreo);
         }

         function validarContrasena(mostrarVacio = false) {
             const val = passInput.value;
             if (val === "") {
                 return mostrarVacio ?
                     marcarError(passInput, errPass, "Ingresa una contraseña.") :
                     limpiarError(passInput, errPass);
             }
             if (/\s/.test(val)) {
                 return marcarError(passInput, errPass, "La contraseña no debe contener espacios.");
             }
             if (!regexContrasenaSegura.test(val)) {
                 return marcarError(passInput, errPass, "Debe tener mínimo 8 caracteres e incluir al menos una mayúscula, una minúscula, un número y un símbolo (ej. @, #, $, %, &).");
             }
             return limpiarError(passInput, errPass);
         }

         function validarConfirmacion(mostrarVacio = false) {
             const val = confirmInput.value;
             if (val === "") {
                 return mostrarVacio ?
                     marcarError(confirmInput, errConfirm, "Confirma tu contraseña.") :
                     limpiarError(confirmInput, errConfirm);
             }
             if (val !== passInput.value) {
                 return marcarError(confirmInput, errConfirm, "Las contraseñas no coinciden.");
             }
             return limpiarError(confirmInput, errConfirm);
         }

         function validarRol(mostrarVacio = false) {
             if (!selectRol.value) {
                 return mostrarVacio ?
                     marcarError(selectRol, errRol, "Selecciona un rol de usuario.") :
                     limpiarError(selectRol, errRol);
             }
             return limpiarError(selectRol, errRol);
         }

         function sincronizarCaptcha() {
             if (checkRobot && tokenCaptcha) {
                 tokenCaptcha.value = checkRobot.checked ? "TOKEN_LOCAL_DE_PRUEBAS" : "";
             }
         }

         correoInput.addEventListener("input", () => validarCorreo(false));
         correoInput.addEventListener("blur", () => {
             correoInput.value = correoInput.value.trim().toLowerCase();
             validarCorreo(true);
         });

         passInput.addEventListener("input", () => {
             validarContrasena(false);
             if (confirmInput.value !== "") validarConfirmacion(false);
         });
         passInput.addEventListener("blur", () => validarContrasena(true));

         confirmInput.addEventListener("input", () => validarConfirmacion(false));
         confirmInput.addEventListener("blur", () => validarConfirmacion(true));

         selectRol.addEventListener("change", () => validarRol(true));

         if (checkRobot) {
             checkRobot.addEventListener("change", () => {
                 sincronizarCaptcha();
                 if (checkRobot.checked && errCaptcha) errCaptcha.style.display = "none";
             });
         }

         form.addEventListener("submit", function(e) {
                 if (bypassModal) return;
                 sincronizarCaptcha();

                 const okCorreo = validarCorreo(true);
                 const okPass = validarContrasena(true);
                 const okConfirm = validarConfirmacion(true);
                 const okRol = validarRol(true);

                 let okCaptcha = true;
                 if (checkRobot) {
                    if (!checkRobot.checked) {
                     okCaptcha = false;
                     if (errCaptcha) {
                         errCaptcha.textContent = "Por favor, marca la casilla 'No soy un robot'.";
                         errCaptcha.style.display = "block";
                     }
                 }
             } else if (typeof grecaptcha !== "undefined" && !grecaptcha.getResponse()) {
                 okCaptcha = false;
                 if (errCaptcha) {
                     errCaptcha.textContent = "Favor de marcar la casilla 'No soy un robot'.";
                 }
             }

             if (!okCorreo || !okPass || !okConfirm || !okRol || !okCaptcha) {
                 e.preventDefault();
                 const primerInvalido = form.querySelector(".is-invalid");
                 if (primerInvalido) primerInvalido.focus();
                 return;
             }

             if (selectRol.value === "administrador") {
                 e.preventDefault();
                 tokenAdminInput.value = "";
                 tokenAdminInput.classList.remove("is-invalid");
                 if (errorModal) errorModal.style.display = "none";
                 new bootstrap.Modal(modalElement).show();
             }
         });

     if (btnConfirmarAdmin) {
         btnConfirmarAdmin.addEventListener("click", function() {
             if (tokenAdminInput.value.trim() === "") {
                 tokenAdminInput.classList.add("is-invalid");
                 if (errorModal) errorModal.style.display = "block";
                 tokenAdminInput.focus();
             } else {
                 sincronizarCaptcha();
                 contrasenaAdminOculta.value = tokenAdminInput.value.trim();
                 bypassModal = true;
                 form.submit();
             }
         });
     }
     });
 </script>