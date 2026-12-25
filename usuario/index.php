
<?php
session_start();

if (
    !isset($_SESSION["usuario_id"]) ||
    $_SESSION["rol"] !== "usuario"
) {
    header("Location: ../index.php");
    exit;
}

$nombre = htmlspecialchars($_SESSION["nombre"]);

// Reemplazar por el número real del restaurante.
// Formato: indicativo del país + número, sin espacios.
$whatsapp = "57XXXXXXXXXX";

$mensaje = urlencode("¡Hola! Quiero realizar un pedido en Chicago's Parrilla.");
$enlaceWhatsApp = "https://wa.me/" . $whatsapp . "?text=" . $mensaje;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chicago's Parrilla | Panel de usuario</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #100e0d;
            color: #f5f0e8;
            font-family: Arial, Helvetica, sans-serif;
            padding: 25px;
        }

        /* ENCABEZADO */

        .encabezado {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo h1 {
            color: #dba33d;
            font-size: 32px;
            letter-spacing: 3px;
        }

        .logo p {
            letter-spacing: 6px;
            font-size: 13px;
        }

        .cerrar-sesion {
            color: #dba33d;
            text-decoration: none;
            border: 1px solid #dba33d;
            padding: 11px 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .cerrar-sesion:hover {
            background: #dba33d;
            color: #100e0d;
        }

        /* CONTENIDO */

        .principal {
            max-width: 1100px;
            margin: 65px auto;
            text-align: center;
        }

        .bienvenida h2 {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .bienvenida h2 span {
            color: #dba33d;
        }

        .bienvenida p {
            color: #b5aaa0;
            font-size: 17px;
        }

        /* MASCOTA */

        .mascota {
            width: 240px;
            height: 190px;
            margin: 20px auto 35px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .mascota img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        /* BOTONES */

         .opciones {
    display: grid;
    grid-template-columns: repeat(2, minmax(280px, 350px));
    justify-content: center;
    align-items: stretch;
    gap: 30px;
    width: 100%;
}
        .boton-opcion {
            min-height: 220px;
            padding: 30px 20px;
            background: #1c1917;
            border: 1px solid #493d34;
            border-radius: 18px;
            text-decoration: none;
            color: #f5f0e8;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
        }

        .boton-opcion:hover {
            transform: translateY(-7px);
            border-color: #dba33d;
            background: #29231d;
            box-shadow: 0 12px 30px rgba(0,0,0,0.4);
        }

        .icono {
            font-size: 55px;
        }

        .boton-opcion h3 {
            color: #dba33d;
            font-size: 22px;
        }

        .boton-opcion p {
            color: #b5aaa0;
            font-size: 14px;
            line-height: 1.5;
        }

        /* PIE */

        footer {
            text-align: center;
            color: #756d66;
            margin-top: 65px;
            font-size: 13px;
        }

        /* TABLET */

        @media (max-width: 850px) {

            .opciones {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        /* CELULAR */

        @media (max-width: 550px) {

            body {
                padding: 18px;
            }

            .encabezado {
                align-items: flex-start;
            }

            .logo h1 {
                font-size: 23px;
            }

            .logo p {
                font-size: 10px;
                letter-spacing: 4px;
            }

            .cerrar-sesion {
                padding: 9px;
                font-size: 12px;
            }

            .principal {
                margin-top: 45px;
            }

            .bienvenida h2 {
                font-size: 27px;
            }

            .bienvenida p {
                font-size: 14px;
            }

            .mascota {
                width: 190px;
                height: 150px;
            }

            .opciones {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .boton-opcion {
                min-height: 165px;
            }

            footer {
                margin-top: 40px;
            }

        }

    </style>

</head>

<body>

    <!-- ENCABEZADO -->

    <header class="encabezado">

        <div class="logo">
            <h1>CHICAGO'S</h1>
            <p>PARRILLA</p>
        </div>

        <a href="../cerrar_sesion.php" class="cerrar-sesion">
            Cerrar sesión
        </a>

    </header>


    <!-- CONTENIDO PRINCIPAL -->

    <main class="principal">

        <section class="bienvenida">

            <h2>¡Hola, <span><?= $nombre ?></span>!</h2>

            <p>¿Qué deseas hacer hoy?</p>

        </section>


        <!-- MASCOTA -->

        <div class="mascota">

            <img
                src="../img/dino_intermedio.png"
                alt="Dinosaurio de Chicago's Parrilla"
                draggable="false"
            >

        </div>


        <!-- TRES BOTONES -->

        <section class="opciones">

            <!-- BOTÓN MENÚ -->

            <a href="menu.php" class="boton-opcion">

                <div class="icono">🍔</div>

                <h3>Ver menú</h3>

                <p>
                    Descubre nuestros productos,
                    precios y promociones.
                </p>

            </a>


            <!-- BOTÓN JUEGOS -->

            <a href="juegos/index.php" class="boton-opcion">

                <div class="icono">🎮</div>

                <h3>Mini juegos</h3>

                <p>
                    Diviértete con nuestro dinosaurio
                    y supera nuevos desafíos.
                </p>

            </a>

        </section>

    </main>


    <footer>
        Chicago's Parrilla · Gracias por visitarnos
    </footer>

</body>

</html>
