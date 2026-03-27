<?php include 'header.php'; ?>

<h2>Aviso del Sistema</h2>
<div class="formulario">
    <div class="error-msg">
        <?php echo isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : "Error inesperado."; ?>
    </div>
    <br>
    <a href="index.php" class="btn">← Volver al Inicio</a>
</div>

<?php include 'footer.php'; ?>
