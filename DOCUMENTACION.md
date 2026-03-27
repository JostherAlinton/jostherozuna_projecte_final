# Documentación de Código — Archivo Histórico de Fútbol 2005-2010

---

## `config.php` — Conexión a la Base de Datos

```php
$conexion = mysqli_connect("localhost", "root", "", "futbol_historico_db");
if (!$conexion) die("Error de conexión: " . mysqli_connect_error());
mysqli_set_charset($conexion, "utf8");
```

`mysqli_connect()` devuelve un objeto de conexión o `false`. Si falla, `die()` detiene la ejecución. `mysqli_set_charset` asegura la correcta lectura de tildes y caracteres especiales.

---

## `header.php` — Cabecera y Navegación Dinámica

```php
if (session_status() === PHP_SESSION_NONE) session_start();
```

Comprueba primero si ya hay una sesión activa antes de iniciarla, ya que otros archivos pueden haberla iniciado antes al hacer `include 'header.php'`.

```php
<?php if (isset($_SESSION['usuario_id'])): ?>
    <?php if ($_SESSION['rol'] == 'admin'): ?>
        <a href="crear_equipo.php" class="admin-link">＋ Equipo</a>
    <?php endif; ?>
<?php else: ?>
    <a href="login.php">Entrar</a>
<?php endif; ?>
```

El menú se construye condicionalmente: si `$_SESSION['usuario_id']` existe, hay sesión activa. Si además `$_SESSION['rol']` es `admin`, se muestran los enlaces de administración.

---

## `login.php` — Autenticación

```php
$email = mysqli_real_escape_string($conexion, trim($_POST['email']));
```

`trim()` elimina espacios. `mysqli_real_escape_string()` escapa caracteres peligrosos para SQL (`'`, `\`, etc.), previniendo inyección SQL básica.

```php
$res = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email = '$email'");
if (mysqli_num_rows($res) == 1) {
    $u = mysqli_fetch_assoc($res);
    if (password_verify($password, $u['password'])) {
        $_SESSION['usuario_id'] = $u['id'];
        $_SESSION['nombre']     = $u['nombre'];
        $_SESSION['rol']        = $u['rol'];
        header("Location: index.php");
        exit();
    }
}
```

`password_verify()` compara la contraseña en texto plano con el hash almacenado en BD (generado previamente con `password_hash()`). Si coincide, se guardan 3 variables de sesión que el resto de archivos consultan para saber quién está conectado y con qué permisos.

---

## `registro.php` — Alta de Usuarios

```php
elseif ($pass1 !== $pass2) {
    $error = "Las contraseñas no coinciden.";
} else {
    $res = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email'");
    if (mysqli_num_rows($res) > 0) {
        $error = "Este correo ya está registrado.";
    } else {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $sql  = "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$hash', 'lector')";
        mysqli_query($conexion, $sql);
    }
}
```

Las validaciones son secuenciales: primero campos vacíos, luego confirmación de contraseña, luego duplicados en BD. `PASSWORD_DEFAULT` usa `bcrypt` automáticamente. El rol siempre es `lector` en el registro público.

---

## `equipos.php` — Listado con Búsqueda

```php
$busqueda  = isset($_GET['busqueda']) ? mysqli_real_escape_string($conexion, trim($_GET['busqueda'])) : '';
$condicion = $busqueda ? "WHERE nombre LIKE '%$busqueda%' OR ciudad LIKE '%$busqueda%'" : '';
$resultado = mysqli_query($conexion, "SELECT * FROM equipos $condicion ORDER BY nombre ASC");
```

Si no hay búsqueda, `$condicion` queda vacío y se muestran todos los equipos. El operador ternario `? :` actúa como un `if/else` en una línea.

```php
while ($f = mysqli_fetch_assoc($resultado)):
```

`mysqli_fetch_assoc()` devuelve cada fila como un array asociativo (clave = nombre de columna). Cuando no quedan filas, devuelve `null` y el `while` termina.

---

## `partidos.php` — Resultados con JOIN y Ordenación

```php
$orden_sql = match($orden) {
    'fecha_asc'    => "p.fecha ASC",
    'jornada_asc'  => "p.jornada ASC",
    'jornada_desc' => "p.jornada DESC",
    default        => "p.fecha DESC"
};
```

`match()` es una alternativa moderna a `switch` en PHP 8+. Devuelve un valor directamente y no necesita `break`. Si ninguna opción coincide, usa `default`.

```php
$consulta = "SELECT p.*, el.nombre AS local_nombre, ev.nombre AS visitante_nombre 
             FROM partidos p
             INNER JOIN equipos el ON p.local_id = el.id
             INNER JOIN equipos ev ON p.visitante_id = ev.id
             $condicion ORDER BY $orden_sql";
```

Se hace un doble `INNER JOIN` sobre la misma tabla `equipos`, usando dos alias distintos (`el` para local, `ev` para visitante). Los alias `AS local_nombre` y `AS visitante_nombre` evitan la colisión de nombres al leer con `mysqli_fetch_assoc`.

```php
$local_gana = $f['goles_local'] > $f['goles_visitante'];
// En el HTML:
style="<?php echo $local_gana ? 'font-weight:700; color:#0d2b6e;' : ''; ?>"
```

El ganador se resalta condicionalmente comparando los goles directamente desde PHP.

---

## `crear_partido.php` / `editar_partido.php` — Doble Select del Mismo Recurso

```php
$equipos = mysqli_query($conexion, "SELECT id, nombre FROM equipos ORDER BY nombre");

// Primer select (local)
while ($eq = mysqli_fetch_assoc($equipos)): ...

// Segundo select (visitante) — resetea el puntero interno
mysqli_data_seek($equipos, 0);
while ($eq = mysqli_fetch_assoc($equipos)): ...
```

`mysqli_data_seek($result, 0)` mueve el puntero de lectura al inicio del resultado, evitando hacer una segunda consulta a la BD para el selector de visitante.

---

## `borrar_equipo.php` / `borrar_partido.php` — Eliminación Segura

```php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0 && mysqli_query($conexion, "DELETE FROM equipos WHERE id = $id")) { ... }
```

El cast `(int)` convierte cualquier valor a entero, lo que hace imposible la inyección SQL en este campo (una cadena maliciosa se convierte a `0`). La condición `$id > 0` evita ejecutar un DELETE sin filtro.

El `ON DELETE CASCADE` definido en `database.sql` borra automáticamente los registros de `jugadores` y `partidos` que referencien al equipo eliminado:

```sql
FOREIGN KEY (equipo_id) REFERENCES equipos(id) ON DELETE CASCADE
```

---

## `database.sql` — Estructura Relacional

```sql
CREATE TABLE partidos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    jornada       INT NOT NULL,
    fecha         DATE NOT NULL,
    local_id      INT NOT NULL,
    visitante_id  INT NOT NULL,
    goles_local   INT,
    goles_visitante INT,
    FOREIGN KEY (local_id)     REFERENCES equipos(id) ON DELETE CASCADE,
    FOREIGN KEY (visitante_id) REFERENCES equipos(id) ON DELETE CASCADE
);
```

`partidos` referencia a `equipos` **dos veces** con dos Foreign Keys distintas. Esto es lo que permite el doble `INNER JOIN` en `partidos.php`.

```sql
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Admin Jefe', 'admin@archivo.es', '$2y$10$92IXU...', 'admin'),
```

El hash `$2y$10$...` es un hash bcrypt generado con `password_hash('12345678', PASSWORD_DEFAULT)`.
