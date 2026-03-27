PROYECTO: Archivo Histórico de Fútbol Profesional (2005-2010)
Autor: Josther Ozuna

DESCRIPCIÓN GENERAL
-------------------
Aplicación web de consulta y gestión de resultados y equipos históricos (basada proceduralmente en PHP/MySQLi).
Cuenta con una estética simple, tabular y limpia inspirada en grandes portales estadísticos como Arquero-Arba, centrando todo el protagonismo en los datos numéricos y de texto, siendo ideal para buscar info histórica con rapidez.

REQUISITOS TÉCNICOS CUMPLIDOS
-----------------------------
1. Base de datos con 4 tablas relacionadas (usuarios, equipos, jugadores, partidos).
2. Seguridad en contraseñas con password_hash().
3. Filtros básicos con mysqli_real_escape_string() (Enfoque manual/pedagógico).
4. Roles con Sistema de Sesiones (Admin y Lector).
5. CRUD completo para tablas principales.
6. Motor de búsqueda y ordenación para partidos y jornadas.

USUARIOS COMUNES (Base de Datos Semilla)
----------------------------------------
Contraseña Global de Prueba para los usuarios precreados: 12345678

- Nivel Administrador:
  Email: admin@archivo.es
  Pass: 12345678

- Nivel Lector (Consulta):
  Email: lector@archivo.es
  Pass: 12345678

INSTALACIÓN
-----------
1. Subir la carpeta contenida ("futbol_historico") a httdocs de XAMPP u otro root folder.
2. Ejecutar (Importar) el script "database.sql" en PHPMyAdmin o la consola MySQL.
3. Asegurarse de que "config.php" contiene las credenciales root correctas para conectar.
4. Navegar a /futbol_historico/index.php.
