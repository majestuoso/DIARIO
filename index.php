<?php include('templates/header.html'); ?>
<?php include('templates/header.php'); ?>

<main class="container-sm mt-5">
  <section class="row">
    <section class="col-8 offset-sm-2" > <!-- desde aca cambio tamaño de foto sacado de boostrap  -->
      <?php
      require_once('db.php');
      foreach ($db as $noticia) {
        echo '<div class="card mb-4 p-3">';
        echo '<img src="' . $noticia['imagen'] . '" class="card-img-top" alt="">';
        echo '<h5 class="card-title">' . $noticia['titulo'] . '</h5>';
        echo '<p class="card-text">' . $noticia['resumen'] . '</p>';
        echo '<div class="text-center mt-4">';
        echo '<a href="noticia.php?id=' . $noticia['id'] . '" class="btn btn-sm btn-outline-primary">Leer más</a>';
        echo '</div>';
        echo '</div>';
      }
      ?>
    </section>
</main>

<?php include('templates/footer.html'); ?>