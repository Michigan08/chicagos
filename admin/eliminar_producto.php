
<?php
session_start();

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu_admin.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: menu_admin.php?mensaje=error");
    exit;
}

try {

    // Buscar el producto antes de eliminarlo
    $consulta = $conexion->prepare(
        "SELECT imagen FROM productos WHERE id = ?"
    );

    $consulta->execute([$id]);
    $producto = $consulta->fetch();

    if (!$producto) {
        header("Location: menu_admin.php?mensaje=error");
        exit;
    }

    // Eliminar de la base de datos
    $eliminar = $conexion->prepare(
        "DELETE FROM productos WHERE id = ?"
    );

    $eliminar->execute([$id]);

    // Eliminar la fotografía del servidor
    $imagen = $producto["imagen"];

    // Solo borrar archivos dentro de img/productos
    if (
        strpos($imagen, "productos/") === 0 &&
        basename($imagen) === substr($imagen, strlen("productos/"))
    ) {
        $rutaImagen = __DIR__ . "/../img/" . $imagen;

        if (is_file($rutaImagen)) {
            unlink($rutaImagen);
        }
    }

    header("Location: menu_admin.php?mensaje=eliminado");
    exit;

} catch (PDOException $e) {

    header("Location: menu_admin.php?mensaje=error");
    exit;
}
