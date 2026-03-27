<?php
session_start();
include 'config.php';

$busqueda  = isset($_GET['busqueda']) ? mysqli_real_escape_string($conexion, trim($_GET['busqueda'])) : '';
$condicion = $busqueda ? "WHERE nombre LIKE '%$busqueda%' OR ciudad LIKE '%$busqueda%'" : '';
$resultado = mysqli_query($conexion, "SELECT * FROM equipos $condicion ORDER BY nombre ASC");
?>
<?php include 'header.php'; ?>

<h2>Equipos de Primera División</h2>

<div class="barra-filtros">
    <form method="GET" action="equipos.php" style="display:flex; gap:10px; flex-wrap:wrap; width:100%;">
        <input type="text" name="busqueda" placeholder="Buscar por nombre o ciudad..." value="<?php echo htmlspecialchars(stripslashes($busqueda)); ?>">
        <input type="submit" class="btn" value="Buscar">
        <?php if($busqueda): ?><a href="equipos.php" class="btn" style="background:#6b7280;">✕ Limpiar</a><?php endif; ?>
        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
            <a href="crear_equipo.php" class="btn btn-amarillo" style="margin-left:auto;">+ Nuevo Equipo</a>
        <?php endif; ?>
    </form>
</div>

<?php if(isset($_GET['msg'])) echo "<div class='success-msg'>" . htmlspecialchars($_GET['msg']) . "</div>"; ?>

<table class="datos">
    <thead>
        <tr>
            <th>#</th>
            <th>Club</th>
            <th>Ciudad</th>
            <th>Estadio</th>
            <th>Fundación</th>
            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?><th>Acciones</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($f = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?php echo $f['id']; ?></td>
            <td><strong><?php echo htmlspecialchars($f['nombre']); ?></strong></td>
            <td><?php echo htmlspecialchars($f['ciudad']); ?></td>
            <td><?php echo htmlspecialchars($f['estadio']); ?></td>
            <td><?php echo $f['ano_fundacion']; ?></td>
            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
            <td>
                <a href="editar_equipo.php?id=<?php echo $f['id']; ?>" class="accion-editar">✏ Editar</a>
                &nbsp;·&nbsp;
                <a href="borrar_equipo.php?id=<?php echo $f['id']; ?>" class="accion-borrar" onclick="return confirm('¿Eliminar este equipo y todo su historial?');">🗑 Borrar</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
        <?php if(mysqli_num_rows($resultado) == 0): ?>
        <tr><td colspan="6" style="text-align:center; padding:30px; color:#888;">No se encontraron equipos.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
