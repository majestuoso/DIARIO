<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Diario Digital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Tu archivo de estilos personalizado -->
  <link href="/DIARIO/style.css" rel="stylesheet">
</head>
<body>

  <!-- Menú modular -->
  {include file="menu.html"}

  <!-- Título principal -->
  <h1 class="titulo-diario text-center mt-4">Diario Digital</h1>

  <main class="container mt-5">

    <!-- Sección de Últimas Noticias -->
    <section class="mb-5 text-center">
      <h2 class="h4 mb-4">Últimas Noticias</h2>

      <!-- Imagen extendida debajo del título -->
      <img src="/DIARIO/assets/istockphoto-1290904409-1024x1024.jpg" alt="Imagen de portada" class="portada-banner mb-5">
    </section>

    <!-- Tarjetas de noticias -->
    <section class="row justify-content-center">
      {foreach from=$noticias item=noticia}
        <div class="col-md-8 mb-4">
          <div class="card h-100">
            {if $noticia.imagen}
              <img src="{$noticia.imagen}" class="card-img-top noticia-img" alt="Imagen de la noticia" onerror="this.style.display='none';">
            {/if}
            <div class="card-body">
              <h5 class="card-title">{$noticia.titulo}</h5>
              <p class="card-text">{$noticia.resumen}</p>
              <a href="/DIARIO/noticia?id={$noticia.id}" class="btn btn-outline-primary btn-sm">Leer más</a>
            </div>
          </div>
        </div>
      {/foreach}
    </section>

    <!-- Video promocional -->
    <section class="promo-video-container mb-5">
      <video autoplay muted loop playsinline class="promo-video-bg">
        <source src="/DIARIO/assets/monaco2025.mp4" type="video/mp4">
        Tu navegador no soporta video HTML5.
      </video>
      <div class="promo-overlay text-center">
        <h4 class="mb-3">🔥 Promo F1</h4>
        <p>Viví la velocidad con descuentos exclusivos.</p>
        <a href="https://f1.com" class="btn btn-danger">Ir al sitio</a>
      </div>
    </section>

  </main>

  <!-- Footer modular -->
  {include file="footer.html"}

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
