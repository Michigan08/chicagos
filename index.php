
<?php
session_start();

$mensajes = [
    "campos" => "Completa todos los campos.",
    "credenciales" => "Correo o contraseña incorrectos.",
    "cerrado" => "El restaurante está cerrado actualmente.",
    "configuracion" => "No se encontró la configuración del negocio.",
    "servidor" => "Ocurrió un error. Intenta nuevamente.",
    "registro_campos" => "Completa todos los campos del registro.",
    "correo" => "El correo electrónico no es válido.",
    "password" => "Las contraseñas no coinciden.",
    "password_corto" => "La contraseña debe tener al menos 8 caracteres.",
    "correo_existe" => "Este correo ya está registrado."
];

$error = $_GET["error"] ?? "";
$registroExitoso = isset($_GET["registro"]) &&
                   $_GET["registro"] === "exitoso";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chicago's Parrilla | Acceso</title>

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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            overflow-x: hidden;
        }

        /* CONTENEDOR PRINCIPAL */

        .contenedor {
            width: 100%;
            max-width: 1500px;
            min-height: 90vh;
            margin: auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* PRESENTACIÓN */

        .bienvenida {
            width: 100%;
            text-align: center;
            position: relative;
        }

        .bienvenida h1 {
            color: #dba33d;
            font-size: 72px;
            letter-spacing: 8px;
            font-weight: 900;
        }

        .subtitulo {
            color: #f5f0e8;
            font-size: 26px;
            letter-spacing: 12px;
            margin-top: 8px;
        }

        .instruccion {
            color: #b5aaa0;
            font-size: 19px;
            margin-top: 25px;
        }

        /* DINOSAURIO */

        .dinosaurio {
            width: min(100%, 650px);
            margin: 25px auto;
            border: none;
            background: transparent;
            cursor: pointer;
            display: block;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .dinosaurio:hover {
            transform: scale(1.03);
        }

        .dinosaurio img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
            -webkit-user-drag: none;
            user-select: none;
            pointer-events: none;
        }

        /* CONTENEDOR DE LOGIN */

        .login {
            position: absolute;
            z-index: 5;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);

            width: min(90%, 620px);
            max-height: 85vh;
            min-height: 520px;
            padding: 40px;

            background: rgba(28, 25, 23, 0.98);
            border: 2px solid #dba33d;
            border-radius: 25px;

            box-shadow: 0 20px 80px rgba(0, 0, 0, 0.8);

            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
        }

        .login h2 {
            color: #dba33d;
            font-size: 36px;
            text-align: center;
            margin-bottom: 12px;
        }

        .login p {
            color: #b5aaa0;
            text-align: center;
            font-size: 17px;
            margin-bottom: 25px;
        }

        #formularioLogin,
        #formularioRegistro {
            width: 100%;
        }

        /* CAMPOS */

        .campo {
            margin-bottom: 18px;
            text-align: left;
        }

        .campo label {
            display: block;
            margin-bottom: 9px;
            color: #e7d9c7;
            font-size: 16px;
        }

        .campo input {
            width: 100%;
            padding: 15px;
            border: 1px solid #493d34;
            border-radius: 9px;
            background: #100e0d;
            color: white;
            font-size: 16px;
            outline: none;
        }

        .campo input:focus {
            border-color: #dba33d;
        }

        /* BOTONES */

        .btn-login {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 9px;
            background: #b72c27;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-login:hover {
            background: #d13a32;
        }

        .btn-registrar {
            width: 100%;
            padding: 14px;
            border: 1px solid #dba33d;
            border-radius: 9px;
            background: transparent;
            color: #dba33d;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-registrar:hover {
            background: #dba33d;
            color: #100e0d;
        }

        .separador {
            text-align: center;
            color: #b5aaa0;
            margin: 20px 0 12px;
            font-size: 15px;
        }

        /* BOTÓN VOLVER */

        .volver {
            display: block;
            margin: 18px auto 0;
            background: transparent;
            border: none;
            color: #dba33d;
            cursor: pointer;
            font-size: 15px;
        }

        .volver:hover {
            color: white;
        }

        /* MENSAJES */

        .mensaje {
            padding: 11px;
            margin-bottom: 18px;
            border-radius: 8px;
            text-align: center;
            font-size: 14px;
        }

        .mensaje-error {
            background: rgba(183, 44, 39, 0.15);
            border: 1px solid #b72c27;
            color: #ff9993;
        }

        .mensaje-exito {
            background: rgba(65, 145, 90, 0.15);
            border: 1px solid #41915a;
            color: #91dba4;
        }

        /* OCULTAR */

        .oculto {
            display: none !important;
        }

        /* ANIMACIÓN */

        .aparecer {
            animation: aparecer 0.4s ease forwards;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translate(-50%, -45%);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }

        /* TABLET */

        @media (max-width: 899px) {

            body {
                padding: 20px;
            }

            .bienvenida h1 {
                font-size: 48px;
                letter-spacing: 5px;
            }

            .subtitulo {
                font-size: 20px;
                letter-spacing: 9px;
            }

            .instruccion {
                font-size: 16px;
            }

            .dinosaurio {
                width: min(100%, 480px);
            }

            .login {
                width: 92%;
                max-width: 480px;
                min-height: 430px;
                padding: 28px;
            }

            .login h2 {
                font-size: 30px;
            }
        }

        /* CELULARES */

        @media (max-width: 480px) {

            body {
                padding: 10px;
            }

            .bienvenida h1 {
                font-size: 36px;
                letter-spacing: 3px;
            }

            .subtitulo {
                font-size: 15px;
                letter-spacing: 6px;
            }

            .dinosaurio {
                width: min(100%, 330px);
            }

            .login {
                width: 95%;
                min-height: 400px;
                max-height: 85vh;
                padding: 20px;
                border-radius: 18px;
            }

            .login h2 {
                font-size: 27px;
            }

            .campo input {
                padding: 13px;
                font-size: 15px;
            }

            .btn-login {
                padding: 14px;
                font-size: 16px;
            }
        }

    </style>

