<?php
/* Smarty version 5.5.1, created on 2025-10-10 19:57:04
  from 'file:index.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.5.1',
  'unifunc' => 'content_68e948f0432ff7_32794124',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '38a16acbb985c45dce774d91a26026855fa56ffe' => 
    array (
      0 => 'index.tpl',
      1 => 1760119020,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:menu.html' => 1,
    'file:footer.html' => 1,
  ),
))) {
function content_68e948f0432ff7_32794124 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/opt/lampp/htdocs/DIARIO/templates';
?><!DOCTYPE html>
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
  <?php $_smarty_tpl->renderSubTemplate("file:menu.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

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
      <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('noticias'), 'noticia');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('noticia')->value) {
$foreach0DoElse = false;
?>
        <div class="col-md-8 mb-4">
          <div class="card h-100">
            <?php if ($_smarty_tpl->getValue('noticia')['imagen']) {?>
              <img src="<?php echo $_smarty_tpl->getValue('noticia')['imagen'];?>
" class="card-img-top noticia-img" alt="Imagen de la noticia" onerror="this.style.display='none';">
            <?php }?>
            <div class="card-body">
              <h5 class="card-title"><?php echo $_smarty_tpl->getValue('noticia')['titulo'];?>
</h5>
              <p class="card-text"><?php echo $_smarty_tpl->getValue('noticia')['resumen'];?>
</p>
              <a href="/DIARIO/noticia?id=<?php echo $_smarty_tpl->getValue('noticia')['id'];?>
" class="btn btn-outline-primary btn-sm">Leer más</a>
            </div>
          </div>
        </div>
      <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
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
  <?php $_smarty_tpl->renderSubTemplate("file:footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

  <!-- Bootstrap JS -->
  <?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"><?php echo '</script'; ?>
>
</body>
</html>
<?php }
}
