
<?php
session_start();

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../conexion.php";
$nombre = htmlspecialchars($_SESSION["nombre"] ?? "Administrador");

$consulta = $conexion->query(
    "SELECT negocio_abierto FROM configuracion WHERE id = 1"
);

$configuracion = $consulta->fetch();

if (!$configuracion) {
    die("No se encontró la configuración del restaurante.");
}

$negocioAbierto = (bool)$configuracion["negocio_abierto"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel de administración | Chicago's Parrilla</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: #100e0d;
            color: #f5f0e8;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 22px 6%;
            border-bottom: 1px solid #332d27;
        }

        .logo h1 {
            color: #dba33d;
            font-size: 25px;
            letter-spacing: 2px;
        }

        .logo p {
            color: #aaa;
            font-size: 12px;
            letter-spacing: 4px;
        }

        .cerrar-sesion {
            background: #b72c27;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .contenedor {
            width: 90%;
            max-width: 1100px;
            margin: auto;
            padding: 45px 0;
        }

        .bienvenida {
            text-align: center;
            margin-bottom: 35px;
        }

        .bienvenida h2 {
            font-size: clamp(25px, 4vw, 36px);
            margin-bottom: 10px;
        }

        .bienvenida h2 span {
            color: #dba33d;
        }

        .bienvenida p {
            color: #aaa;
            font-size: 16px;
        }

        .mascota {
            display: flex;
            justify-content: center;
            margin-bottom: 35px;
        }

        .mascota img {
            width: 190px;
            max-width: 45vw;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 10px 20px #000);
        }

        .estado {
            width: fit-content;
            margin: 0 auto 35px;
            padding: 12px 20px;
            border-radius: 30px;
            font-weight: bold;
        }

        .abierto {
            background: #183c27;
            color: #75df99;
        }

        .cerrado {
            background: #4a201e;
            color: #ff8c83;
        }

       .opciones {
    display: grid;
    grid-template-columns: repeat(2, minmax(280px, 350px));
    justify-content: center;
    align-items: stretch;
    gap: 30px;
    width: 100%;
}

        .tarjeta {
            background: #211d1a;
            border: 1px solid #39312a;
            border-radius: 16px;
            padding: 30px 22px;
            text-align: center;
            text-decoration: none;
            color: #f5f0e8;
            transition: 0.25s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 220px;
        }

        .tarjeta:hover {
            transform: translateY(-7px);
            border-color: #dba33d;
            background: #2a241f;
            
        }

        .icono {
            font-size: 48px;
            margin-bottom: 18px;
        }

        .tarjeta h3 {
            color: #dba33d;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .tarjeta p {
            color: #aaa;
            line-height: 1.5;
            font-size: 14px;
        }

        .tarjeta-estado {
            background: #211d1a;
            border: 1px solid #39312a;
            border-radius: 16px;
            padding: 30px 22px;
            text-align: center;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .tarjeta-estado h3 {
            color: #dba33d;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .tarjeta-estado p {
            color: #aaa;
            line-height: 1.5;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .boton-estado {
            padding: 13px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            color: white;
            background: <?= $negocioAbierto ? "#b72c27" : "#27834b" ?>;
        }

        footer {
            text-align: center;
            color: #777;
            padding: 30px 15px;
            font-size: 13px;
        }

        @media (max-width: 800px) {
            .opciones {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            header {
                padding: 18px 5%;
            }

            .logo h1 {
                font-size: 19px;
            }

            .cerrar-sesion {
                padding: 10px 12px;
                font-size: 13px;
            }

            .contenedor {
                padding: 35px 0;
            }

            .opciones {
                grid-template-columns: 1fr;
            }

            .tarjeta,
            .tarjeta-estado {
                min-height: 185px;
            }
        }
    </style>
</head>

<body>

<header>

    <div class="logo">
        <h1>CHICAGO'S</h1>
        <p>PARRILLA</p>
    </div>

    <a href="../cerrar_sesion.php" class="cerrar-sesion">
        Cerrar sesión
    </a>

</header>

<main class="contenedor">

    <section class="bienvenida">

        <h2>¡Hola, <span><?= $nombre ?></span>!</h2>

        <p>Bienvenido al panel de administración de Chicago's Parrilla.</p>

    </section>

    <div class="mascota">
        <img src="../img/dino_intermedio.png" alt="Mascota de Chicago's Parrilla">
    </div>

    <div class="estado <?= $negocioAbierto ? 'abierto' : 'cerrado' ?>">
        <?= $negocioAbierto ? "● RESTAURANTE ABIERTO" : "● RESTAURANTE CERRADO" ?>
    </div>

    <section class="opciones">

        <a href="menu_admin.php" class="tarjeta">

            <div class="icono">🍔</div>

            <h3>Administrar menú</h3>

            <p>Agrega productos, cambia fotografías, ingredientes y precios.</p>

        </a>

        <div class="tarjeta-estado">

            <div class="icono">🏪</div>

            <h3>Estado del restaurante</h3>

            <p>
                <?= $negocioAbierto
                    ? "Los clientes pueden ingresar y consultar el menú."
                    : "El restaurante está cerrado para los clientes." ?>
            </p>

            <form action="cambiar_estado.php" method="POST">

                <button type="submit" class="boton-estado">
                    <?= $negocioAbierto ? "Cerrar restaurante" : "Abrir restaurante" ?>
                </button>

            </form>

        </div>

    </section>

</main>

<footer>
    Chicago's Parrilla · Panel de administración
</footer>

</body>
</html>
