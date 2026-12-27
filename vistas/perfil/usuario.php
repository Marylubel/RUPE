<title>Perfil Usuario</title>

<link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/checkout/">

<link href="RUPE/assets/css/bootstrap.min.css" rel="stylesheet">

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

<main>
    <section class="py-5">
        <div class="py-5">
            <div class="p-2 mb-2 rounded-3" style="background-color: #c0cad1;">
                <div class="container-fluid">
                    <h5 class="display-8 fw-bold">PERFIL USUARIO</h5>
                </div>
            </div>

            <div class="row align-items-md-stretch">
                <div class="col-md-6">
                    <div class="h-100 p-3 bg-light border rounded-3">
                        <!-- una fila interna para dividir la tarjeta -->
                        <div class="row align-items-center h-100">
                            <!-- Imagen -->
                            <div class="col-sm-4 text-center mb-3 mb-sm-0">
                                <img src="<?= htmlspecialchars(
                                                $_SESSION['usuario_foto']
                                                    ?? '/RUPE/assets/fotos/avatar-de-perfil.png'
                                            ); ?>"
                                    alt="Foto de perfil"
                                    class="img-fluid rounded-circle border shadow-sm"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                            <!-- Información -->
                            <div class="col-sm-8">
                                <h3>Registrar sus Datos personales</h3>
                                <?php
                                $nombreCompleto = trim(
                                    ($perfil->nombre_usuario ?? '') . ' ' .  ($perfil->ap_paterno ?? '') . ' ' .
                                        ($perfil->ap_materno ?? '')
                                );
                                ?>
                                <p class="fw-bold" style="color: #24668f;">
                                    <?= htmlspecialchars(
                                        $nombreCompleto !== '' ? $nombreCompleto :
                                            $_SESSION['usuario_nombre']
                                            ?? 'Usuario'
                                    ); ?></p>
                                <div class="d-grid gap-2 d-md-block">
                                    <a href="/RUPE/controladores/usuarios/personalusu.php?accion=editar" class="btn btn-outline-secondary btn-sm mb-1">Ver/Editar datos personales</a>
                                    <a href="#" data-url="/RUPE/controladores/usuarios/personalusu.php?accion=eliminar" id="btn-eliminar-perfil"
                                        class="btn btn-outline-danger btn-sm mb-1">Borrar datos personales</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="h-100 p-3 bg-light border rounded-3">
                        <!-- Fila interna para organizar -->
                        <div class="row align-items-center h-100">
                            <!-- Imagen de la Mascota -->
                            <div class="col-sm-4 text-center mb-3 mb-sm-0">
                                <img src="/RUPE/assets/fotos/Mascota.jpg"
                                    alt="Perfil Mascota"
                                    class="img-fluid rounded-circle border shadow-sm"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                            <!-- Información -->
                            <div class="col-sm-8">
                                <h4>Registrar los datos de su Mascota</h4>
                                <div style="color: #24668f;">
                                    <a>En este módulo registren y actualicen los datos de sus mascotas </a>
                                </div>
                                <p class="text-muted"></p>
                                <div class="d-grid gap-2 d-md-block">
                                    <a href="/RUPE/controladores/usuarios/mascotausu.php?accion=guardar" class="btn btn-outline-secondary btn-sm mb-1">Registro de Mascotas</a>
                                    <a href="/RUPE/controladores/usuarios/mascotausu.php?accion=listar" class="btn btn-outline-secondary btn-sm mb-1">Ver Registros de Mascotas</a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 mb-1 rounded-3" style="background-color: #c0cad1;">
                    <div class="container-fluid">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="h-100 p-3 bg-light border rounded-3">
                        <!-- Fila interna para organizar  -->
                        <div class="row align-items-center h-100">
                            <!-- Imagen/Icono de Reportes -->
                            <div class="col-sm-4 text-center mb-3 mb-sm-0">
                                <img src="/RUPE/assets/imagenes/perro2.jpg"
                                    alt="Icono Reporte"
                                    class="img-fluid rounded-circle border shadow-sm"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                            <!-- Información -->
                            <div class="col-sm-8">
                                <h3>Levantar Reporte de Extravío</h3>
                                <div style="color: #24668f;">
                                    <a>En este módulo levanten reporte de extravío de su mascota y den seguimiento</a>
                                </div>
                                <p class="text-muted"></p>
                                <div class="d-grid gap-2 d-md-block">
                                    <a href="/RUPE/controladores/usuarios/reportesusu.php?accion=guardar" class="btn btn-outline-secondary btn-sm mb-1">Levantar Reporte Extravío</a>
                                    <a href="/RUPE/controladores/usuarios/reportesusu.php?accion=listar" class="btn btn-outline-secondary btn-sm mb-1">Seguimiento Reporte Extravío</a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="h-100 p-3 bg-light border rounded-3">
                        <!-- Fila interna para organizar -->
                        <div class="row align-items-center h-100">
                            <!-- Imagen/Icono del Catálogo -->
                            <div class="col-sm-4 text-center mb-3 mb-sm-0">
                                <img src="/RUPE/assets/imagenes/localizado1.webp"
                                    alt="Icono Catálogo"
                                    class="img-fluid rounded-circle border shadow-sm"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                            </div>
                            <!-- Información -->
                            <div class="col-sm-8">
                                <h2>Seguridad y acceso</h2>
                                <div class="d-grid gap-2 d-md-block">
                                    <a href="/RUPE/controladores/usuarios/cuentasusu.php" class="btn btn-outline-secondary btn-sm mb-1">
                                        Cambiar contraseña
                                    </a>

                                    <a href="/RUPE/controladores/usuarios/cuentasusu.php?accion=eliminar"
                                        class="btn btn-outline-danger btn-sm fw-bold"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminarCuenta">                                        
                                        Eliminar cuenta
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</main>
<!-- Modal Compacto de Confirmación para Eliminar Datos -->
<div class="modal fade" id="modalEliminarPerfil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2 text-white bg-danger">
                <h6 class="modal-title fw-bold mb-0">Confirmar eliminación</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center py-3 px-3">
                <p class="fs-6 mb-0 text-dark">
                    ¿Estás seguro de que deseas eliminar sus datos personales? Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-3 gap-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarEliminarPerfil" class="btn btn-danger btn-sm px-3 fw-bold">
                    Sí, eliminar
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    let urlEliminarPerfil = '';

    document.addEventListener('click', function(e) {
        // 1. Al dar clic en el botón principal "Eliminar"
        const enlace = e.target.closest('#btn-eliminar-perfil');
        if (enlace) {
            e.preventDefault();
            urlEliminarPerfil = enlace.getAttribute('data-url') || enlace.getAttribute('href');

            const btnConfirmar = document.getElementById('btnConfirmarEliminarPerfil');
            const modalEl = document.getElementById('modalEliminarPerfil');

            if (btnConfirmar && urlEliminarPerfil && urlEliminarPerfil !== '#') {
                btnConfirmar.href = urlEliminarPerfil;
            }
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
            return;
        }

        // 2. Al dar clic en "Sí, eliminar" dentro del modal
        const btnSi = e.target.closest('#btnConfirmarEliminarPerfil');
        if (btnSi && urlEliminarPerfil && urlEliminarPerfil !== '#') {
            e.preventDefault();
            window.location.href = urlEliminarPerfil;
        }
    });
</script>