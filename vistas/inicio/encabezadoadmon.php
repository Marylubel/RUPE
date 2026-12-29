<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Perfil</title>    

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
    
    <!-- Custom styles for this template -->
    <link href="/RUPE2/assets/css/headers.css" rel="stylesheet">
    <link rel="stylesheet" href="/RUPE2/assets/bootstrap-icons/bootstrap-icons.min.css">

  </head>
  <body>
    
<main>
  <h1 class="visually-hidden">RUPE</h1>

  <div class="w-100 fixed-top shadow-sm" style="background-color: #387BA7;">
    <header class="d-flex flex-wrap justify-content-center py-2 mb-2 border-bottom">
      <a href="/RUPE2/index.php?c=perfiladministrador&a=Inicio" class="d-flex align-items-center mb-2 mb-md-0 me-md-auto text-dark text-decoration-none">        
        <span class="fs-1 ms-3 display-5 fw-bold text-white">RUPE</span>
      </a>

      <ul class="nav nav-pills">        
        <li class="nav-item"><a href="/RUPE2/index.php?c=perfiladministrador&a=Inicio" class="nav-link text-white" style="font-size: 1.5rem;">Perfil</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-white" style="font-size: 1.5rem;">Catálogo Mascotas</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-white" style="font-size: 1.5rem;">Control Usuarios</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-white" style="font-size: 1.5rem;">Auditoría</a></li>
        <li class="nav-item"><a href="/index.php?c=cerrarsesion&a=Inicio" class="nav-link text-white" 
        onclick="return confirm('¿Seguro de cerrar sesión?');" style="font-size: 1.5rem;">Cerrar Sesión</a></li>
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