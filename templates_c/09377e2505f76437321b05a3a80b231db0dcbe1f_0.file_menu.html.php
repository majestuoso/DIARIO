<?php
/* Smarty version 5.5.1, created on 2025-10-10 19:47:39
  from 'file:menu.html' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.5.1',
  'unifunc' => 'content_68e946bb646728_10840272',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '09377e2505f76437321b05a3a80b231db0dcbe1f' => 
    array (
      0 => 'menu.html',
      1 => 1760118451,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_68e946bb646728_10840272 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/opt/lampp/htdocs/DIARIO/templates';
?><!-- menu.html -->
<nav class="navbar navbar-expand-lg bg-light">
  <div class="container-fluid">

    <!-- Logo + texto -->
    <a class="navbar-brand d-flex align-items-center" href="/DIARIO/index.php?action=home">
      <img src="/DIARIO/assets/pre-easyreporter.png" alt="Logo Diario Digital" class="logo-diario">
      Diario Digital
    </a>

    <!-- Botón para menú colapsable en móviles -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menú de navegación -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="/DIARIO/index.php?action=home">Noticias</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/DIARIO/index.php?action=nosotros">Nosotros</a>
        </li>
      </ul>
    </div>

  </div>
</nav>
<?php }
}
