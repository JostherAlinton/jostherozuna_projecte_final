<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Acceso denegado. Se requiere rol de Administrador."));
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $ciudad = mysqli_real_escape_string($conexion, trim($_POST['ciudad']));
    $estadio = mysqli_real_escape_string($conexion, trim($_POST['estadio']));
    $ano = (int)$_POST['ano_fundacion'];

    if (empty($nombre) || empty($ciudad) || empty($estadio)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql = "INSERT INTO equipos (nombre, ciudad, estadio, ano_fundacion) VALUES ('$nombre', '$ciudad', '$estadio', $ano)";
        if (mysqli_query($conexion, $sql)) {
            header("Location: equipos.php?msg=" . urlencode("Club registrado correctamente."));
            exit();
        } else {
            $error = "Error SQL: " . mysqli_error($conexion);
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Alta de Nuevo Club</h2>
<div class="formulario">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <form method="POST" action="crear_equipo.php">
        <label>Nombre del Club:</label>
        <input type="text" name="nombre" required>
        <label>Ciudad:</label>
        <input type="text" name="ciudad" required>
        <label>Estadio Titular:</label>
        <input type="text" name="estadio" required>
        <label>Año de Fundación:</label>
        <input type="number" name="ano_fundacion" min="1850" max="<?php echo date('Y'); ?>" required>
        <br><br>
        <input type="submit" class="btn btn-amarillo" value="Guardar Club">
        &nbsp;<a href="equipos.php" style="color:#555; font-size:13px;">Cancelar</a>
    </form>
</div>

<?php include 'footer.php'; ?>
