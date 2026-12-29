    
<style>
  .fondo-perro {
    background-image: url('/RUPE2/assets/imagenes/perro1.jpg'); 
    background-size: cover;      /* La imagen cubre toda la sección */
    background-position: center;   /* Centrar imagen */
    background-repeat: no-repeat;  /* Evita que se duplique la imagen */
  }     
</style>

<main>
<!-- Sección con nombre del sistema Web con boton de ingreso y registro de usuario --> 
<section class="py-5 text-center container-fluid fondo-perro text-white shadow-sm">
    <div class="row py-lg-5">
      <div class="col-lg-6 col-md-8 mx-auto">
        <h1 class="display-1 fw-bold text-shadow">RUPE</h1>
        <p class="lead text-white fw-bold fs-4">REGISTRO ÚNICO DE PERROS EXTRAVIADOS</p>
        <p class="mt-4">
          <a href="/RUPE2/index.php?c=iniciarsesion" class="btn btn-lg px-4 me-2 fw-bold shadow" style="background-color: #75B0D7;">Iniciar Sesión</a>
          <a href="/RUPE2/index.php?c=registro" class="btn btn-lg px-4 me-2 fw-bold shadow" style="background-color: #75B0D7;">Registrarse</a>
        </p>
      </div>
    </div>
  </section>
  <!-- Bienvienida, presentación y finalidad de RUPE -->
  <section class="py-1 bg-white border-bottom">
    <div class="container text-center">
      <div class="col-lg-9 mx-auto">
        <h1 class="fw-bold mb-2" style="color: #0f4264;">Bienvenido a RUPE</h1>
        <p class="mb-0 text-muted" style="font-size: 1.25rem;">
          Una plataforma diseñada para registrar a tus mascotas, generar carteles de búsqueda con <strong>código QR seguro</strong> 
          (protegiendo tus datos personales) y conectar de forma inmediata a quienes encuentran un perrito con su familia.
        </p>
      </div>
    </div>
  </section>

  <!-- Sección con dos tarjetas que incluyen información del sistema -->
  <div class="album py-2 bg-light">
    <div class="container">
      <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">

        <!-- Tarjeta con información del funcionamiento del sistema en caso de perder una mascota -->
        <div class="col">
          <div class="card shadow-sm h-100 border-0">
            <img src="/RUPE2/assets/imagenes/Sebusca.jpg" class="card-img-top mx-auto mt-3 rounded px-3" alt="Mascota extraviada" style="height: 225px; object-fit: cover; width: 100%;">
            <div class="card-body d-flex flex-column justify-content-between p-4">
              <div>
                <p class="text-center fw-bold fs-5 mb-3" style="color: #0f4264;">¿Se extravió tu mascota?</p>    
                <p class="card-text text-muted" style="text-align: justify; line-height: 1.6;">
                  Crea una cuenta en <strong>RUPE</strong> y levanta el reporte de extravío de tu mascota y obten una ficha de búsqueda
                  con <strong>código QR</strong> y no se muestran tus datos personales<br>
                  También puedes probar la aplicación sin crear una cuenta. Ingresa con el botón <strong>"Levantar reporte de extravío Ciudadano"</strong>
                </p>
              </div>
              <div class="mt-4 d-flex gap-2">
                <a href="/RUPE2/index.php?c=reporteinvitado&a=Inicio" 
                   class="btn flex-fill fw-bold py-2 shadow-sm text-white d-flex align-items-center justify-content-center" 
                   style="background-color: #f72020; font-size: 0.9rem;">
                  Levantar Reporte Ciudadano
                </a>
                <button type="button" 
                        class="btn flex-fill fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center" 
                        style="background-color: #75b0d7; color: #0f4264; font-size: 0.9rem;"
                        data-bs-toggle="modal" 
                        data-bs-target="#modalBuscarCartelInvitado">
                  Ver Cartel por Folio
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Tarjeta con información de que hacer en caso de querer encontrar una mascota -->
        <div class="col">
          <div class="card shadow-sm h-100 border-0">            
            <img src="/RUPE2/assets/imagenes/localizados.jpg" class="card-img-top mx-auto mt-3 rounded px-3" alt="Mascota localizada" style="height: 225px; object-fit: cover; width: 100%;">
            <div class="card-body d-flex flex-column justify-content-between p-4">
              <div>
                <p class="text-center fw-bold fs-5 mb-3" style="color: #0f4264;">¿Quieres saber si alguien ha visto a tu mascota?</p>    
                <p class="card-text text-muted" style="text-align: justify; line-height: 1.6;">
                  Entra al catálogo de mascotas resguardadas, en caso de encontrarla puedes levantar el reporte de extravío y obtener el folio de búsqueda.<br> 
                  Con el folio obtienes más detalles de la mascota en resguardo.<br>
                  Ingresa con el botón <strong>"Registro de Localizadas"</strong>
                </p>
              </div>
              <a href="/RUPE2/index.php?c=localizacion&a=muro" class="btn w-100 fw-bold py-2 shadow-sm text-white" style="background-color:  #387BA7;">Registro de Localizadas</a>
            </div>
          </div>
        </div>   
      </div> 
    </div> 
  </div> 
  <!-- Modal para ingresar el folio y abrir su cartel -->
<div class="modal fade" id="modalBuscarCartelInvitado" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2 text-white" style="background-color: #0f4264;">
                <h6 class="modal-title fw-bold mb-0">Recuperar Cartel QR</h6>
                <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="/RUPE2/index.php" method="GET">
                <div class="modal-body p-3">
                    <input type="hidden" name="c" value="reporteinvitado">
                    <input type="hidden" name="a" value="buscarCartel">
                    <label for="folio_buscar_cartel" class="form-label small fw-semibold">Ingresa tu folio RUPE:</label>
                    <input type="text" class="form-control text-uppercase" id="folio_buscar_cartel" name="folio" placeholder="Ej. RUPE-0001 o 1" required>
                    <div class="form-text small">Te llevará directo a la vista previa y descarga en PDF de tu cartel.</div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-3 justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">Ver mi cartel</button>
                </div>
            </form>
        </div>
    </div>
</div>
</main>

