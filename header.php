<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivo Historico de Futbol 2005-2010</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div id="contenedor">
    <header>
        <h1>Archivo Historico - Futbol Espanol 2005-2010</h1>
        <p>Primera Division</p>
    </header>

    <div class="nav-bar">
        <a href="index.php">Inicio</a>
        <a href="equipos.php">Equipos</a>
        <a href="partidos.php">Partidos</a>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <?php if ($_SESSION['rol'] == 'admin'): ?>
                <a href="crear_equipo.php" class="admin-link">+ Equipo</a>
                <a href="crear_partido.php" class="admin-link">+ Partido</a>
            <?php endif; ?>
            <div class="nav-usuario">
                <span><strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong> (<?php echo $_SESSION['rol']; ?>)</span>
                <a href="logout.php" style="color:#D97706;">Cerrar sesion</a>
            </div>
        <?php else: ?>
            <div class="nav-usuario">
                <a href="login.php">Entrar</a>
                <a href="registro.php">Registrarse</a>
            </div>
        <?php endif; ?>
    </div>

    <div id="contenido">
