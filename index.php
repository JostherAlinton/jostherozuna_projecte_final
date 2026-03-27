<?php
session_start();
include 'config.php';
include 'header.php';

// Contar registros de cada tabla
$q_eq = mysqli_query($conexion, "SELECT COUNT(*) as c FROM equipos");
$q_pa = mysqli_query($conexion, "SELECT COUNT(*) as c FROM partidos");
$q_ju = mysqli_query($conexion, "SELECT COUNT(*) as c FROM jugadores");
$tot_eq = mysqli_fetch_assoc($q_eq)['c'];
$tot_pa = mysqli_fetch_assoc($q_pa)['c'];
$tot_ju = mysqli_fetch_assoc($q_ju)['c'];
?>

<h2>Bienvenido al Archivo Historico de Futbol</h2>
<p style="margin-bottom:20px;">Revive la epoca dorada del futbol espanol (2005-2010). Consulta equipos, resultados y plantillas de la Primera Division.</p>

<p style="margin-bottom:30px;">
    <a href="partidos.php" class="btn">Ver Partidos</a>
    <a href="equipos.php" class="btn" style="background:#6b7280;">Ver Equipos</a>
</p>

<h3 style="margin-bottom:15px;">Estadisticas de la Base de Datos</h3>
<div style="display:flex; gap:20px; flex-wrap:wrap; margin-bottom:20px;">

    <div class="card-stats" style="flex:1; min-width:200px;">
        <h4>Equipos</h4>
        <p style="font-size:30px; font-weight:bold; color:#1E3A8A;"><?php echo $tot_eq; ?></p>
    </div>

    <div class="card-stats" style="flex:1; min-width:200px;">
        <h4>Partidos</h4>
        <p style="font-size:30px; font-weight:bold; color:#1E3A8A;"><?php echo $tot_pa; ?></p>
    </div>

    <div class="card-stats" style="flex:1; min-width:200px;">
        <h4>Jugadores</h4>
        <p style="font-size:30px; font-weight:bold; color:#1E3A8A;"><?php echo $tot_ju; ?></p>
    </div>

</div>

<?php include 'footer.php'; ?>
