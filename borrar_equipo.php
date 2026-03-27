<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Solo los administradores pueden borrar datos."));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0 && mysqli_query($conexion, "DELETE FROM equipos WHERE id = $id")) {
    header("Location: equipos.php?msg=" . urlencode("Equipo eliminado correctamente."));
} else {
    header("Location: error.php?msg=" . urlencode("Fallo al eliminar: " . mysqli_error($conexion)));
}
exit();
?>
