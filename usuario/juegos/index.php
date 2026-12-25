
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["usuario_id"]) ||
    $_SESSION["rol"] !== "usuario"
) {
    header("Location: ../../index.php");
    exit;
}

require_once __DIR__ . "/../../conexion.php";

$usuarioId = (int) $_SESSION["usuario_id"];
$nombre = $_SESSION["nombre"] ?? "Jugador";

// Puntaje global del jugador actual
$consultaPuntaje = $conexion->prepare("
    SELECT COALESCE(SUM(puntos), 0) AS total
    FROM puntajes
    WHERE usuario_id = :usuario_id
");

$consultaPuntaje->execute([
    ":usuario_id" => $usuarioId
]);

$puntajeTotal = (int) $consultaPuntaje->fetch()["total"];

// Clasificación global: suma de todos los juegos
$consultaRanking = $conexion->query("
    SELECT
        u.id,
        u.nombre,
        COALESCE(SUM(p.puntos), 0) AS total
    FROM usuarios u
    LEFT JOIN puntajes p ON p.usuario_id = u.id
    WHERE u.rol = 'usuario'
    GROUP BY u.id, u.nombre
    ORDER BY total DESC, u.nombre ASC
    LIMIT 10
");

$ranking = $consultaRanking->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chicago's Arcade</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #100e0d;
            color: #f5f0e8;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 6%;
            background: #181512;
            border-bottom: 1px solid #382b1b;
            gap: 15px;
        }

        .logo {
            color: #dba33d;
            font-size: 23px;
            font-weight: bold;
        }

        .logo span {
            color: #f5f0e8;
        }

        .navegacion {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .navegacion a {
            color: #f5f0e8;
            text-decoration: none;
            padding: 10px 15px;
            border: 1px solid #51402a;
            border-radius: 8px;
            font-size: 14px;
        }

        .navegacion a:hover {
            background: #dba33d;
            color: #100e0d;
        }

        main {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            padding: 40px 0;
        }

        .bienvenida {
            background: linear-gradient(120deg, #261d15, #171310);
            border: 1px solid #49351f;
            border-radius: 18px;
            padding: 35px;
            margin-bottom: 30px;
        }

        .bienvenida h1 {
            font-size: clamp(28px, 5vw, 42px);
            color: #dba33d;
            margin-bottom: 12px;
        }

        .bienvenida p {
            color: #c9c0b5;
            line-height: 1.6;
        }

        .estadisticas {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .estadistica {
            background: #211b16;
            border: 1px solid #594329;
            border-radius: 12px;
            padding: 17px 22px;
            min-width: 180px;
        }

        .estadistica small {
            color: #aaa096;
        }

        .estadistica h2 {
            color: #dba33d;
            margin-top: 8px;
            font-size: 26px;
        }

        .titulo-seccion {
            margin: 35px 0 20px;
            font-size: 25px;
        }

        .juegos {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .juego {
            background: #1b1714;
            border: 1px solid #382b1b;
            border-radius: 15px;
            padding: 25px;
            transition: .2s;
        }

        .juego:hover {
            transform: translateY(-5px);
            border-color: #dba33d;
        }

        .juego .icono {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .juego h3 {
            color: #dba33d;
            font-size: 21px;
            margin-bottom: 10px;
        }

        .juego p {
            color: #bdb4a9;
            line-height: 1.5;
            min-height: 45px;
            margin-bottom: 20px;
        }

        .juego a {
            display: inline-block;
            text-decoration: none;
            background: #b72c27;
            color: white;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .juego a:hover {
            background: #d13a33;
        }

        .clasificacion {
            background: #1b1714;
            border: 1px solid #382b1b;
            border-radius: 15px;
            padding: 25px;
            margin-top: 35px;
        }

        .clasificacion h2 {
            color: #dba33d;
            margin-bottom: 20px;
        }

        .jugador {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #382b1b;
            gap: 12px;
        }

        .jugador:last-child {
            border-bottom: none;
        }

        .jugador.actual {
            background: #302316;
            border-radius: 8px;
        }

        .posicion {
            color: #dba33d;
            font-weight: bold;
            margin-right: 10px;
        }

        .puntos {
            color: #dba33d;
            font-weight: bold;
            white-space: nowrap;
        }

        footer {
            text-align: center;
            color: #81776c;
            padding: 30px 15px;
        }

        @media (max-width: 700px) {
            header {
                flex-direction: column;
            }

            main {
                width: 92%;
                padding-top: 25px;
            }

            .bienvenida {
                padding: 25px;
            }

            .juegos {
                grid-template-columns: 1fr;
            }

            .estadistica {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">
        CHICAGO'S <span>ARCADE</span>
    </div>

    <nav class="navegacion">
        <a href="../index.php">Volver al inicio</a>
        <a href="../../cerrar_sesion.php">Cerrar sesión</a>
    </nav>
</header>

<main>

    <section class="bienvenida">
        <h1>¡Hola, <?= htmlspecialchars($nombre) ?>! 🎮</h1>

        <p>
            Bienvenido a Chicago's Arcade.
            Juega, supera tus propios récords y demuestra
            quién es el mejor jugador.
        </p>

        <div class="estadisticas">
            <div class="estadistica">
                <small>Tu puntaje global</small>
                <h2>
                    <?= number_format($puntajeTotal) ?> pts
                </h2>
            </div>

            <div class="estadistica">
                <small>Juegos disponibles</small>
                <h2>4</h2>
            </div>
        </div>
    </section>

    <h2 class="titulo-seccion">🕹️ Nuestros juegos</h2>

    <section class="juegos">

        <article class="juego">
            <div class="icono">🦖</div>
            <h3>Dino Runner</h3>
            <p>
                Salta obstáculos y sobrevive el mayor tiempo posible.
            </p>
            <a href="dino_runner.php">Jugar ahora</a>
        </article>

        <article class="juego">
            <div class="icono">🍔</div>
            <h3>Atrapa la hamburguesa</h3>
            <p>
                Atrapa hamburguesas y evita los objetos peligrosos.
            </p>
            <a href="hamburguesas.php">Jugar ahora</a>
        </article>

        <article class="juego">
            <div class="icono">🧠</div>
            <h3>Sudoku de Chicago's</h3>
            <p>
                Encuentra todas las parejas y demuestra tu memoria.
            </p>
            <a href="memoria.php">Jugar ahora</a>
        </article>

        <article class="juego">
            <div class="icono">🔢</div>
            <h3>Desafio Matematico</h3>
            <p>
                Toca los objetivos antes de que desaparezcan.
            </p>
            <a href="objetivos.php">Jugar ahora</a>
        </article>

    </section>

    <section class="clasificacion">
        <h2>🏆 Clasificación global</h2>

        <?php if (count($ranking) > 0): ?>

            <?php foreach ($ranking as $posicion => $jugador): ?>

                <div class="jugador
                    <?= (int)$jugador["id"] === $usuarioId ? "actual" : "" ?>">

                    <div>
                        <span class="posicion">
                            #<?= $posicion + 1 ?>
                        </span>

                        <?= htmlspecialchars($jugador["nombre"]) ?>

                        <?php if ((int)$jugador["id"] === $usuarioId): ?>
                            <small> (Tú)</small>
                        <?php endif; ?>
                    </div>

                    <span class="puntos">
                        <?= number_format((int)$jugador["total"]) ?> pts
                    </span>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Todavía no hay jugadores con puntajes registrados.</p>

        <?php endif; ?>

    </section>

</main>

<footer>
    Chicago's Parrilla · Chicago's Arcade
</footer>

</body>
</html>
