<?php
include 'includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
  echo "ID no válido.";
  exit;
}

// Obtener datos actuales
$result = $conn->query("SELECT * FROM libros WHERE id = $id");
$libro = $result->fetch_assoc();
if (!$libro) {
  echo "Libro no encontrado.";
  exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $titulo = $_POST['titulo'];
  $autor = $_POST['autor'];
  $descripcion = $_POST['descripcion'];
  $fecha = $_POST['fecha'];
  $portada = $libro['portada'];

  // Si se sube nueva imagen
  if (!empty($_FILES['portada']['name'])) {
    $archivo = $_FILES['portada']['name'];
    $ruta = 'assets/img/' . $archivo;
    move_uploaded_file($_FILES['portada']['tmp_name'], $ruta);
    $portada = $archivo;
  }

  $stmt = $conn->prepare("UPDATE libros SET titulo=?, autor=?, portada=?, descripcion=?, fecha_publicacion=? WHERE id=?");
  $stmt->bind_param("sssssi", $titulo, $autor, $portada, $descripcion, $fecha, $id);
  $stmt->execute();

  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Libro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Editar Libro</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="titulo" class="form-label">Título</label>
      <input type="text" name="titulo" id="titulo" class="form-control" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
    </div>
    <div class="mb-3">
      <label for="autor" class="form-label">Autor</label>
      <input type="text" name="autor" id="autor" class="form-control" value="<?= htmlspecialchars($libro['autor']) ?>" required>
    </div>
    <div class="mb-3">
      <label for="descripcion" class="form-label">Descripción</label>
      <textarea name="descripcion" id="descripcion" class="form-control" rows="4" required><?= htmlspecialchars($libro['descripcion']) ?></textarea>
    </div>
    <div class="mb-3">
      <label for="fecha" class="form-label">Fecha de publicación</label>
      <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars($libro['fecha_publicacion']) ?>" required>
    </div>
    <div class="mb-3">
      <label for="portada" class="form-label">Portada actual</label><br>
      <img src="assets/img/<?= htmlspecialchars($libro['portada']) ?>" width="120"><br><br>
      <input type="file" name="portada" id="portada" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Guardar cambios</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>