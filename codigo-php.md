# Codigo PHP - Explicacion seccion por seccion

---

## 1. config.php

Este es el archivo MAS PEQUENO pero MAS IMPORTANTE. Sin el, ninguna pagina funciona porque es el que conecta con la base de datos.

### El codigo completo:

```php
<?php
$conexion = mysqli_connect("localhost", "root", "", "futbol_historico_db");
if (!$conexion) die("Error de conexion: " . mysqli_connect_error());
mysqli_set_charset($conexion, "utf8");
?>
```

### Linea por linea:

**`$conexion = mysqli_connect("localhost", "root", "", "futbol_historico_db");`**

Esto crea una conexion con MySQL. La funcion `mysqli_connect()` necesita 4 datos:

1. `"localhost"` --> Donde esta el servidor MySQL. Como usamos XAMPP, esta en nuestro propio ordenador, por eso es "localhost" (local = aqui mismo).
2. `"root"` --> El nombre de usuario de MySQL. En XAMPP por defecto siempre es "root" (el super-usuario).
3. `""` --> La contrasena. En XAMPP por defecto esta vacia (sin contrasena).
4. `"futbol_historico_db"` --> El nombre de la base de datos a la que queremos conectarnos.

El resultado se guarda en `$conexion`. Esta variable es como un "tunel" entre PHP y MySQL. Cada vez que queramos hacer una consulta SQL, usaremos esta variable.

---

**`if (!$conexion) die("Error de conexion: " . mysqli_connect_error());`**

Comprueba si la conexion fallo:

- `!$conexion` --> Si la conexion fallo, `$conexion` vale `false`. El `!` lo convierte en `true`, asi que entra en el if.
- `die()` --> Para TODO el script y muestra un mensaje en pantalla. Es como un "exit() con mensaje".
- `mysqli_connect_error()` --> Devuelve el texto del error que dio MySQL (por ejemplo: "Base de datos no encontrada" o "Acceso denegado").

**Cuando puede fallar?** Si MySQL no esta encendido en XAMPP, si el nombre de la base de datos esta mal escrito, o si el usuario/contrasena no son correctos.

---

**`mysqli_set_charset($conexion, "utf8");`**

Le dice a MySQL que use la codificacion UTF-8. Esto es para que los caracteres especiales (acentos, n, etc.) se guarden y se muestren bien. Sin esto, podrias ver cosas como `FÃºtbol` en vez de `Futbol`.

---

### Posibles preguntas del profe:

**P: Que pasa si no pones el include 'config.php' en una pagina?**
R: No tendriamos la variable `$conexion`, asi que cualquier `mysqli_query()` fallaria porque no hay conexion con la base de datos.

**P: Por que el usuario es "root" y la contrasena esta vacia?**
R: Porque es la configuracion por defecto de XAMPP. En un servidor real NUNCA deberiamos usar root sin contrasena, pero para un proyecto educativo local es suficiente.

**P: Para que sirve mysqli_set_charset?**
R: Para que los acentos y caracteres especiales se transmitan correctamente entre PHP y MySQL. Si no lo ponemos, pueden aparecer caracteres raros.

---
---

## 2. header.php

Este archivo es la PLANTILLA que se repite en TODAS las paginas. Contiene la parte de arriba del HTML: la cabecera, el menu de navegacion, y abre los divs que luego cierra footer.php.

### El codigo completo:

```php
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
```

### Linea por linea:

**`if (session_status() === PHP_SESSION_NONE) session_start();`**

Inicia la sesion, pero SOLO si no se ha iniciado ya antes. Por que esta comprobacion? Porque muchas paginas hacen `session_start()` ANTES de incluir header.php (por ejemplo login.php). Si llamamos a `session_start()` dos veces, PHP da un warning (aviso). Asi nos aseguramos de no llamarlo dos veces.

- `session_status()` --> Devuelve el estado actual de la sesion.
- `PHP_SESSION_NONE` --> Es una constante que significa "la sesion no se ha iniciado todavia".
- `===` --> Comparacion estricta (compara valor Y tipo de dato).

---

**La parte HTML basica:**
```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivo Historico de Futbol 2005-2010</title>
    <link rel="stylesheet" href="estilo.css">
</head>
```

- `<!DOCTYPE html>` --> Le dice al navegador que es un documento HTML5.
- `<html lang="es">` --> El idioma de la pagina es espanol.
- `<meta charset="UTF-8">` --> Codificacion de caracteres (para acentos).
- `<meta name="viewport" ...>` --> Hace que la pagina se vea bien en moviles.
- `<link rel="stylesheet" href="estilo.css">` --> Carga la hoja de estilos CSS.

---

**El menu de navegacion con PHP:**

```php
<?php if (isset($_SESSION['usuario_id'])): ?>
```

Esto es la SINTAXIS ALTERNATIVA de if en PHP. Es lo mismo que `if (...) {` pero se usa cuando hay mucho HTML mezclado. Se cierra con `<?php endif; ?>` en vez de `}`.

La logica del menu tiene DOS caminos:

**Camino 1: El usuario HA iniciado sesion** (`$_SESSION['usuario_id']` existe)
- Si ademas es admin: muestra los enlaces de "+ Equipo" y "+ Partido"
- Muestra su nombre y el boton "Cerrar sesion"

**Camino 2: El usuario NO ha iniciado sesion**
- Muestra los enlaces "Entrar" y "Registrarse"

---

**`htmlspecialchars($_SESSION['nombre'])`**

Convierte caracteres especiales de HTML a entidades seguras. Por ejemplo, si alguien se registra con el nombre `<script>alert('hack')</script>`, sin htmlspecialchars se ejecutaria ese JavaScript. Con htmlspecialchars se muestra como texto normal, sin ejecutarlo.

Esto se llama proteccion contra XSS (Cross-Site Scripting).

---

**`<div id="contenido">`**

Este div se ABRE aqui pero NO se cierra. Se cierra en footer.php. Todos los archivos PHP ponen su contenido entre el header.php y el footer.php, dentro de este div.

---

### Posibles preguntas del profe:

**P: Por que usas include y no require?**
R: `include` y `require` hacen lo mismo (cargar otro archivo). La diferencia es que `require` para el script si el archivo no existe, y `include` solo da un warning y sigue. Para archivos criticos como config.php seria mas seguro usar `require`.

**P: Que es htmlspecialchars y por que se usa?**
R: Convierte caracteres como `<`, `>`, `"`, `&` a sus equivalentes seguros en HTML. Se usa para evitar ataques XSS: que alguien inyecte codigo JavaScript a traves de datos del usuario.

**P: Por que el div contenido se abre en header pero se cierra en footer?**
R: Porque header y footer son como la "caja" que envuelve todas las paginas. Cada pagina solo pone el contenido de en medio. Es una forma de no repetir el HTML comun en cada archivo.

---
---

## 3. footer.php

El archivo mas simple de todos. Solo cierra lo que header.php abrio.

### El codigo completo:

```php
    </div>
    <footer>
        Archivo de Datos del Futbol Espanol.<br>
        Proyecto Educativo IAW &copy; <?php echo date("Y"); ?>
    </footer>
</div>
</body>
</html>
```

### Linea por linea:

**`</div>`** --> Cierra el `<div id="contenido">` que se abrio en header.php.

**`<footer>...</footer>`** --> El pie de pagina con texto informativo.

**`&copy;`** --> Es la entidad HTML para el simbolo (c) de copyright.

**`<?php echo date("Y"); ?>`** --> Muestra el ano actual automaticamente. `date("Y")` devuelve el ano con 4 digitos (ejemplo: 2026). Asi nunca hay que actualizar el ano manualmente.

**`</div>`** --> Cierra el `<div id="contenedor">` que se abrio en header.php.

**`</body></html>`** --> Cierra el documento HTML.

---

