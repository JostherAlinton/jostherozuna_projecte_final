<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Operación no autorizada."));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0 && mysqli_query($conexion, "DELETE FROM partidos WHERE id = $id")) {
    header("Location: partidos.php?msg=" . urlencode("Partido eliminado del archivo."));
} else {
    header("Location: error.php?msg=" . urlencode("Fallo al eliminar: " . mysqli_error($conexion)));
}
exit();
?>
