<?php include 'includes/db.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Agregar Libro</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
  <h2>Agregar nuevo libro</h2>
  <form action="agregar.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="titulo" class="form-label">Título</label>
      <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="autor" class="form-label">Autor</label>
      <input type="text" name="autor" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="descripcion" class="form-label">Descripción</label>
      <textarea name="descripcion" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label for="fecha_publicacion" class="form-label">Fecha de publicación</label>
      <input type="date" name="fecha_publicacion" class="form-control">
    </div>
    <div class="mb-3">
      <label for="portada" class="form-label">Portada (imagen)</label>
      <input type="file" name="portada" class="form-control" accept="image/*">
    </div>
    <button type="submit" name="guardar" class="btn btn-primary">Guardar libro</button>
  </form>

<?php
if (isset($_POST['guardar'])) {
  $titulo = $_POST['titulo'];
  $autor = $_POST['autor'];
  $descripcion = $_POST['descripcion'];
  $fecha = $_POST['fecha_publicacion'];

  // Manejo de imagen
  $portada = $_FILES['portada']['name'];
  $temp = $_FILES['portada']['tmp_name'];
  $ruta = "assets/img/" . $portada;

  if ($portada != "") {
    move_uploaded_file($temp, $ruta);
  }

  $sql = "INSERT INTO libros (titulo, autor, descripcion, fecha_publicacion, portada)
          VALUES ('$titulo', '$autor', '$descripcion', '$fecha', '$portada')";

  if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success mt-3'>Libro agregado correctamente.</div>";
  } else {
    echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
  }
}
?>
</body>
</html>