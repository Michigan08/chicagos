
<?php
session_start();

require_once "conexion.php";

// Solo aceptar envíos POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$correo = trim($_POST["correo"] ?? "");
$password = $_POST["password"] ?? "";

if ($correo === "" || $password === "") {
    header("Location: index.php?error=campos");
    exit;
}

try {
    // Buscar al usuario por su correo.
    $consulta = $conexion->prepare(
        "SELECT id, nombre, correo, password, rol
         FROM usuarios
         WHERE correo = ?
         LIMIT 1"
    );

    $consulta->execute([$correo]);
    $usuario = $consulta->fetch();

    // Comprobar que la cuenta existe y la contraseña coincide.
    if (!$usuario || !password_verify($password, $usuario["password"])) {
        header("Location: index.php?error=credenciales");
        exit;
    }

    // Consultar si el negocio está abierto.
    $consultaEstado = $conexion->prepare(
        "SELECT negocio_abierto
         FROM configuracion
         WHERE id = 1
         LIMIT 1"
    );

    $consultaEstado->execute();
    $configuracion = $consultaEstado->fetch();

    if (!$configuracion) {
        header("Location: index.php?error=configuracion");
        exit;
    }

    // Si está cerrado, solamente puede entrar el administrador.
    if ((int)$configuracion["negocio_abierto"] === 0
        && $usuario["rol"] !== "admin") {
        header("Location: index.php?error=cerrado");
        exit;
    }

    // Crear una sesión segura.
    session_regenerate_id(true);

    $_SESSION["usuario_id"] = $usuario["id"];
    $_SESSION["nombre"] = $usuario["nombre"];
    $_SESSION["correo"] = $usuario["correo"];
    $_SESSION["rol"] = $usuario["rol"];

    // Redirigir según el perfil.
    if ($usuario["rol"] === "admin") {
        header("Location: admin/index.php");
        exit;
    }

    header("Location: usuario/index.php");
    exit;

} catch (PDOException $e) {
    header("Location: index.php?error=servidor");
    exit;
}
