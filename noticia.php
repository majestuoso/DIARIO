<?php


require_once('db.php');
$id = $_GET['id'] ?? null;

$noticia = null;
foreach ($db as $item) {
  if ($item['id'] == $id) {
    $noticia = $item;
    break;
  }
}

include('templates/header.html');
include('templates/header.php');


if ($noticia):
?>
  <main class="container mt-5">
    <div class="card">
      <img src="<?= $noticia['imagen'] ?>" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title"><?= $noticia['titulo'] ?></h5>
        <p class="card-text"><?= $noticia['contenido'] ?></p>
        <a href="index.php" class="btn btn-secondary">Volver</a>
      </div>
    </div>
  </main>
<?php
else:
  echo "<main class='container mt-5'><p>Noticia no encontrada.</p></main>";
endif;

include('templates/footer.html');
?>
