
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=utf-8");

if (
    !isset($_SESSION["usuario_id"]) ||
    ($_SESSION["rol"] ?? "") !== "usuario"
) {
    http_response_code(401);
    echo json_encode([
        "ok" => false,
        "mensaje" => "Sesión no válida."
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "ok" => false,
        "mensaje" => "Método no permitido."
    ]);
    exit;
}

require_once __DIR__ . "/../../conexion.php";

$juego = $_POST["juego"] ?? "";
$puntos = filter_var(
    $_POST["puntos"] ?? null,
    FILTER_VALIDATE_INT
);

$juegosPermitidos = [
    "dino_runner",
    "hamburguesas",
    "memoria",
    "objetivos"
];

if (
    !in_array($juego, $juegosPermitidos, true) ||
    $puntos === false ||
    $puntos < 1 ||
    $puntos > 100000
) {
    http_response_code(400);
    echo json_encode([
        "ok" => false,
        "mensaje" => "Puntuación no válida."
    ]);
    exit;
}

try {
    $consulta = $conexion->prepare("
        INSERT INTO puntajes (usuario_id, juego, puntos)
        VALUES (:usuario_id, :juego, :puntos)

        ON DUPLICATE KEY UPDATE
            fecha = IF(
                VALUES(puntos) > puntos,
                CURRENT_TIMESTAMP,
                fecha
            ),
            puntos = GREATEST(puntos, VALUES(puntos))
    ");

    $consulta->execute([
        ":usuario_id" => (int) $_SESSION["usuario_id"],
        ":juego" => $juego,
        ":puntos" => $puntos
    ]);

    // Consultar el récord actualizado de este juego
    $consultaRecord = $conexion->prepare("
        SELECT puntos
        FROM puntajes
        WHERE usuario_id = :usuario_id
          AND juego = :juego
    ");

    $consultaRecord->execute([
        ":usuario_id" => (int) $_SESSION["usuario_id"],
        ":juego" => $juego
    ]);

    $record = (int) $consultaRecord->fetchColumn();

    // Calcular el puntaje general del jugador
    $consultaTotal = $conexion->prepare("
        SELECT COALESCE(SUM(puntos), 0)
        FROM puntajes
        WHERE usuario_id = :usuario_id
    ");

    $consultaTotal->execute([
        ":usuario_id" => (int) $_SESSION["usuario_id"]
    ]);

    $total = (int) $consultaTotal->fetchColumn();

    echo json_encode([
        "ok" => true,
        "record" => $record,
        "total" => $total,
        "mensaje" => "Récord procesado correctamente."
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "ok" => false,
        "mensaje" => "No se pudo guardar el récord."
    ]);
}
