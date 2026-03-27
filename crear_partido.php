<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Área restringida. Solo administradores."));
    exit();
}

$error = '';
$equipos = mysqli_query($conexion, "SELECT id, nombre FROM equipos ORDER BY nombre");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jornada        = (int)$_POST['jornada'];
    $fecha          = mysqli_real_escape_string($conexion, trim($_POST['fecha']));
    $local_id       = (int)$_POST['local_id'];
    $visitante_id   = (int)$_POST['visitante_id'];
    $goles_local    = (int)$_POST['goles_local'];
    $goles_visitante = (int)$_POST['goles_visitante'];

    if ($local_id == $visitante_id) {
        $error = "El equipo local y visitante no pueden ser el mismo.";
    } elseif (empty($fecha)) {
        $error = "La fecha es obligatoria.";
    } else {
        $sql = "INSERT INTO partidos (jornada, fecha, local_id, visitante_id, goles_local, goles_visitante) 
                VALUES ($jornada, '$fecha', $local_id, $visitante_id, $goles_local, $goles_visitante)";
        if (mysqli_query($conexion, $sql)) {
            header("Location: partidos.php?msg=" . urlencode("Partido registrado correctamente."));
            exit();
        } else {
            $error = "Error SQL: " . mysqli_error($conexion);
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Registrar Nuevo Partido</h2>
<div class="formulario" style="max-width:540px;">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <form method="POST" action="crear_partido.php">
        <label>Jornada (1–38):</label>
        <input type="number" name="jornada" min="1" max="38" required>
        <label>Fecha del Partido:</label>
        <input type="date" name="fecha" required>

        <div style="background:#e8f0fb; padding:14px; border-radius:8px; margin-top:16px;">
            <label>Equipo Local:</label>
            <select name="local_id" required>
                <option value="">— Seleccionar local —</option>
                <?php while ($eq = mysqli_fetch_assoc($equipos)): ?>
                <option value="<?php echo $eq['id']; ?>"><?php echo htmlspecialchars($eq['nombre']); ?></option>
                <?php endwhile; ?>
            </select>
            <label>Goles Local:</label>
            <input type="number" name="goles_local" min="0" value="0" required>
        </div>

        <div style="background:#fdf0ef; padding:14px; border-radius:8px; margin-top:10px;">
            <label>Equipo Visitante:</label>
            <select name="visitante_id" required>
                <option value="">— Seleccionar visitante —</option>
                <?php mysqli_data_seek($equipos, 0); while ($eq = mysqli_fetch_assoc($equipos)): ?>
                <option value="<?php echo $eq['id']; ?>"><?php echo htmlspecialchars($eq['nombre']); ?></option>
                <?php endwhile; ?>
            </select>
            <label>Goles Visitante:</label>
            <input type="number" name="goles_visitante" min="0" value="0" required>
        </div>

        <br>
        <input type="submit" class="btn btn-amarillo" value="Registrar Partido" style="width:100%;">
        <br><br>
        <a href="partidos.php" style="color:#555; font-size:13px;">← Volver</a>
    </form>
</div>

<?php include 'footer.php'; ?>
