<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.84.0">
  <title>Perfil Usuario</title> 

  <!-- Bootstrap core CSS -->
  <link href="/RUPE2/assets/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/RUPE2/assets/bootstrap-icons/bootstrap-icons.min.css">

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

    .btn-rupe {
      background-color: #75B0D7;
      color: #0F4264;
      border: 2px solid transparent;
      transition: all 0.25s ease-in-out;
    }

    /* Efecto al pasar el mouse o seleccionarlo con teclado (Tab / Enter) */
    .btn-rupe:hover,
    .btn-rupe:focus {
      background-color: #387BA7;
      color: #ffffff;
      transform: translateY(-3px) scale(1.01); /*scale agranda el tamaño del botón*/
      box-shadow: 0 8px 18px rgba(15, 66, 100, 0.35) !important;
      border-color: #0F4264;
      outline: none;
    }

    /* Efecto al hacer clic */
    .btn-rupe:active {
      transform: translateY(0) scale(0.99);
    }
  </style>

  <!-- Custom styles for this template -->
  <link href="/RUPE2/assets/css/headers.css" rel="stylesheet">
</head>

<body>

  <main>
    <h1 class="visually-hidden ">RUPE</h1>

    <div class="w-100 fixed-top shadow-sm" style="background-color: #387BA7;">
      <header class="d-flex flex-wrap justify-content-center py-2 mb-2 border-bottom">
        <a href="/RUPE2/index.php?c=perfilusuario&a=Inicio" class="d-flex align-items-center mb-2 mb-md-0 me-md-auto text-dark text-decoration-none">
          <span class="fs-1 ms-3 display-5 fw-bold text-white">RUPE</span>
        </a>

        <ul class="nav nav-pills">
          <li class="nav-item"><a href="/RUPE2/index.php?c=perfilusuario&a=Inicio" class="nav-link text-white" style="font-size: 1.5rem;">Perfil</a></li>
          <li class="nav-item"><a href="/RUPE2/controladores/usuarios/reportesusu.php?accion=listar" class="nav-link text-white" style="font-size: 1.5rem;">Reportes</a></li>
          <li class="nav-item"><a href="/RUPE2/index.php?c=localizacion&a=muro" class="nav-link text-white" style="font-size: 1.5rem;">Localizadas</a></li>
          <li class="nav-item">
    <a href="/RUPE2/index.php?c=cerrarsesion&a=Inicio"
       class="nav-link text-white"
       data-bs-toggle="modal"
       data-bs-target="#modalCerrarSesion"
       style="font-size: 1.5rem;">Cerrar Sesión</a>
</li>
        </ul>
        </ul>
      </header>
    </div>
    <script>
    // Si el usuario presiona "Atrás" después de cerrar sesión, obliga al navegador a recargar desde el servidor
    window.addEventListener('pageshow', function (event) {
        if (event.persisted || (window.performance && window.performance.getEntriesByType('navigation')[0]?.type === 'back_forward')) {
            window.location.reload();
        }
    });
</script>