
<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$password = $_POST["password"] ?? "";
$confirmar = $_POST["confirmar"] ?? "";

if ($nombre === "" || $correo === "" || $password === "" || $confirmar === "") {
    header("Location: index.php?error=registro_campos");
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?error=correo");
    exit;
}

if ($password !== $confirmar) {
    header("Location: index.php?error=password");
    exit;
}

if (strlen($password) < 8) {
    header("Location: index.php?error=password_corto");
    exit;
}

try {
    $consulta = $conexion->prepare(
        "INSERT INTO usuarios (nombre, correo, password, rol)
         VALUES (?, ?, ?, 'usuario')"
    );

    $consulta->execute([
        $nombre,
        $correo,
        password_hash($password, PASSWORD_DEFAULT)
    ]);

    header("Location: index.php?registro=exitoso");
    exit;

} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        header("Location: index.php?error=correo_existe");
        exit;
    }

    header("Location: index.php?error=servidor");
    exit;
}