### Posibles preguntas del profe:

**P: Por que se usa date("Y") y no se pone el ano directamente?**
R: Para que sea dinamico. Si pones "2026" a mano, el ano que viene habria que cambiarlo. Con date("Y") siempre muestra el ano actual automaticamente.

---
---

## 4. index.php

Es la pagina de INICIO. Muestra un mensaje de bienvenida y unas estadisticas (cuantos equipos, partidos y jugadores hay en la base de datos).

### El codigo completo:

```php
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
<!-- ... HTML con las tarjetas de estadisticas ... -->
<p style="font-size:30px;"><?php echo $tot_eq; ?></p>
<p style="font-size:30px;"><?php echo $tot_pa; ?></p>
<p style="font-size:30px;"><?php echo $tot_ju; ?></p>

<?php include 'footer.php'; ?>
```

### Linea por linea:

**`session_start();`** --> Inicia la sesion. Necesario para que header.php sepa si hay usuario logueado.

**`include 'config.php';`** --> Carga la conexion a la base de datos.

**`include 'header.php';`** --> Carga la cabecera HTML y el menu.

---

**Las consultas COUNT:**

```php
$q_eq = mysqli_query($conexion, "SELECT COUNT(*) as c FROM equipos");
$tot_eq = mysqli_fetch_assoc($q_eq)['c'];
```

Vamos por partes:

1. `mysqli_query($conexion, "SELECT COUNT(*) as c FROM equipos")` --> Ejecuta una consulta SQL. `COUNT(*)` cuenta cuantas filas hay en la tabla. El `as c` le pone un nombre corto al resultado (un alias).

2. El resultado se guarda en `$q_eq`. Esto NO es un numero todavia, es un "recurso de resultado" (como un paquete sin abrir).

3. `mysqli_fetch_assoc($q_eq)` --> "Abre el paquete" y saca UNA fila como un array asociativo. En este caso la fila seria algo como: `['c' => 20]`.

4. `['c']` --> Accede al valor con la clave 'c' (el alias que pusimos en la consulta). Asi obtenemos el numero 20.

**Esto se hace 3 veces:** una para equipos, otra para partidos y otra para jugadores.

---

**La parte HTML:**

El `<?php echo $tot_eq; ?>` simplemente IMPRIME el numero dentro del HTML. Por ejemplo, si hay 20 equipos, el navegador recibe `<p>20</p>`.

---

### Posibles preguntas del profe:

**P: Que es COUNT(*) en SQL?**
R: Es una funcion de SQL que cuenta cuantas filas tiene una tabla. El `*` significa "todas las filas".

**P: Que es `as c`?**
R: Es un alias. Le ponemos un nombre corto al resultado del COUNT para poder acceder a el desde PHP con `['c']`. Sin el alias, seria mas dificil acceder al valor.

**P: Que diferencia hay entre mysqli_query y mysqli_fetch_assoc?**
R: `mysqli_query` EJECUTA la consulta y devuelve un resultado "en bruto". `mysqli_fetch_assoc` EXTRAE una fila de ese resultado y la convierte en un array de PHP que podemos usar.

---
---

## 5. login.php

Este archivo tiene DOS funciones: procesar el formulario de login (parte PHP arriba) y mostrar el formulario (parte HTML abajo).

### El codigo completo:

```php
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
                $error = "Contrasena incorrecta.";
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
    <form method="POST" action="login.php">
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Contrasena:</label>
        <input type="password" name="password" required>
        <br><br>
        <input type="submit" value="Iniciar Sesion" class="btn">
    </form>
</div>

<?php include 'footer.php'; ?>
```

### Linea por linea:

**`if (isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit(); }`**

Es una comprobacion rapida: si el usuario YA tiene sesion iniciada, no tiene sentido que vea el login. Lo mandamos directamente a la pagina de inicio. Es como si alguien que ya tiene la puerta abierta intentara meter la llave otra vez: no hace falta, ya esta dentro.

---

**`$error = '';`**

Creamos una variable vacia para los errores. Si todo va bien, se queda vacia y no se muestra nada. Si algo falla, le ponemos un texto y se muestra arriba del formulario en rojo.

---

**`if ($_SERVER["REQUEST_METHOD"] == "POST")`**

Esto es CLAVE para entender como funcionan los formularios en PHP.

Cuando el usuario ABRE la pagina (hace clic en "Entrar" del menu), el navegador hace una peticion GET. En ese caso no entramos en este if, y solo se muestra el formulario vacio.

Cuando el usuario RELLENA el formulario y pulsa "Iniciar Sesion", el navegador hace una peticion POST (porque el formulario tiene `method="POST"`). Entonces SI entramos en este if y procesamos los datos.

Asi, el MISMO archivo hace dos cosas: mostrar el formulario Y procesarlo.

---

**`$email = mysqli_real_escape_string($conexion, trim($_POST['email']));`**

Recoge el email que escribio el usuario. Dos funciones se aplican:

- `trim()` --> Quita los espacios en blanco del principio y del final. Si el usuario escribio `" admin@archivo.es "`, se convierte en `"admin@archivo.es"`.