</head>

<body>

    <main class="contenedor">

        <section class="bienvenida">

            <h1>CHICAGO'S</h1>

            <div class="subtitulo">
                PARRILLA
            </div>

            <p class="instruccion">
                Haz clic en nuestra mascota para continuar
            </p>

            <!-- MASCOTA -->

            <button
                type="button"
                class="dinosaurio"
                id="dinosaurio"
                aria-label="Abrir inicio de sesión"
                aria-expanded="false"
            >

                <img
                    src="img/dino_intermedio.png"
                    id="imagenDino"
                    alt="Mascota de Chicago's Parrilla"
                    draggable="false"
                >

            </button>

            <!-- CONTENEDOR DE AUTENTICACIÓN -->

            <section class="login oculto" id="login">

                <!-- MENSAJES DEL SISTEMA -->

                <?php if (isset($mensajes[$error])): ?>

                    <div class="mensaje mensaje-error">
                        <?= htmlspecialchars($mensajes[$error]) ?>
                    </div>

                <?php endif; ?>

                <?php if ($registroExitoso): ?>

                    <div class="mensaje mensaje-exito">
                        ¡Tu cuenta fue creada correctamente! Ya puedes iniciar sesión.
                    </div>

                <?php endif; ?>


                <!-- INICIO DE SESIÓN -->

                <div id="formularioLogin">

                    <h2>¡Bienvenido!</h2>

                    <p>Ingresa tus datos para continuar</p>

                    <form action="login.php" method="POST">

                        <div class="campo">

                            <label for="correo">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                id="correo"
                                name="correo"
                                placeholder="Ingresa tu correo"
                                required
                            >

                        </div>

                        <div class="campo">

                            <label for="password">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Ingresa tu contraseña"
                                required
                            >

                        </div>

                        <button type="submit" class="btn-login">
                            Iniciar sesión
                        </button>

                    </form>

                    <div class="separador">
                        ¿Todavía no tienes una cuenta?
                    </div>

                    <button
                        type="button"
                        class="btn-registrar"
                        id="btnRegistrar"
                    >
                        Crear una cuenta
                    </button>

                </div>


                <!-- REGISTRO -->

                <div id="formularioRegistro" class="oculto">

                    <h2>Crear cuenta</h2>

                    <p>Regístrate en Chicago's Parrilla</p>

                    <form action="registro.php" method="POST">

                        <div class="campo">

                            <label for="nombreRegistro">
                                Nombre completo
                            </label>

                            <input
                                type="text"
                                id="nombreRegistro"
                                name="nombre"
                                placeholder="Ingresa tu nombre"
                                maxlength="100"
                                required
                            >

                        </div>

                        <div class="campo">

                            <label for="correoRegistro">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                id="correoRegistro"
                                name="correo"
                                placeholder="Ingresa tu correo"
                                maxlength="150"
                                required
                            >

                        </div>

                        <div class="campo">

                            <label for="passwordRegistro">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                id="passwordRegistro"
                                name="password"
                                placeholder="Mínimo 8 caracteres"
                                minlength="8"
                                required
                            >

                        </div>

                        <div class="campo">

                            <label for="confirmarRegistro">
                                Confirmar contraseña
                            </label>

                            <input
                                type="password"
                                id="confirmarRegistro"
                                name="confirmar"
                                placeholder="Repite tu contraseña"
                                minlength="8"
                                required
                            >

                        </div>

                        <button type="submit" class="btn-login">
                            Registrarme
                        </button>

                    </form>

                    <button
                        type="button"
                        class="volver"
                        id="volverLogin"
                    >
                        ← Volver al inicio de sesión
                    </button>

                </div>


                <!-- VOLVER A LA MASCOTA -->

                <button
                    type="button"
                    class="volver"
                    id="volver"
                >
                    ← Volver
                </button>

            </section>

        </section>

    </main>

    <script src="script.js"></script>

    <script>
        // Mostrar automáticamente el login cuando hay mensajes.
        document.addEventListener("DOMContentLoaded", function () {

            const hayMensaje =
                <?= (isset($mensajes[$error]) || $registroExitoso) ? "true" : "false" ?>;

            if (hayMensaje) {
                document.getElementById("dinosaurio").click();
            }

        });
    </script>

</body>

</html>
