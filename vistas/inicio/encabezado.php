<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <title>RUPE</title>  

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
  </style>

</head>

<body>

  <header class="w-100 m-0 p-0">
    <div class="collapse w-100" style="background-color: #387BA7;" id="navbarHeader">
      <div class="container-fluid px-4 py-3">
        <div class="row">
          <div class="col-sm-8 col-md-7">
            <h1 class="text-white fw-bold mb-1">RUPE</h1>

          </div>
          <div class="col-sm-4 offset-md-1 py-1">
            <ul class="list-unstyled">
              <li><a href="/RUPE2/index.php?c=registro" class="text-white">Registrar usuario</a></li>
              <li><a href="/RUPE2/index.php?c=iniciarsesion" class="text-white">Iniciar sesión</a></li>
              <li><a href="/RUPE2/index.php?c=localizacion&a=muro" class="text-white">Mascotas Localizadas</a></li>
              <li><a href="/RUPE2/index.php?c=reporteinvitado&a=Inicio" class="text-white">Reporte de extravío</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="navbar navbar-dark shadow-sm" style="background-color: #387BA7;">
      <div class="container-fluid">
        <a href="/RUPE2/index.php" class="navbar-brand d-flex align-items-center">
          <strong class="fs-6 text-white">RUPE: Te facilita levantar reporte de extravío, dar seguimiento y reencontrarte con tu mascota de forma segura.</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHeader" aria-controls="navbarHeader" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
    </div>
  </header>
  <script>
    // Si el usuario presiona "Atrás" después de cerrar sesión, obliga al navegador a recargar desde el servidor
    window.addEventListener('pageshow', function(event) {
      if (event.persisted || (window.performance && window.performance.getEntriesByType('navigation')[0]?.type === 'back_forward')) {
        window.location.reload();
      }
    });
  </script>