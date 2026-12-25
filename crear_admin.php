
<?php

require_once "conexion.php";

$nombre = "Administrador";
$correo = "admin@chicagos.com";
$password = password_hash("Chicago2026*", PASSWORD_DEFAULT);
$rol = "admin";

try {
    $consulta = $conexion->prepare(
        "INSERT INTO usuarios (nombre, correo, password, rol)
         VALUES (?, ?, ?, ?)"
    );

    $consulta->execute([
        $nombre,
        $correo,
        $password,
        $rol
    ]);

    echo "Administrador creado correctamente.";

} catch (PDOException $e) {
    echo "No se pudo crear. Comprueba si el correo ya existe.";
}
