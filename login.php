<?php
session_start();
include 'config.php';

if (isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit(); }

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conexion, trim($_POST['email']));
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Debes rellenar los datos de acceso.";
    } else {
        $res = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email = '$email'");
        if (mysqli_num_rows($res) == 1) {
            $u = mysqli_fetch_assoc($res);
            if (password_verify($password, $u['password'])) {
                $_SESSION['usuario_id'] = $u['id'];
                $_SESSION['nombre']     = $u['nombre'];
                $_SESSION['rol']        = $u['rol'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado.";
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Acceso al Archivo</h2>
<div class="formulario">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <p style="color:#555e70; margin-bottom:16px;">Introduce tus credenciales para acceder.</p>
    <form method="POST" action="login.php">
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <br><br>
        <input type="submit" value="Iniciar Sesión" class="btn">
    </form>
    <br>
    <small style="color:#888;">Usuarios de prueba: contraseña <strong>12345678</strong></small>
</div>

<?php include 'footer.php'; ?>
