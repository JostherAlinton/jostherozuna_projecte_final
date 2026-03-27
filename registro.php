<?php
session_start();
include 'config.php';

$error = ''; $exito = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $email  = mysqli_real_escape_string($conexion, trim($_POST['email']));
    $pass1  = $_POST['password'];
    $pass2  = $_POST['confirm_password'];

    if (empty($nombre) || empty($email) || empty($pass1) || empty($pass2)) {
        $error = "Todos los campos son obligatorios.";
    } elseif ($pass1 !== $pass2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $res = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email'");
        if (mysqli_num_rows($res) > 0) {
            $error = "Este correo ya está registrado.";
        } else {
            $hash = password_hash($pass1, PASSWORD_DEFAULT);
            $sql  = "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$hash', 'lector')";
            if (mysqli_query($conexion, $sql)) {
                $exito = "¡Registro completado! Ya puedes iniciar sesión.";
            } else {
                $error = "Error en la base de datos: " . mysqli_error($conexion);
            }
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Registro de Nuevo Usuario</h2>
<div class="formulario">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <?php if($exito) echo "<div class='success-msg'>$exito</div>"; ?>
    <form method="POST" action="registro.php">
        <label>Nombre / Alias:</label>
        <input type="text" name="nombre" value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>" required>
        <label>Correo Electrónico:</label>
        <input type="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <label>Repite la Contraseña:</label>
        <input type="password" name="confirm_password" required>
        <br><br>
        <input type="submit" value="Crear Cuenta" class="btn">
    </form>
</div>

<?php include 'footer.php'; ?>
