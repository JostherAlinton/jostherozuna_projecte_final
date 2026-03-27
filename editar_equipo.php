<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Acceso denegado."));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id == 0) { header("Location: error.php?msg=" . urlencode("ID inválido.")); exit(); }

$res = mysqli_query($conexion, "SELECT * FROM equipos WHERE id = $id");
if (mysqli_num_rows($res) == 0) { header("Location: error.php?msg=" . urlencode("Equipo no encontrado.")); exit(); }
$equipo = mysqli_fetch_assoc($res);

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre  = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $ciudad  = mysqli_real_escape_string($conexion, trim($_POST['ciudad']));
    $estadio = mysqli_real_escape_string($conexion, trim($_POST['estadio']));
    $ano     = (int)$_POST['ano_fundacion'];

    if (empty($nombre) || empty($ciudad) || empty($estadio)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql = "UPDATE equipos SET nombre='$nombre', ciudad='$ciudad', estadio='$estadio', ano_fundacion=$ano WHERE id=$id";
        if (mysqli_query($conexion, $sql)) {
            header("Location: equipos.php?msg=" . urlencode("Club actualizado correctamente."));
            exit();
        } else {
            $error = "Error SQL: " . mysqli_error($conexion);
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Editar Club: <?php echo htmlspecialchars($equipo['nombre']); ?></h2>
<div class="formulario">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <form method="POST" action="editar_equipo.php?id=<?php echo $id; ?>">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($equipo['nombre']); ?>" required>
        <label>Ciudad:</label>
        <input type="text" name="ciudad" value="<?php echo htmlspecialchars($equipo['ciudad']); ?>" required>
        <label>Estadio:</label>
        <input type="text" name="estadio" value="<?php echo htmlspecialchars($equipo['estadio']); ?>" required>
        <label>Año de Fundación:</label>
        <input type="number" name="ano_fundacion" value="<?php echo $equipo['ano_fundacion']; ?>" min="1850" required>
        <br><br>
        <input type="submit" class="btn" value="Guardar Cambios">
        &nbsp;<a href="equipos.php" style="color:#555; font-size:13px;">Cancelar</a>
    </form>
</div>

<?php include 'footer.php'; ?>
