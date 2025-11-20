<?php
include 'includes/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $id = intval($_GET['id']);

  // Primero obtenemos la portada para eliminar el archivo físico si existe
  $stmt = $conn->prepare("SELECT portada FROM libros WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $libro = $result->fetch_assoc();
    $portada = $libro['portada'];
    $ruta = 'assets/img/' . $portada;

    // Eliminamos el archivo si existe
    if (file_exists($ruta)) {
      unlink($ruta);
    }

    // Eliminamos el registro de la base de datos
    $deleteStmt = $conn->prepare("DELETE FROM libros WHERE id = ?");
    $deleteStmt->bind_param("i", $id);
    if ($deleteStmt->execute()) {
      header("Location: index.php?mensaje=eliminado");
      exit;
    } else {
      echo "Error al eliminar el libro.";
    }
  } else {
    echo "Libro no encontrado.";
  }
} else {
  echo "ID inválido.";
}
?>