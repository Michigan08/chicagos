
<?php
session_start();

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../conexion.php";

function volverConError() {
    header("Location: menu_admin.php?mensaje=error");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    volverConError();
}

$nombre = trim($_POST["nombre"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");
$ingredientes = trim($_POST["ingredientes"] ?? "");
$precio = $_POST["precio"] ?? "";
$comentario = trim($_POST["comentario"] ?? "");

if (
    $nombre === "" ||
    $categoria === "" ||
    $ingredientes === "" ||
    !is_numeric($precio) ||
    (float)$precio < 0 ||
    !isset($_FILES["imagen"]) ||
    $_FILES["imagen"]["error"] !== UPLOAD_ERR_OK
) {
    volverConError();
}

$archivo = $_FILES["imagen"];

if ($archivo["size"] > 4 * 1024 * 1024) {
    volverConError();
}

$tiposPermitidos = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

$finfo = new finfo(FILEINFO_MIME_TYPE);
$tipo = $finfo->file($archivo["tmp_name"]);

if (!isset($tiposPermitidos[$tipo])) {
    volverConError();
}

$carpeta = "../img/productos/";

if (!is_dir($carpeta) && !mkdir($carpeta, 0755, true)) {
    volverConError();
}

$nombreImagen = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipo];
$rutaImagen = $carpeta . $nombreImagen;

if (!move_uploaded_file($archivo["tmp_name"], $rutaImagen)) {
    volverConError();
}

try {
    $imagen = "productos/" . $nombreImagen;

    $sql = "INSERT INTO productos
            (nombre, categoria, ingredientes, precio, comentario, imagen, disponible)
            VALUES
            (:nombre, :categoria, :ingredientes, :precio, :comentario, :imagen, 1)";

    $consulta = $conexion->prepare($sql);

    $consulta->execute([
        ":nombre" => $nombre,
        ":categoria" => $categoria,
        ":ingredientes" => $ingredientes,
        ":precio" => $precio,
        ":comentario" => $comentario !== "" ? $comentario : null,
        ":imagen" => $imagen
    ]);

    header("Location: menu_admin.php?mensaje=creado");
    exit;

} catch (PDOException $e) {
    if (is_file($rutaImagen)) {
        unlink($rutaImagen);
    }

    volverConError();
}
