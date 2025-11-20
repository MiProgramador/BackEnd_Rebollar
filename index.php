<?php
include 'includes/db.php';

// Obtener autores únicos
$autores_result = $conn->query("SELECT DISTINCT autor FROM libros ORDER BY autor ASC");
$autores = $autores_result->fetch_all(MYSQLI_ASSOC);

// Filtrar por autor si se seleccionó
$autor_filtrado = isset($_GET['autor']) ? $_GET['autor'] : '';
$sql = "SELECT * FROM libros";
if ($autor_filtrado !== '') {
  $stmt = $conn->prepare("SELECT * FROM libros WHERE autor = ?");
  $stmt->bind_param("s", $autor_filtrado);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $result = $conn->query($sql);
}
$libros = $result->fetch_all(MYSQLI_ASSOC);
$total = count($libros);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Galería de Libros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .carousel-item { padding: 20px 0; }
    .card img { height: 150px; object-fit: cover; }
  </style>
</head>
<body>
<div class="container mt-5">
  <h1 class="text-center mb-4">Galería de Libros</h1>

  <div class="row mb-3">
    <div class="col-md-6 offset-md-3">
      <form method="GET" class="d-flex">
        <select name="autor" class="form-select me-2">
          <option value="">-- Todos los autores --</option>
          <?php foreach ($autores as $a): ?>
            <option value="<?= htmlspecialchars($a['autor']) ?>" <?= $autor_filtrado === $a['autor'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($a['autor']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline-primary">Filtrar</button>
      </form>
    </div>
  </div>

  <div class="text-center mb-3">
    <a href="agregar.php" class="btn btn-primary">Agregar nuevo libro</a>
  </div>

  <?php if ($total > 0): ?>
    <div id="carouselLibros" class="carousel slide" data-bs-ride="carousel" data-bs-interval="8000">
      <div class="carousel-inner">
        <?php
        $chunks = array_chunk($libros, 4);
        foreach ($chunks as $i => $grupo) {
          echo '<div class="carousel-item ' . ($i === 0 ? 'active' : '') . '">';
          echo '<div class="row justify-content-center">';
          foreach ($grupo as $libro) {
            echo '<div class="col-md-2 mx-2">';
            echo '<div class="card h-100">';
            echo '<img src="assets/img/' . htmlspecialchars($libro['portada']) . '" class="card-img-top" alt="Portada de ' . htmlspecialchars($libro['titulo']) . '">';
            echo '<div class="card-body d-flex flex-column justify-content-between">';
            echo '<h6 class="card-title">' . htmlspecialchars($libro['titulo']) . '</h6>';
            echo '<p class="card-text"><small>' . htmlspecialchars($libro['autor']) . '</small></p>';
            echo '<a href="libro.php?id=' . $libro['id'] . '" class="btn btn-sm btn-outline-primary mt-auto">Ver más</a>';
            echo '</div></div></div>';
          }
          echo '</div></div>';
        }
        ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselLibros" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselLibros" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
      </button>
    </div>
  <?php else: ?>
    <p class="text-center">No hay libros para este autor.</p>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>