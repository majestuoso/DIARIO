<?php
/* Smarty version 5.5.1, created on 2025-10-10 17:14:47
  from 'file:index.html' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.5.1',
  'unifunc' => 'content_68e922e7a9b466_81073088',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8f02ffb636b8a57a28ad118ac26d771ac55295f6' => 
    array (
      0 => 'index.html',
      1 => 1760109282,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:header.html' => 1,
    'file:footer.html' => 1,
  ),
))) {
function content_68e922e7a9b466_81073088 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/opt/lampp/htdocs/DIARIO/templates';
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Diario Digital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <?php $_smarty_tpl->renderSubTemplate("file:header.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

  <main class="container mt-5">
    <!-- Últimas Noticias -->
    <section class="mb-5 text-center">
      <h2 class="h4 mb-4">Últimas Noticias</h2>
    </section>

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
" class="card-img-top" alt="Imagen de la noticia" style="max-height: 400px; object-fit: cover;" onerror="this.style.display='none';">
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

    <!-- Publicidad -->
    <section class="promo-video-container position-relative mb-5">
      <video autoplay muted loop playsinline class="promo-video-bg w-75 mx-auto" style="max-height: 280px; object-fit: cover;">
        <source src="assets/monaco2025.mp4" type="video/mp4">
        Tu navegador no soporta video HTML5.
      </video>

      <div class="promo-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center bg-dark bg-opacity-50">
        <h4 class="mb-3 text-white">🔥 Promo F1</h4>
        <p class="text-white">Viví la velocidad con descuentos exclusivos.</p>
        <a href="https://f1.com" class="btn btn-danger">Ir al sitio</a>
      </div>
    </section>
  </main>

  <?php $_smarty_tpl->renderSubTemplate("file:footer.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

  <?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"><?php echo '</script'; ?>
>
</body>
</html>
<?php }
}