- `mysqli_real_escape_string()` --> Proteccion contra INYECCION SQL. Imagina que alguien escribe esto como email: `' OR 1=1 --`. Sin esta funcion, la consulta SQL se romperia y podrian acceder sin contrasena. Esta funcion "escapa" los caracteres peligrosos (les pone una barra `\` delante).

---

**`$password = trim($_POST['password']);`**

La contrasena se recoge con trim pero SIN mysqli_real_escape_string. Por que? Porque la contrasena NO se mete directamente en la consulta SQL. Se usa con `password_verify()` que trabaja con PHP, no con SQL.

---

**`if (empty($email) || empty($password))`**

Validacion basica: si el email o la contrasena estan vacios, no hacemos nada y mostramos un error. `empty()` devuelve `true` si la variable esta vacia, es null, o es una cadena sin caracteres.

---

**`$res = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email = '$email'");`**

Busca en la tabla `usuarios` una fila donde el email coincida con lo que escribio el usuario. El `*` significa "todas las columnas" (id, nombre, email, password, rol).

---

**`if (mysqli_num_rows($res) == 1)`**

`mysqli_num_rows()` cuenta cuantas filas devolvio la consulta.
- Si devuelve 1 --> Encontro al usuario, seguimos adelante.
- Si devuelve 0 --> No existe ese email en la BD, mostramos "Usuario no encontrado".
- Por que 1 y no > 0? Porque el email es UNIQUE en la base de datos, asi que nunca deberia haber mas de 1.

---

**`$u = mysqli_fetch_assoc($res);`**

Extrae la fila del resultado como un array asociativo. Ahora `$u` tiene algo asi:
```php
$u = [
    'id' => 1,
    'nombre' => 'Admin Jefe',
    'email' => 'admin@archivo.es',
    'password' => '$2y$10$92IXUNpk...',  // El hash
    'rol' => 'admin'
];
```

---

**`if (password_verify($password, $u['password']))`**

ESTE ES EL PASO MAS IMPORTANTE del login.

- `$password` --> Lo que escribio el usuario (texto plano, ejemplo: "12345678")
- `$u['password']` --> Lo que hay guardado en la BD (el HASH, ejemplo: "$2y$10$92IXUNpk...")

`password_verify()` compara el texto plano con el hash. NO desencripta el hash (eso es imposible). Lo que hace es aplicar el MISMO algoritmo de encriptacion al texto plano y ver si el resultado coincide con el hash guardado.

Devuelve `true` si coinciden, `false` si no.

---

**Si la contrasena es correcta:**
```php
$_SESSION['usuario_id'] = $u['id'];
$_SESSION['nombre']     = $u['nombre'];
$_SESSION['rol']        = $u['rol'];
header("Location: index.php");
exit();
```

Guardamos 3 datos en la sesion:
- `usuario_id` --> Para saber que hay alguien logueado (se usa en la comprobacion `isset($_SESSION['usuario_id'])`)
- `nombre` --> Para mostrarlo en el menu
- `rol` --> Para saber si es admin o lector

Despues redirigimos a la pagina de inicio. A partir de ahora, TODAS las paginas podran leer estos datos de `$_SESSION` sin necesidad de volver a hacer login.

---

**La parte HTML del formulario:**

```php
<?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
```

Si la variable `$error` tiene texto (no esta vacia), muestra un div rojo con el mensaje. En PHP, una cadena vacia `''` se evalua como `false`, y una cadena con texto se evalua como `true`.

```html
<form method="POST" action="login.php">
```
- `method="POST"` --> Envia los datos por POST (no se ven en la URL, mas seguro para contrasenas).
- `action="login.php"` --> El formulario se envia A SI MISMO. Esto es lo que provoca que entre en el `if ($_SERVER["REQUEST_METHOD"] == "POST")`.

---

### Flujo completo:

```
PRIMERA VEZ (GET):
1. Usuario hace clic en "Entrar"
2. Navegador pide login.php con GET
3. $_SERVER["REQUEST_METHOD"] es "GET", NO entra en el if
4. Se muestra el formulario vacio

SEGUNDA VEZ (POST):
1. Usuario rellena email y contrasena, pulsa "Iniciar Sesion"
2. Navegador envia login.php con POST
3. $_SERVER["REQUEST_METHOD"] es "POST", SI entra en el if
4. Recoge los datos, busca en la BD, verifica contrasena
5a. Si es correcto: guarda sesion, redirige a index.php
5b. Si falla: pone texto en $error, muestra el formulario otra vez con el error en rojo
```

### Posibles preguntas del profe:

**P: Por que se usa POST y no GET para el login?**
R: Porque GET pone los datos en la URL (se verian en el historial del navegador). POST los envia en el cuerpo de la peticion, mas seguro para contrasenas.

**P: Que es password_verify y como funciona?**
R: Compara una contrasena en texto plano con un hash guardado en la BD. No desencripta el hash, sino que encripta el texto plano con el mismo algoritmo y compara los resultados.

**P: Que es mysqli_real_escape_string?**
R: Escapa caracteres especiales que podrian romper la consulta SQL. Protege contra inyeccion SQL basica.

**P: Por que se hace trim() a los datos del formulario?**
R: Para quitar espacios en blanco al principio y al final. Si el usuario mete un espacio sin querer, no le falle el login.

---
---

## 6. logout.php

El archivo mas corto del proyecto. Solo destruye la sesion y redirige.

### El codigo completo:

```php
<?php
session_start();
session_unset();
session_destroy();

header("Location: index.php");
exit();
?>
```

### Linea por linea:

**`session_start();`** --> Necesario para poder trabajar con la sesion. Aunque vamos a destruirla, primero hay que "abrirla".

**`session_unset();`** --> Borra TODAS las variables de la sesion (`$_SESSION['usuario_id']`, `$_SESSION['nombre']`, `$_SESSION['rol']`). Despues de esto, `$_SESSION` esta vacio.

**`session_destroy();`** --> Destruye la sesion en el servidor. Elimina el archivo de sesion que PHP guardaba.

**Diferencia entre los dos:** `session_unset()` vacia el contenido, `session_destroy()` destruye el contenedor. Es como la diferencia entre vaciar una mochila (unset) y tirar la mochila a la basura (destroy). Se usan los dos juntos para estar seguros.

**`header("Location: index.php"); exit();`** --> Redirige a la pagina de inicio. Como ya no hay sesion, el menu mostrara "Entrar / Registrarse" en vez del nombre del usuario.

---

### Posibles preguntas del profe:

**P: Por que se necesita session_start() si vamos a destruir la sesion?**
R: Porque PHP necesita "abrir" la sesion antes de poder manipularla. No se puede destruir algo que no se ha abierto.

**P: Que diferencia hay entre session_unset() y session_destroy()?**
R: session_unset() borra las variables de la sesion (el contenido). session_destroy() destruye la sesion entera (el archivo en el servidor). Se usan ambos juntos para asegurar que se borra todo.

---
---

## 7. registro.php

Similar a login.php: la parte de arriba procesa el formulario, la de abajo lo muestra.

### El codigo completo:

```php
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
        $error = "Las contrasenas no coinciden.";
    } else {
        $res = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email'");
        if (mysqli_num_rows($res) > 0) {
            $error = "Este correo ya esta registrado.";
        } else {
            $hash = password_hash($pass1, PASSWORD_DEFAULT);
            $sql  = "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$hash', 'lector')";
            if (mysqli_query($conexion, $sql)) {
                $exito = "Registro completado! Ya puedes iniciar sesion.";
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
        <input type="text" name="nombre" required>
        <label>Correo Electronico:</label>
        <input type="email" name="email" required>
        <label>Contrasena:</label>
        <input type="password" name="password" required>
        <label>Repite la Contrasena:</label>
        <input type="password" name="confirm_password" required>
        <br><br>
        <input type="submit" value="Crear Cuenta" class="btn">
    </form>
</div>

<?php include 'footer.php'; ?>
```

### Linea por linea:

**`$error = ''; $exito = '';`**

Dos variables vacias para los mensajes. A diferencia de login.php, aqui hay DOS tipos de mensaje: error (rojo) y exito (verde). Si el registro va bien, no redirigimos, sino que mostramos el mensaje de exito en la misma pagina.

---

**Recogida de datos:**

```php
$nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
$email  = mysqli_real_escape_string($conexion, trim($_POST['email']));
$pass1  = $_POST['password'];
$pass2  = $_POST['confirm_password'];
```

Nombre y email se protegen con `mysqli_real_escape_string` porque se meteran en la consulta SQL. Las contrasenas NO se protegen con esa funcion porque se van a usar con `password_hash()` (PHP puro, no SQL).

---

**Validaciones (una detras de otra):**

```php
if (empty($nombre) || empty($email) || empty($pass1) || empty($pass2)) {
    $error = "Todos los campos son obligatorios.";
} elseif ($pass1 !== $pass2) {
    $error = "Las contrasenas no coinciden.";
} else {
```

Son como filtros en cadena:
1. PRIMERO comprueba que ningun campo este vacio.
2. LUEGO comprueba que las dos contrasenas sean iguales (`!==` es "no es identico a").
3. SOLO SI pasa los dos filtros, sigue adelante.

---

**Comprobar si el email ya existe:**
```php
$res = mysqli_query($conexion, "SELECT id FROM usuarios WHERE email = '$email'");
if (mysqli_num_rows($res) > 0) {
    $error = "Este correo ya esta registrado.";
}
```

Busca en la BD si ya hay alguien con ese email. Si `mysqli_num_rows` devuelve mas de 0, significa que ya existe y mostramos error. Esto evita que dos usuarios tengan el mismo email.

---

**Crear el usuario:**

```php
$hash = password_hash($pass1, PASSWORD_DEFAULT);
$sql  = "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$hash', 'lector')";
mysqli_query($conexion, $sql);
```

1. `password_hash($pass1, PASSWORD_DEFAULT)` --> Encripta la contrasena. Si el usuario escribio "12345678", el hash sera algo como "$2y$10$92IXUNpk...". NUNCA se guarda la contrasena original, siempre el hash.

2. `PASSWORD_DEFAULT` --> Le dice a PHP que use el mejor algoritmo disponible (actualmente bcrypt).

3. El INSERT mete una fila nueva en la tabla usuarios. El rol siempre es 'lector' porque no queremos que alguien se registre como admin.

---

### Posibles preguntas del profe:

**P: Por que la contrasena se guarda encriptada?**
R: Por seguridad. Si alguien hackea la base de datos y ve los datos, no podra saber las contrasenas reales porque estan en forma de hash (no se pueden desencriptar).

**P: Por que el rol siempre es 'lector'?**
R: Para que nadie se pueda registrar como admin. Los admins solo se crean directamente en la base de datos.

**P: Que pasa si dos personas ponen el mismo email?**
R: La segunda persona recibe el error "Este correo ya esta registrado" porque antes de hacer el INSERT comprobamos si el email ya existe.

**P: Que diferencia hay entre == y !== ?**
R: `==` compara si dos valores son iguales. `!==` compara si son diferentes (y ademas compara el tipo de dato, es "estrictamente diferente").

---
---

## 8. equipos.php

Pagina de LECTURA (Read). Muestra la lista de todos los equipos con opcion de buscar.

### El codigo completo:

```php
<?php
session_start();
include 'config.php';

$busqueda  = isset($_GET['busqueda']) ? mysqli_real_escape_string($conexion, trim($_GET['busqueda'])) : '';
$condicion = $busqueda ? "WHERE nombre LIKE '%$busqueda%' OR ciudad LIKE '%$busqueda%'" : '';
$resultado = mysqli_query($conexion, "SELECT * FROM equipos $condicion ORDER BY nombre ASC");
?>
<?php include 'header.php'; ?>

<h2>Equipos de Primera Division</h2>

<div class="barra-filtros">
    <form method="GET" action="equipos.php">
        <input type="text" name="busqueda" placeholder="Buscar por nombre o ciudad..." value="<?php echo htmlspecialchars(stripslashes($busqueda)); ?>">
        <input type="submit" class="btn" value="Buscar">
        <?php if($busqueda): ?><a href="equipos.php" class="btn" style="background:#6b7280;">Limpiar</a><?php endif; ?>
        <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
            <a href="crear_equipo.php" class="btn btn-amarillo">+ Nuevo Equipo</a>
        <?php endif; ?>
    </form>
</div>

<?php if(isset($_GET['msg'])) echo "<div class='success-msg'>" . htmlspecialchars($_GET['msg']) . "</div>"; ?>

<table class="datos">
    <thead>
        <tr>
            <th>#</th><th>Club</th><th>Ciudad</th><th>Estadio</th><th>Fundacion</th>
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
                <a href="editar_equipo.php?id=<?php echo $f['id']; ?>">Editar</a>
                <a href="borrar_equipo.php?id=<?php echo $f['id']; ?>" onclick="return confirm('Eliminar este equipo?');">Borrar</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
```

### Linea por linea:

**El sistema de busqueda:**

```php
$busqueda  = isset($_GET['busqueda']) ? mysqli_real_escape_string($conexion, trim($_GET['busqueda'])) : '';
```

Recoge lo que el usuario escribio en el buscador. El buscador usa GET (no POST) porque las busquedas van por la URL. Si buscas "Madrid", la URL sera: `equipos.php?busqueda=Madrid`. Si no hay busqueda, la variable queda vacia `''`.

---

**Construir la condicion SQL:**

```php
$condicion = $busqueda ? "WHERE nombre LIKE '%$busqueda%' OR ciudad LIKE '%$busqueda%'" : '';
```

Otro operador ternario:
- Si `$busqueda` tiene texto --> crea un WHERE con LIKE
- Si `$busqueda` esta vacio --> la condicion queda vacia (se muestran TODOS los equipos)

**Que es LIKE?** Es una busqueda parcial en SQL. Los `%` son comodines:
- `'%Madrid%'` --> Busca "Madrid" en CUALQUIER posicion del texto
- `'%Madrid'` --> Busca textos que TERMINEN en "Madrid"
- `'Madrid%'` --> Busca textos que EMPIECEN con "Madrid"

El `OR` permite buscar en dos columnas a la vez: nombre del equipo O ciudad.

---

**La consulta principal:**

```php
$resultado = mysqli_query($conexion, "SELECT * FROM equipos $condicion ORDER BY nombre ASC");
```

- `SELECT *` --> Selecciona todas las columnas
- `FROM equipos` --> De la tabla equipos
- `$condicion` --> Se inserta el WHERE si hay busqueda, o nada si no la hay
- `ORDER BY nombre ASC` --> Ordenado por nombre de la A a la Z (ASC = ascendente)

---

**El boton "Limpiar":**
```php
<?php if($busqueda): ?><a href="equipos.php">Limpiar</a><?php endif; ?>
```
Solo aparece si hay una busqueda activa. Apunta a `equipos.php` SIN parametros, asi se muestran todos los equipos de nuevo.

---

**Mostrar mensajes de exito:**
```php
<?php if(isset($_GET['msg'])) echo "<div class='success-msg'>" . htmlspecialchars($_GET['msg']) . "</div>"; ?>
```
Cuando se crea, edita o borra un equipo, esas paginas redirigen aqui con `?msg=Texto`. Esta linea recoge ese mensaje y lo muestra en un div verde.

---

**El bucle while para mostrar la tabla:**

```php
<?php while ($f = mysqli_fetch_assoc($resultado)): ?>
<tr>
    <td><?php echo $f['id']; ?></td>
    <td><?php echo htmlspecialchars($f['nombre']); ?></td>
    ...
</tr>
<?php endwhile; ?>
```

`while` va recorriendo los resultados FILA POR FILA:
1. `mysqli_fetch_assoc($resultado)` saca la PRIMERA fila y la guarda en `$f`
2. Se crea un `<tr>` con los datos de esa fila
3. Vuelve al while, saca la SEGUNDA fila
4. Se crea otro `<tr>`
5. ...y asi hasta que no quedan mas filas (devuelve `false` y el while se para)

Cada `$f` es un array asociativo como: `['id'=>1, 'nombre'=>'FC Barcelona', 'ciudad'=>'Barcelona', ...]`

---

**Los botones de Editar y Borrar:**

```php
<a href="editar_equipo.php?id=<?php echo $f['id']; ?>">Editar</a>
<a href="borrar_equipo.php?id=<?php echo $f['id']; ?>" onclick="return confirm('Eliminar?');">Borrar</a>
```

- Cada enlace pasa el ID del equipo por la URL. Si el equipo es el FC Barcelona (id=1), el enlace sera `editar_equipo.php?id=1`.
- `onclick="return confirm('...')"` --> Muestra un cuadro de confirmacion de JavaScript ANTES de borrar. Si el usuario pulsa "Cancelar", el `return false` impide que se abra el enlace.

---

**El check de admin para mostrar botones:**
```php
<?php if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
```
Los botones de Editar, Borrar y "Nuevo Equipo" SOLO se muestran si el usuario es admin. Un lector ve la tabla pero SIN la columna "Acciones".

---

### Posibles preguntas del profe:

**P: Por que el buscador usa GET y no POST?**
R: Porque GET pone los datos en la URL. Esto permite compartir el enlace de una busqueda (copiar la URL) y tambien permite usar el boton "atras" del navegador.

**P: Que hace LIKE '%texto%' en SQL?**
R: Busca filas donde el campo contenga ese texto en cualquier posicion. Los % son comodines que significan "cualquier cosa antes y despues".

**P: Que es onclick="return confirm(...)"?**
R: Es JavaScript que muestra un cuadro con "Aceptar" y "Cancelar". Si el usuario pulsa Cancelar, devuelve false y el enlace no se abre. Es una confirmacion antes de borrar.

**P: Que hace el while con mysqli_fetch_assoc?**
R: Va sacando filas una por una del resultado de la consulta. Cada vuelta del bucle es una fila (un equipo). Cuando no hay mas filas, devuelve false y el bucle se para.

---
---

## 9. crear_equipo.php

Formulario para CREAR un equipo nuevo. Solo accesible para admins.

### El codigo completo:

```php
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Acceso denegado. Se requiere rol de Administrador."));
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $ciudad = mysqli_real_escape_string($conexion, trim($_POST['ciudad']));
    $estadio = mysqli_real_escape_string($conexion, trim($_POST['estadio']));
    $ano = (int)$_POST['ano_fundacion'];

    if (empty($nombre) || empty($ciudad) || empty($estadio)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql = "INSERT INTO equipos (nombre, ciudad, estadio, ano_fundacion) VALUES ('$nombre', '$ciudad', '$estadio', $ano)";
        if (mysqli_query($conexion, $sql)) {
            header("Location: equipos.php?msg=" . urlencode("Club registrado correctamente."));
            exit();
        } else {
            $error = "Error SQL: " . mysqli_error($conexion);
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Alta de Nuevo Club</h2>
<div class="formulario">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <form method="POST" action="crear_equipo.php">
        <label>Nombre del Club:</label>
        <input type="text" name="nombre" required>
        <label>Ciudad:</label>
        <input type="text" name="ciudad" required>
        <label>Estadio Titular:</label>
        <input type="text" name="estadio" required>
        <label>Ano de Fundacion:</label>
        <input type="number" name="ano_fundacion" min="1850" max="<?php echo date('Y'); ?>" required>
        <br><br>
        <input type="submit" class="btn btn-amarillo" value="Guardar Club">
        <a href="equipos.php">Cancelar</a>
    </form>
</div>

<?php include 'footer.php'; ?>
```

### Linea por linea:

**La proteccion de admin** (lineas 5-8) es IDENTICA a borrar_equipo.php. Si no es admin, lo manda a error.php.

---

**Recoger datos del formulario:**

```php
$nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
$ciudad = mysqli_real_escape_string($conexion, trim($_POST['ciudad']));
$estadio = mysqli_real_escape_string($conexion, trim($_POST['estadio']));
$ano = (int)$_POST['ano_fundacion'];
```

Los textos (nombre, ciudad, estadio) se protegen con `mysqli_real_escape_string`. El ano se convierte a entero con `(int)` porque es un numero, no necesita escape de texto.

---

**La consulta INSERT:**

```php
$sql = "INSERT INTO equipos (nombre, ciudad, estadio, ano_fundacion) VALUES ('$nombre', '$ciudad', '$estadio', $ano)";
```

- `INSERT INTO equipos` --> Meter una fila nueva en la tabla equipos
- `(nombre, ciudad, estadio, ano_fundacion)` --> Las columnas donde queremos meter datos
- `VALUES ('$nombre', '$ciudad', '$estadio', $ano)` --> Los valores. Los textos van entre comillas simples `' '`, los numeros NO.

Fijate que NO ponemos el `id` porque es AUTO_INCREMENT: MySQL lo genera solo.

---

**Si el INSERT va bien:**
```php
header("Location: equipos.php?msg=" . urlencode("Club registrado correctamente."));
exit();
```
Redirige a la lista de equipos con mensaje de exito.

**Si falla:**
```php
$error = "Error SQL: " . mysqli_error($conexion);
```
Muestra el error de MySQL. Puede fallar por ejemplo si intentamos crear un equipo con un nombre que ya existe (porque `nombre` es UNIQUE en la BD).

---

**El formulario HTML:**

```html
<input type="number" name="ano_fundacion" min="1850" max="<?php echo date('Y'); ?>" required>
```

- `type="number"` --> Solo permite escribir numeros
- `min="1850"` --> No puede ser menor que 1850
- `max="<?php echo date('Y'); ?>"` --> No puede ser mayor que el ano actual
- `required` --> El campo es obligatorio (el navegador no deja enviar si esta vacio)

Estas validaciones son del NAVEGADOR (HTML5). Son una ayuda visual, pero NO son seguras por si solas porque se pueden saltar. Por eso tambien validamos en PHP.

---

### Posibles preguntas del profe:

**P: Por que el id no aparece en el INSERT?**
R: Porque es AUTO_INCREMENT. MySQL le asigna un numero automaticamente cada vez que se inserta una fila nueva.

**P: Por que los textos van entre comillas en el VALUES y los numeros no?**
R: Porque SQL diferencia entre cadenas de texto (van entre comillas) y numeros (van sin comillas). Si pones comillas a un numero, SQL lo interpreta como texto.

**P: Para que sirve el atributo required en el HTML?**
R: Para que el navegador no permita enviar el formulario si ese campo esta vacio. Es una validacion del lado del cliente (navegador), pero siempre se complementa con validacion en PHP (servidor).

---
---

## 10. editar_equipo.php

Formulario para MODIFICAR un equipo existente. Muy similar a crear_equipo.php pero con diferencias clave.

### El codigo completo:

```php
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Acceso denegado."));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id == 0) { header("Location: error.php?msg=" . urlencode("ID invalido.")); exit(); }

$res = mysqli_query($conexion, "SELECT * FROM equipos WHERE id = $id");
if (mysqli_num_rows($res) == 0) { header("Location: error.php?msg=" . urlencode("Equipo no encontrado.")); exit(); }
$equipo = mysqli_fetch_assoc($res);

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre  = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $ciudad  = mysqli_real_escape_string($conexion, trim($_POST['ciudad']));
    $estadio = mysqli_real_escape_string($conexion, trim($_POST['estadio']));
    $ano     = (int)$_POST['ano_fundacion'];

    if (empty($nombre) || empty($ciudad) || empty($estadio)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql = "UPDATE equipos SET nombre='$nombre', ciudad='$ciudad', estadio='$estadio', ano_fundacion=$ano WHERE id=$id";
        if (mysqli_query($conexion, $sql)) {
            header("Location: equipos.php?msg=" . urlencode("Club actualizado correctamente."));
            exit();
        } else {
            $error = "Error SQL: " . mysqli_error($conexion);
        }
    }
}
?>
<?php include 'header.php'; ?>

<h2>Editar Club: <?php echo htmlspecialchars($equipo['nombre']); ?></h2>
<div class="formulario">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <form method="POST" action="editar_equipo.php?id=<?php echo $id; ?>">
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($equipo['nombre']); ?>" required>
        <input type="text" name="ciudad" value="<?php echo htmlspecialchars($equipo['ciudad']); ?>" required>
        <input type="text" name="estadio" value="<?php echo htmlspecialchars($equipo['estadio']); ?>" required>
        <input type="number" name="ano_fundacion" value="<?php echo $equipo['ano_fundacion']; ?>" required>
        <input type="submit" class="btn" value="Guardar Cambios">
    </form>
</div>

<?php include 'footer.php'; ?>
```

### Diferencias con crear_equipo.php:

**1. Necesita cargar los datos actuales ANTES de mostrar el formulario:**

```php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id == 0) { header("Location: error.php?msg=..."); exit(); }

$res = mysqli_query($conexion, "SELECT * FROM equipos WHERE id = $id");
if (mysqli_num_rows($res) == 0) { header("Location: error.php?msg=..."); exit(); }
$equipo = mysqli_fetch_assoc($res);
```

Primero recoge el ID de la URL (`editar_equipo.php?id=5`).
Luego busca ese equipo en la BD.
Si no existe, manda a la pagina de error.
Si existe, guarda los datos en `$equipo` para rellenar el formulario.

Hay TRES comprobaciones de seguridad antes de llegar al formulario:
1. Es admin?
2. El ID es valido (no es 0)?
3. El equipo existe en la BD?

---

**2. El formulario viene PRE-RELLENADO:**

```html
<input type="text" name="nombre" value="<?php echo htmlspecialchars($equipo['nombre']); ?>" required>
```

El atributo `value="..."` hace que el campo aparezca con el dato actual del equipo. Asi el admin ve los datos actuales y solo cambia lo que quiera. En crear_equipo.php los campos estan vacios.

---

**3. Usa UPDATE en vez de INSERT:**

```sql
UPDATE equipos SET nombre='$nombre', ciudad='$ciudad', estadio='$estadio', ano_fundacion=$ano WHERE id=$id
```

- `UPDATE equipos` --> Modificar una fila existente en la tabla equipos
- `SET nombre='...'` --> Los nuevos valores
- `WHERE id=$id` --> MUY IMPORTANTE: sin el WHERE se actualizarian TODOS los equipos. El WHERE limita a solo la fila con ese ID.

---

**4. El action del formulario incluye el ID:**

```html
<form method="POST" action="editar_equipo.php?id=<?php echo $id; ?>">
```

Cuando el formulario se envia (POST), la URL sigue teniendo el `?id=5`. Asi PHP sabe QUE equipo esta editando. El ID viaja por GET (URL) y los datos del formulario por POST (cuerpo).

---

### Posibles preguntas del profe:

**P: Por que el WHERE es tan importante en el UPDATE?**
R: Sin el WHERE, la consulta cambiaria TODOS los equipos de la tabla, no solo el que queremos editar. Seria un desastre.

**P: Por que se usa GET para el ID y POST para los datos?**
R: El ID identifica QUE equipo editar y va en la URL para que sea facil de pasar entre paginas. Los datos del formulario (nombre, ciudad...) van por POST porque es mas seguro y pueden ser mas largos.

**P: Por que hay que buscar el equipo en la BD antes de mostrar el formulario?**
R: Para rellenar los campos con los datos actuales. Si el usuario va a editar el FC Barcelona, los campos deben mostrar "FC Barcelona", "Barcelona", "Camp Nou", etc. Y tambien para verificar que el equipo realmente existe.

---
---

## 11. borrar_equipo.php

Este archivo NO muestra nada en pantalla. Solo ejecuta una accion (borrar) y redirige a otra pagina. Es un archivo de "accion pura".

### El codigo completo:

```php
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Solo los administradores pueden borrar datos."));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0 && mysqli_query($conexion, "DELETE FROM equipos WHERE id = $id")) {
    header("Location: equipos.php?msg=" . urlencode("Equipo eliminado correctamente."));
} else {
    header("Location: error.php?msg=" . urlencode("Fallo al eliminar: " . mysqli_error($conexion)));
}
exit();
?>
```

### Linea por linea:

**Proteccion de admin (lineas 5-8):**

```php
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Solo los administradores pueden borrar datos."));
    exit();
}
```

Misma proteccion que en crear_equipo.php y editar_equipo.php. Si alguien que NO es admin intenta acceder a esta URL directamente (por ejemplo escribiendo `borrar_equipo.php?id=3` en el navegador), lo manda a error.php con un mensaje.

---

**Recoger el ID del equipo a borrar:**

```php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
```

El ID llega por la URL (metodo GET). Por ejemplo: `borrar_equipo.php?id=5`. Se convierte a entero con `(int)` por seguridad. Si no viene ningun ID, vale 0.

---

**Ejecutar el DELETE y redirigir:**

```php
if ($id > 0 && mysqli_query($conexion, "DELETE FROM equipos WHERE id = $id")) {
    header("Location: equipos.php?msg=" . urlencode("Equipo eliminado correctamente."));
} else {
    header("Location: error.php?msg=" . urlencode("Fallo al eliminar: " . mysqli_error($conexion)));
}
```

Hay DOS condiciones que deben cumplirse para borrar:
1. `$id > 0` --> Que el ID sea valido (mayor que 0)
2. `mysqli_query(...)` --> Que la consulta DELETE se ejecute correctamente

Si las dos se cumplen: redirige a equipos.php con un mensaje de exito.
Si alguna falla: redirige a error.php con el mensaje de error de MySQL.

**Importante:** El `&&` (AND logico) evalua de izquierda a derecha. Si `$id` es 0, PHP ni siquiera ejecuta el `mysqli_query()` (esto se llama "evaluacion de cortocircuito"). Asi se evita ejecutar `DELETE FROM equipos WHERE id = 0` que no borraria nada pero seria una consulta innecesaria.

---

**`exit()` final:**

Despues de hacer `header("Location: ...")` SIEMPRE hay que poner `exit()`. Sin el, PHP sigue ejecutando el resto del codigo aunque el navegador ya este redirigiendo.

---

### Posibles preguntas del profe:

**P: Por que este archivo no tiene HTML ni include de header/footer?**
R: Porque no muestra nada en pantalla. Solo hace una accion (borrar de la base de datos) y redirige inmediatamente a otra pagina. No necesita interfaz visual.

**P: Que pasa si alguien pone un ID que no existe en la URL?**
R: La consulta DELETE se ejecuta pero no borra nada (no hay filas con ese ID). MySQL no da error, simplemente afecta a 0 filas. El usuario veria el mensaje de "Equipo eliminado correctamente" aunque no se borro nada real.

**P: Que pasa si intentas borrar un equipo que tiene partidos asociados?**
R: Si hay partidos en la tabla `partidos` que referencian ese equipo (como local_id o visitante_id), MySQL dara un error de clave foranea (foreign key constraint) y el borrado fallara. Entonces redirige a error.php con el mensaje de MySQL.

---
---

## 12. partidos.php

Pagina de LECTURA de partidos. Mas compleja que equipos.php porque tiene filtros y usa JOIN.

### El codigo completo:

```php
<?php
session_start();
include 'config.php';

$jornada = isset($_GET['jornada']) ? (int)$_GET['jornada'] : 0;
$orden   = isset($_GET['orden']) ? $_GET['orden'] : 'fecha_desc';

$condicion = '';
if ($jornada > 0) {
    $condicion = "WHERE p.jornada = $jornada";
}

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

$consulta = "SELECT p.*, el.nombre AS local_nombre, ev.nombre AS visitante_nombre
             FROM partidos p
             INNER JOIN equipos el ON p.local_id = el.id
             INNER JOIN equipos ev ON p.visitante_id = ev.id
             $condicion ORDER BY $orden_sql";

$resultado = mysqli_query($conexion, $consulta);
?>
<?php include 'header.php'; ?>
<!-- ... HTML con filtros y tabla ... -->
<?php include 'footer.php'; ?>
```

### Linea por linea:

**Recoger los filtros:**

```php
$jornada = isset($_GET['jornada']) ? (int)$_GET['jornada'] : 0;
$orden   = isset($_GET['orden']) ? $_GET['orden'] : 'fecha_desc';
```

Dos filtros vienen de la URL:
- `jornada` --> Un numero (1-38). Si no se pone, vale 0 y se muestran todas las jornadas.
- `orden` --> Un texto que dice como ordenar los resultados. Por defecto es 'fecha_desc' (fecha descendente = los mas recientes primero).

---

**El switch para la ordenacion:**

```php
switch ($orden) {
    case 'fecha_asc':
        $orden_sql = "p.fecha ASC";
        break;
    case 'jornada_asc':
        $orden_sql = "p.jornada ASC";
        break;
    ...
    default:
        $orden_sql = "p.fecha DESC";
        break;
}
```

El `switch` es como un "menu de opciones". Segun el valor de `$orden`, elige que texto SQL usar para el ORDER BY.

- `ASC` = Ascendente (de menor a mayor, de antigua a nueva)
- `DESC` = Descendente (de mayor a menor, de nueva a antigua)
- `default` = Si el valor no coincide con ninguna opcion, usa este (fecha descendente)
- `break` = OBLIGATORIO. Sin el, PHP seguiria ejecutando el siguiente case. Es un error clasico olvidar el break.

El `p.` delante de `fecha` y `jornada` es porque estamos usando ALIAS en la consulta. `p` es el alias de la tabla `partidos`.

---

**LA CONSULTA CON JOIN (la mas compleja del proyecto):**

```sql
SELECT p.*, el.nombre AS local_nombre, ev.nombre AS visitante_nombre
FROM partidos p
INNER JOIN equipos el ON p.local_id = el.id
INNER JOIN equipos ev ON p.visitante_id = ev.id
```

Esta es la parte que mas puede preguntar el profe. Vamos paso a paso:

**El problema:** La tabla `partidos` guarda `local_id = 1` y `visitante_id = 2`, pero eso son solo NUMEROS. Nosotros queremos mostrar "FC Barcelona" y "Real Madrid", que estan en la tabla `equipos`.

**La solucion: JOIN.** Un JOIN une dos tablas por una columna en comun.

Desglose:
- `FROM partidos p` --> La tabla principal es `partidos`. Le ponemos el alias `p` para no escribir "partidos" cada vez.

- `INNER JOIN equipos el ON p.local_id = el.id` --> Unimos la tabla `equipos` (alias `el` = equipo local) con la condicion de que el `local_id` del partido coincida con el `id` del equipo.

- `INNER JOIN equipos ev ON p.visitante_id = ev.id` --> Hacemos lo MISMO para el visitante (alias `ev` = equipo visitante).

- `p.*` --> Selecciona TODAS las columnas de partidos
- `el.nombre AS local_nombre` --> Coge el nombre del equipo local y lo renombra a "local_nombre"
- `ev.nombre AS visitante_nombre` --> Coge el nombre del equipo visitante y lo renombra a "visitante_nombre"

**Ejemplo visual:**

Tabla partidos: `id=1, local_id=1, visitante_id=2, goles_local=3, goles_visitante=1`
Tabla equipos: `id=1, nombre="FC Barcelona"` y `id=2, nombre="Real Madrid"`

Con el JOIN, el resultado es:
`id=1, local_id=1, visitante_id=2, goles_local=3, goles_visitante=1, local_nombre="FC Barcelona", visitante_nombre="Real Madrid"`

---

**Mostrar la fecha:**
```php
<?php echo date("d/m/Y", strtotime($f['fecha'])); ?>
```

- La BD guarda la fecha como `2005-08-27` (formato americano: ano-mes-dia)
- `strtotime()` convierte ese texto a un "timestamp" (numero de segundos desde 1970)
- `date("d/m/Y", ...)` lo convierte al formato europeo: `27/08/2005`

---

**El confirm de JavaScript al borrar:**
```php
onclick="return confirm('Borrar este resultado?');"
```
Igual que en equipos.php: muestra una ventana de confirmacion antes de borrar.

---

### Posibles preguntas del profe:

**P: Que es un INNER JOIN y para que sirve?**
R: Une dos tablas por una columna en comun. Aqui unimos partidos con equipos para obtener los NOMBRES de los equipos en vez de solo sus IDs.

**P: Por que se hace JOIN dos veces?**
R: Porque cada partido tiene DOS equipos: local y visitante. Necesitamos buscar el nombre del equipo local (primer JOIN) y el nombre del equipo visitante (segundo JOIN).

**P: Que son los alias (p, el, ev) en SQL?**
R: Son nombres cortos para las tablas. En vez de escribir `partidos.local_id` escribimos `p.local_id`. Es mas comodo y ademas NECESARIO cuando usamos la misma tabla dos veces (equipos se usa como `el` y como `ev`).

**P: Que es un switch y en que se diferencia del if?**
R: Un switch compara UNA variable con MULTIPLES valores posibles. Es mas limpio que escribir muchos if/elseif cuando comparas la misma variable.

**P: Que pasa si no pones break en un case del switch?**
R: PHP sigue ejecutando el siguiente case aunque no coincida. Es un error muy comun que se llama "fall-through".

---
---

## 13. crear_partido.php

Formulario para registrar un partido nuevo. Similar a crear_equipo.php pero con selects para elegir equipos.

### El codigo completo:

```php
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Area restringida. Solo administradores."));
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
<div class="formulario">
    <?php if($error) echo "<div class='error-msg'>$error</div>"; ?>
    <form method="POST" action="crear_partido.php">
        <label>Jornada (1-38):</label>
        <input type="number" name="jornada" min="1" max="38" required>
        <label>Fecha del Partido:</label>
        <input type="date" name="fecha" required>

        <label>Equipo Local:</label>
        <select name="local_id" required>
            <option value="">-- Seleccionar local --</option>
            <?php while ($eq = mysqli_fetch_assoc($equipos)): ?>
            <option value="<?php echo $eq['id']; ?>"><?php echo htmlspecialchars($eq['nombre']); ?></option>
            <?php endwhile; ?>
        </select>
        <label>Goles Local:</label>
        <input type="number" name="goles_local" min="0" value="0" required>

        <label>Equipo Visitante:</label>
        <select name="visitante_id" required>
            <option value="">-- Seleccionar visitante --</option>
            <?php mysqli_data_seek($equipos, 0); while ($eq = mysqli_fetch_assoc($equipos)): ?>
            <option value="<?php echo $eq['id']; ?>"><?php echo htmlspecialchars($eq['nombre']); ?></option>
            <?php endwhile; ?>
        </select>
        <label>Goles Visitante:</label>
        <input type="number" name="goles_visitante" min="0" value="0" required>

        <input type="submit" class="btn btn-amarillo" value="Registrar Partido">
    </form>
</div>

<?php include 'footer.php'; ?>
```

### Linea por linea:

**Cargar la lista de equipos ANTES del formulario:**

```php
$equipos = mysqli_query($conexion, "SELECT id, nombre FROM equipos ORDER BY nombre");
```

Hacemos un SELECT de todos los equipos para poder llenar los `<select>` del formulario. Se ejecuta ANTES de comprobar si es POST o GET, porque el formulario siempre necesita mostrar la lista de equipos.

---

**La validacion especial de partidos:**

```php
if ($local_id == $visitante_id) {
    $error = "El equipo local y visitante no pueden ser el mismo.";
}
```

Un equipo no puede jugar contra si mismo. Si el admin selecciona "FC Barcelona" como local Y como visitante, muestra error.

---

**Los `<select>` con datos de la BD:**

```php
<select name="local_id" required>
    <option value="">-- Seleccionar local --</option>
    <?php while ($eq = mysqli_fetch_assoc($equipos)): ?>
    <option value="<?php echo $eq['id']; ?>"><?php echo htmlspecialchars($eq['nombre']); ?></option>
    <?php endwhile; ?>
</select>
```

Esto genera un desplegable HTML con TODOS los equipos:
1. La primera opcion `value=""` es el texto por defecto ("Seleccionar local"). Como esta vacio, si no seleccionan nada el `required` lo bloquea.
2. El while recorre los equipos uno a uno.
3. Cada equipo genera un `<option>` con su ID como valor y su nombre como texto visible.
4. Cuando el admin selecciona "FC Barcelona", el formulario envia `local_id=1`.

---

**`mysqli_data_seek($equipos, 0);`**

ESTA ES UNA LINEA IMPORTANTE. El resultado `$equipos` ya se recorrio entero con el while del primer select (equipo local). El cursor esta al final. Para usar el MISMO resultado en el segundo select (equipo visitante), necesitamos "rebobinar" al principio. Es como rebobinar una cinta de casete al principio para escucharla otra vez.

Sin esta linea, el segundo select estaria vacio porque ya no hay mas filas que leer.

---

### Posibles preguntas del profe:

**P: Que hace mysqli_data_seek($equipos, 0)?**
R: Rebobina el resultado de la consulta al principio (posicion 0). Es necesario porque ya lo recorrimos una vez para el primer select, y necesitamos recorrerlo otra vez para el segundo.

**P: Que es un `<select>` y como se relaciona con PHP?**
R: Es un desplegable HTML. PHP genera las opciones dinamicamente desde la BD. Cuando se envia el formulario, PHP recibe el VALUE de la opcion seleccionada (que es el ID del equipo).

**P: Por que se valida que el equipo local y visitante no sean el mismo?**
R: Porque un equipo no puede jugar contra si mismo. Es una regla de negocio del futbol.

---
---

## 14. editar_partido.php

Formulario para MODIFICAR un partido existente. Combina conceptos de editar_equipo.php y crear_partido.php.

### Diferencias clave con crear_partido.php:

**1. Carga los datos del partido actual:**
```php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res_p = mysqli_query($conexion, "SELECT * FROM partidos WHERE id = $id");
$partido = mysqli_fetch_assoc($res_p);
```

**2. Los campos vienen PRE-RELLENADOS:**
```html
<input type="number" name="jornada" value="<?php echo $partido['jornada']; ?>" required>
<input type="date" name="fecha" value="<?php echo $partido['fecha']; ?>" required>
```

**3. Los select marcan el equipo que ya estaba seleccionado:**
```php
<option value="<?php echo $eq['id']; ?>" <?php if($eq['id']==$partido['local_id']) echo 'selected'; ?>>
```

El `selected` es un atributo HTML que hace que una opcion del select venga PRE-SELECCIONADA. El if compara: es el ID de este equipo igual al local_id del partido? Si es asi, aniade `selected`.

**4. Usa UPDATE en vez de INSERT:**
```sql
UPDATE partidos SET jornada=$jornada, fecha='$fecha', local_id=$local_id, visitante_id=$visitante_id, goles_local=$goles_local, goles_visitante=$goles_visitante WHERE id=$id
```

**5. Usa mysqli_data_seek DOS veces** porque hay dos selects Y se recorren al cargar:
```php
<?php mysqli_data_seek($equipos, 0); while ($eq = mysqli_fetch_assoc($equipos)): ?>
```
Una vez para el select del equipo local, otra para el del visitante.

---

### Posibles preguntas del profe:

**P: Que hace el atributo "selected" en un option?**
R: Hace que esa opcion aparezca seleccionada por defecto en el desplegable. Lo usamos para que al editar un partido, los equipos que ya estaban aparezcan seleccionados.

**P: Por que el formulario action tiene ?id= en la URL?**
R: Para que cuando se envie el POST, PHP sepa QUE partido esta editando. El ID viaja por la URL (GET) y los datos nuevos por el formulario (POST).

---
---

## 15. borrar_partido.php

Identico en estructura a borrar_equipo.php. Solo cambia la tabla.

### El codigo completo:

```php
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: error.php?msg=" . urlencode("Operacion no autorizada."));
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0 && mysqli_query($conexion, "DELETE FROM partidos WHERE id = $id")) {
    header("Location: partidos.php?msg=" . urlencode("Partido eliminado del archivo."));
} else {
    header("Location: error.php?msg=" . urlencode("Fallo al eliminar: " . mysqli_error($conexion)));
}
exit();
?>
```

Es EXACTAMENTE la misma logica que borrar_equipo.php:
1. Verificar que es admin
2. Recoger ID de la URL
3. Ejecutar DELETE
4. Redirigir a partidos.php (exito) o error.php (fallo)

La unica diferencia es que borra de la tabla `partidos` en vez de `equipos`, y redirige a `partidos.php` en vez de `equipos.php`.

---
---

## 16. error.php

Pagina generica para mostrar cualquier mensaje de error.

### El codigo completo:

```php
<?php include 'header.php'; ?>

<h2>Aviso del Sistema</h2>
<div class="formulario">
    <div class="error-msg">
        <?php echo isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : "Error inesperado."; ?>
    </div>
    <br>
    <a href="index.php" class="btn">Volver al Inicio</a>
</div>

<?php include 'footer.php'; ?>
```

### Linea por linea:

**`<?php echo isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : "Error inesperado."; ?>`**

Otro operador ternario:
- Si existe el parametro `msg` en la URL --> lo muestra (con htmlspecialchars para seguridad)
- Si no existe --> muestra un mensaje generico "Error inesperado"

**`htmlspecialchars()`** es MUY IMPORTANTE aqui. Como el mensaje viene de la URL, alguien podria escribir:
`error.php?msg=<script>alert('hack')</script>`
Sin htmlspecialchars, se ejecutaria ese JavaScript. Con el, se muestra como texto inofensivo.

---

**Nota:** Este archivo NO tiene `session_start()` ni `include 'config.php'` porque NO necesita la sesion ni la base de datos. Solo muestra un mensaje y un boton para volver.

Pero SI funciona el menu de navegacion porque `header.php` tiene su propio `session_start()` (con la comprobacion de `session_status()`).

---

### Posibles preguntas del profe:

**P: Por que se usa htmlspecialchars al mostrar el mensaje de error?**
R: Porque el mensaje viene de la URL y un usuario malicioso podria meter codigo HTML o JavaScript. htmlspecialchars convierte los caracteres peligrosos en texto inofensivo.

**P: Por que este archivo no tiene session_start()?**
R: Porque no necesita acceder a los datos de sesion directamente. El header.php que incluye ya se encarga de iniciar la sesion si es necesario.

---
---

## RESUMEN: Patron que se repite en TODOS los archivos

```
1. session_start()                    --> Iniciar sesion
2. include 'config.php'              --> Conectar a la BD
3. Verificar permisos (si es admin)  --> Proteccion
4. if (POST) { procesar datos }      --> Logica del formulario
5. include 'header.php'              --> Abrir HTML
6. HTML + PHP embebido               --> Mostrar contenido
7. include 'footer.php'              --> Cerrar HTML
```

**Funciones PHP que DEBES conocer:**

| Funcion | Para que sirve |
|---------|---------------|
| `mysqli_connect()` | Conectar con MySQL |
| `mysqli_query()` | Ejecutar una consulta SQL |
| `mysqli_fetch_assoc()` | Sacar UNA fila del resultado como array |
| `mysqli_num_rows()` | Contar cuantas filas devolvio una consulta |
| `mysqli_real_escape_string()` | Proteger contra inyeccion SQL |
| `mysqli_error()` | Obtener el texto del error de MySQL |
| `mysqli_data_seek()` | Rebobinar un resultado al principio |
| `session_start()` | Iniciar la sesion |
| `session_unset()` | Vaciar las variables de sesion |
| `session_destroy()` | Destruir la sesion |
| `password_hash()` | Encriptar una contrasena |
| `password_verify()` | Comprobar si una contrasena coincide con un hash |
| `header("Location: ...")` | Redirigir a otra pagina |
| `htmlspecialchars()` | Proteger contra XSS |
| `urlencode()` | Codificar texto para URLs |
| `trim()` | Quitar espacios al principio y al final |
| `empty()` | Comprobar si una variable esta vacia |
| `isset()` | Comprobar si una variable existe |
| `date()` | Obtener fecha/hora actual |
| `strtotime()` | Convertir texto de fecha a timestamp |

**Operaciones SQL que DEBES conocer:**

| SQL | Para que sirve | Ejemplo |
|-----|---------------|---------|
| `SELECT` | Leer datos | `SELECT * FROM equipos WHERE id = 5` |
| `INSERT INTO` | Crear datos nuevos | `INSERT INTO equipos (nombre) VALUES ('Betis')` |
| `UPDATE SET` | Modificar datos existentes | `UPDATE equipos SET nombre='Betis' WHERE id=5` |
| `DELETE FROM` | Borrar datos | `DELETE FROM equipos WHERE id = 5` |
| `COUNT(*)` | Contar filas | `SELECT COUNT(*) FROM equipos` |
| `LIKE '%..%'` | Busqueda parcial | `WHERE nombre LIKE '%Madrid%'` |
| `INNER JOIN` | Unir dos tablas | `FROM partidos p INNER JOIN equipos e ON p.local_id = e.id` |
| `ORDER BY` | Ordenar resultados | `ORDER BY nombre ASC` |
