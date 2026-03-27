<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Acceso denegado."));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id == 0) { header("Location: error.php?msg=" . urlencode("ID inválido.")); exit(); }

$res_p = mysqli_query($conexion, "SELECT * FROM partidos WHERE id = $id");
if (mysqli_num_rows($res_p) == 0) { header("Location: error.php?msg=" . urlencode("Partido no encontrado.")); exit(); }
$partido = mysqli_fetch_assoc($res_p);

$equipos = mysqli_query($conexion, "SELECT id, nombre FROM equipos ORDER BY nombre");
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jornada        = (int)$_POST['jornada'];
    $fecha          = mysqli_real_escape_string($conexion, trim($_POST['fecha']));
    $local_id       = (int)$_POST['local_id'];
    $visitante_id   = (int)$_POST['visitante_id'];
    $goles_local    = (int)$_POST['goles_local'];
    $goles_visitante = (int)$_POST['goles_visitante'];

    if ($local_id == $visitante_id) {
        $error = "Local y Visitante no pueden ser el mismo equipo.";
    } elseif (empty($fecha)) {
        $error = "La fecha es obligatoria.";
    } else {
        $sql = "UPDATE partidos SET jornada=$jornada, fecha='$fecha', local_id=$local_id, visitante_id=$visitante_id, goles_local=$goles_local, goles_visitante=$goles_visitante WHERE id=$id";
        if (mysqli_query($conexion, $sql)) {
            header("Location: partidos.php?msg=" . urlencode("Partido actualizado correctamente."));
            exit();
        } else {
            $error = "Error SQL: " . mysqli_error($conexion);
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Editar Partido #<?php echo $id; ?></h2>
<div class="formulario" style="max-width:540px;">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <form method="POST" action="editar_partido.php?id=<?php echo $id; ?>">
        <label>Jornada:</label>
        <input type="number" name="jornada" min="1" max="38" value="<?php echo $partido['jornada']; ?>" required>
        <label>Fecha:</label>
        <input type="date" name="fecha" value="<?php echo $partido['fecha']; ?>" required>
        <label>Equipo Local:</label>
        <select name="local_id" required>
            <?php mysqli_data_seek($equipos, 0); while ($eq = mysqli_fetch_assoc($equipos)): ?>
            <option value="<?php echo $eq['id']; ?>" <?php if($eq['id']==$partido['local_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($eq['nombre']); ?>
            </option>
            <?php endwhile; ?>
        </select>
        <label>Goles Local:</label>
        <input type="number" name="goles_local" min="0" value="<?php echo $partido['goles_local']; ?>" required>
        <label>Equipo Visitante:</label>
        <select name="visitante_id" required>
            <?php mysqli_data_seek($equipos, 0); while ($eq = mysqli_fetch_assoc($equipos)): ?>
            <option value="<?php echo $eq['id']; ?>" <?php if($eq['id']==$partido['visitante_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($eq['nombre']); ?>
            </option>
            <?php endwhile; ?>
        </select>
        <label>Goles Visitante:</label>
        <input type="number" name="goles_visitante" min="0" value="<?php echo $partido['goles_visitante']; ?>" required>
        <br><br>
        <input type="submit" class="btn" value="Guardar Cambios">
        &nbsp;<a href="partidos.php" style="color:#555; font-size:13px;">Cancelar</a>
    </form>
</div>

<?php include 'footer.php'; ?>
