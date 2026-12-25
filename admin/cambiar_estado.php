
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

try {
    $consulta = $conexion->query(
        "SELECT negocio_abierto FROM configuracion WHERE id = 1"
    );

    $configuracion = $consulta->fetch();

    if (!$configuracion) {
        throw new Exception("No existe la configuración del restaurante.");
    }

    $nuevoEstado = $configuracion["negocio_abierto"] ? 0 : 1;

    $actualizar = $conexion->prepare(
        "UPDATE configuracion
         SET negocio_abierto = :estado
         WHERE id = 1"
    );

    $actualizar->execute([
        ":estado" => $nuevoEstado
    ]);

    header("Location: index.php?estado=actualizado");
    exit;

} catch (Throwable $e) {
    header("Location: index.php?estado=error");
    exit;
}
