<?php
include 'includes/db.php';

if (!isset($_GET['id'])) {
  echo "ID de libro no especificado.";
  exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM libros WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
  echo "Libro no encontrado.";
  exit;
}

$libro = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title><?php echo $libro['titulo']; ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
  <h2><?php echo $libro['titulo']; ?></h2>
  <img src="assets/img/<?php echo $libro['portada']; ?>" width="200" class="mb-3">
  <p><strong>Autor:</strong> <?php echo $libro['autor']; ?></p>
  <p><strong>Fecha de publicación:</strong> <?php echo $libro['fecha_publicacion']; ?></p>
  <p><strong>Descripción:</strong><br><?php echo nl2br($libro['descripcion']); ?></p>

  <a href="editar.php?id=<?php echo $libro['id']; ?>" class="btn btn-warning">Editar</a>
  <a href="eliminar.php?id=<?php echo $libro['id']; ?>" class="btn btn-danger" onclick="return confirm('¿Estás segura de que quieres eliminar este libro?')">Eliminar</a>
  <a href="index.php" class="btn btn-secondary">Volver</a>
</body>
</html>