<?php
session_start();
include 'config.php';

// Recoger filtros de la URL
$jornada = isset($_GET['jornada']) ? (int)$_GET['jornada'] : 0;
$orden   = isset($_GET['orden']) ? $_GET['orden'] : 'fecha_desc';

// Condicion WHERE (solo si se filtra por jornada)
$condicion = '';
if ($jornada > 0) {
    $condicion = "WHERE p.jornada = $jornada";
}

// Ordenacion con switch (mas facil de entender que match)
switch ($orden) {
    case 'fecha_asc':
        $orden_sql = "p.fecha ASC";
        break;
    case 'jornada_asc':
        $orden_sql = "p.jornada ASC";
        break;
    case 'jornada_desc':
        $orden_sql = "p.jornada DESC";
        break;
    default:
        $orden_sql = "p.fecha DESC";
        break;
}

// Consulta con JOIN para obtener nombres de equipos
$consulta = "SELECT p.*, el.nombre AS local_nombre, ev.nombre AS visitante_nombre
             FROM partidos p
             INNER JOIN equipos el ON p.local_id = el.id
             INNER JOIN equipos ev ON p.visitante_id = ev.id
             $condicion ORDER BY $orden_sql";

$resultado = mysqli_query($conexion, $consulta);
?>
<?php include 'header.php'; ?>

<h2>Archivo de Resultados (2005-2010)</h2>

<div class="barra-filtros">
    <form method="GET" action="partidos.php" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; width:100%;">
        <label style="font-weight:bold; font-size:13px;">Jornada:</label>
        <input type="number" name="jornada" value="<?php echo $jornada > 0 ? $jornada : ''; ?>" placeholder="1-38" style="width:80px;">
        <label style="font-weight:bold; font-size:13px;">Ordenar:</label>
        <select name="orden">
            <option value="fecha_desc"   <?php if($orden=='fecha_desc')   echo 'selected'; ?>>Fecha descendente</option>
            <option value="fecha_asc"    <?php if($orden=='fecha_asc')    echo 'selected'; ?>>Fecha ascendente</option>
            <option value="jornada_asc"  <?php if($orden=='jornada_asc')  echo 'selected'; ?>>Jornada ascendente</option>
            <option value="jornada_desc" <?php if($orden=='jornada_desc') echo 'selected'; ?>>Jornada descendente</option>
        </select>
        <input type="submit" class="btn" value="Aplicar">
        <a href="partidos.php" class="btn" style="background:#6b7280;">Ver Todos</a>
        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
            <a href="crear_partido.php" class="btn btn-amarillo" style="margin-left:auto;">+ Nuevo Partido</a>
        <?php endif; ?>
    </form>
</div>

<?php if(isset($_GET['msg'])) echo "<div class='success-msg'>" . htmlspecialchars($_GET['msg']) . "</div>"; ?>

<table class="datos">
    <thead>
        <tr>
            <th>Jorn.</th>
            <th>Fecha</th>
            <th>Local</th>
            <th>Marcador</th>
            <th>Visitante</th>
            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?><th>Acciones</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($f = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?php echo $f['jornada']; ?></td>
            <td><?php echo date("d/m/Y", strtotime($f['fecha'])); ?></td>
            <td><?php echo htmlspecialchars($f['local_nombre']); ?></td>
            <td style="text-align:center; font-weight:bold;">
                <?php echo $f['goles_local'] . " - " . $f['goles_visitante']; ?>
            </td>
            <td><?php echo htmlspecialchars($f['visitante_nombre']); ?></td>
            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
            <td>
                <a href="editar_partido.php?id=<?php echo $f['id']; ?>" class="accion-editar">Editar</a>
                <a href="borrar_partido.php?id=<?php echo $f['id']; ?>" class="accion-borrar" onclick="return confirm('Borrar este resultado?');">Borrar</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
        <?php if(mysqli_num_rows($resultado) == 0): ?>
        <tr><td colspan="6" style="text-align:center; padding:20px; color:#888;">No hay partidos en esta vista.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
