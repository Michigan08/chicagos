
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["usuario_id"]) ||
    ($_SESSION["rol"] ?? "") !== "usuario"
) {
    header("Location: ../../index.php");
    exit;
}

require_once __DIR__ . "/../../conexion.php";

$consulta = $conexion->prepare("
    SELECT COALESCE(MAX(puntos), 0)
    FROM puntajes
    WHERE usuario_id = :usuario_id
      AND juego = 'objetivos'
");

$consulta->execute([
    ":usuario_id" => (int) $_SESSION["usuario_id"]
]);

$record = (int) $consulta->fetchColumn();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Desafío Matemático | Chicago's Arcade</title>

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
    padding: 25px 15px;
}

.contenedor {
    max-width: 750px;
    margin: auto;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 35px;
}

.logo {
    color: #dba33d;
    font-size: 23px;
    font-weight: bold;
}

.logo span {
    display: block;
    color: #f5f0e8;
    font-size: 12px;
    letter-spacing: 4px;
}

.volver {
    text-decoration: none;
    color: #f5f0e8;
    background: #29231e;
    padding: 11px 17px;
    border-radius: 9px;
}

h1 {
    text-align: center;
    color: #dba33d;
    font-size: 32px;
    margin-bottom: 10px;
}

.descripcion {
    text-align: center;
    color: #b9aea1;
    margin-bottom: 30px;
}

.informacion {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-bottom: 25px;
}

.dato {
    background: #1d1916;
    border: 1px solid #393027;
    border-radius: 12px;
    padding: 15px 7px;
    text-align: center;
}

.dato small {
    display: block;
    color: #a99c8d;
    margin-bottom: 8px;
    font-size: 12px;
}

.dato strong {
    color: #dba33d;
    font-size: 22px;
}

.vidas {
    color: #e45b4e !important;
    letter-spacing: 3px;
    font-size: 19px !important;
}

.progreso-contenedor {
    width: 100%;
    height: 9px;
    background: #332b24;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 25px;
}

#barraTiempo {
    height: 100%;
    width: 100%;
    background: #dba33d;
    transition: width 1s linear;
}

.juego {
    background: #1d1916;
    border: 1px solid #393027;
    border-radius: 18px;
    padding: 35px 20px;
    text-align: center;
}

.etiqueta {
    color: #a99c8d;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 12px;
    margin-bottom: 20px;
}

#operacion {
    font-size: clamp(38px, 9vw, 65px);
    font-weight: bold;
    color: #f5f0e8;
    margin-bottom: 25px;
    min-height: 75px;
}

#respuesta {
    width: min(100%, 260px);
    padding: 15px;
    border: 2px solid #69512e;
    border-radius: 10px;
    background: #100e0d;
    color: #fff;
    text-align: center;
    font-size: 25px;
    outline: none;
}

#respuesta:focus {
    border-color: #dba33d;
}

.acciones {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 20px;
}

button {
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    padding: 14px 22px;
    border-radius: 9px;
    transition: .2s;
}

button:hover {
    transform: translateY(-2px);
}

button:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none;
}

.principal {
    background: #dba33d;
    color: #171310;
}

.secundario {
    background: #302820;
    color: #f5f0e8;
    border: 1px solid #574735;
}

#mensaje {
    min-height: 30px;
    margin-top: 20px;
    font-weight: bold;
}

.correcto {
    color: #71d28a;
}

.incorrecto {
    color: #f16c61;
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.88);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    z-index: 10;
}

.overlay.oculto {
    display: none;
}

.caja {
    background: #1d1916;
    border: 1px solid #8e682c;
    border-radius: 18px;
    padding: 30px;
    max-width: 440px;
    width: 100%;
    text-align: center;
}

.caja h2 {
    color: #dba33d;
    font-size: 28px;
    margin-bottom: 15px;
}

.caja p {
    color: #c7bbae;
    line-height: 1.6;
    margin-bottom: 15px;
}

@media(max-width: 520px) {
    body {
        padding: 15px 9px;
    }

    h1 {
        font-size: 26px;
    }

    .informacion {
        grid-template-columns: repeat(2, 1fr);
    }

    .juego {
        padding: 25px 12px;
    }
}
</style>
</head>

<body>

<div class="contenedor">

    <header>
        <div class="logo">
            CHICAGO'S
            <span>ARCADE</span>
        </div>

        <a href="index.php" class="volver">← Volver al Arcade</a>
    </header>

    <h1>🔢 Desafío matemático</h1>

    <p class="descripcion">
        ¡Resuelve tantas operaciones como puedas antes de quedarte sin tiempo!
    </p>

    <section class="informacion">

        <div class="dato">
            <small>Tiempo</small>
            <strong id="tiempo">60</strong>
        </div>

        <div class="dato">
            <small>Vidas</small>
            <strong class="vidas" id="vidas">❤️❤️❤️</strong>
        </div>

        <div class="dato">
            <small>Puntos</small>
            <strong id="puntos">0</strong>
        </div>

        <div class="dato">
            <small>Récord</small>
            <strong id="record"><?= $record ?></strong>
        </div>

    </section>

    <div class="progreso-contenedor">
        <div id="barraTiempo"></div>
    </div>

    <section class="juego">

        <p class="etiqueta" id="dificultad">Nivel inicial</p>

        <div id="operacion">5 + 3 = ?</div>

        <input
            type="number"
            id="respuesta"
            placeholder="Tu respuesta"
            autocomplete="off"
            disabled
        >

        <div class="acciones">
            <button
                class="principal"
                id="botonResponder"
                onclick="comprobarRespuesta()"
                disabled
            >
                Responder
            </button>
        </div>

        <p id="mensaje">Presiona comenzar para jugar.</p>

    </section>

</div>

<div class="overlay" id="pantallaInicio">
    <div class="caja">
        <h2>🧠 ¡Pon a prueba tu mente!</h2>

        <p>
            Tendrás 60 segundos y 3 vidas.
            Resuelve operaciones de suma, resta, multiplicación y división.
            Cada respuesta incorrecta te quitará una vida.
        </p>

        <p>
            ¡Cada vez será más difícil!
        </p>

        <button class="principal" onclick="iniciarJuego()">
            Comenzar partida
        </button>
    </div>
</div>

<div class="overlay oculto" id="pantallaFinal">
    <div class="caja">
        <h2 id="tituloFinal">¡Fin del juego!</h2>

        <p id="resumenFinal"></p>

        <p id="resultadoGuardado"></p>

        <div class="acciones">
            <button class="principal" onclick="reiniciarJuego()">
                Volver a jugar
            </button>

            <button class="secundario" onclick="volverArcade()">
                Volver al Arcade
            </button>
        </div>
    </div>
</div>

<script>
let tiempo = 60;
let vidas = 3;
let puntos = 0;
let correctas = 0;

let temporizador = null;
let jugando = false;
let bloqueado = false;
let recordActual = <?= $record ?>;

const operacion = document.getElementById("operacion");
const respuesta = document.getElementById("respuesta");
const mensaje = document.getElementById("mensaje");
const botonResponder = document.getElementById("botonResponder");

function generarOperacion() {

    // La dificultad aumenta cada cinco respuestas correctas.
    const nivel = Math.floor(correctas / 5) + 1;

    let maximo = 10;

    if (nivel === 2) maximo = 20;
    if (nivel === 3) maximo = 50;
    if (nivel === 4) maximo = 100;
    if (nivel >= 5) maximo = 200;

    const tipos = ["+", "-", "×", "÷"];
    const tipo = tipos[Math.floor(Math.random() * tipos.length)];

    let a, b, resultado;

    if (tipo === "+") {

        a = numeroAleatorio(1, maximo);
        b = numeroAleatorio(1, maximo);
        resultado = a + b;

    } else if (tipo === "-") {

        a = numeroAleatorio(1, maximo);
        b = numeroAleatorio(1, a);
        resultado = a - b;

    } else if (tipo === "×") {

        const limite = Math.max(5, Math.floor(maximo / 5));

        a = numeroAleatorio(2, limite);
        b = numeroAleatorio(2, limite);
        resultado = a * b;

    } else {

        // La división siempre será exacta.
        resultado = numeroAleatorio(2, maximo);
        b = numeroAleatorio(2, Math.max(3, Math.floor(maximo / 2)));
        a = resultado * b;
    }

    return {
        texto: `${a} ${tipo} ${b} = ?`,
        resultado: resultado
    };
}

function numeroAleatorio(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

let respuestaCorrecta = 0;

function nuevaPregunta() {
    const pregunta = generarOperacion();

    operacion.textContent = pregunta.texto;
    respuestaCorrecta = pregunta.resultado;

    const nivel = Math.floor(correctas / 5) + 1;

    document.getElementById("dificultad").textContent =
        nivel === 1 ? "Nivel inicial" :
        nivel === 2 ? "Nivel intermedio" :
        nivel === 3 ? "Nivel avanzado" :
        nivel === 4 ? "Nivel experto" :
        "Nivel maestro";

    respuesta.value = "";
    respuesta.focus();
}

function iniciarJuego() {
    document.getElementById("pantallaInicio").classList.add("oculto");

    tiempo = 60;
    vidas = 3;
    puntos = 0;
    correctas = 0;
    jugando = true;
    bloqueado = false;

    actualizarInterfaz();
    respuesta.disabled = false;
    botonResponder.disabled = false;

    mensaje.textContent = "¡Vamos! Resuelve la primera operación.";
    mensaje.className = "";

    nuevaPregunta();

    clearInterval(temporizador);

    temporizador = setInterval(() => {
        if (!jugando) return;

        tiempo--;

        actualizarInterfaz();

        if (tiempo <= 0) {
            terminarJuego("¡Se acabó el tiempo!");
        }

    }, 1000);
}

function actualizarInterfaz() {
    document.getElementById("tiempo").textContent = tiempo;
    document.getElementById("vidas").textContent =
        "❤️".repeat(vidas) + "🖤".repeat(3 - vidas);

    document.getElementById("puntos").textContent = puntos;

    document.getElementById("barraTiempo").style.width =
        (tiempo / 60 * 100) + "%";
}

function comprobarRespuesta() {
    if (!jugando || bloqueado) return;

    const valor = respuesta.value.trim();

    if (valor === "") {
        mensaje.textContent = "Escribe una respuesta primero.";
        mensaje.className = "incorrecto";
        return;
    }

    const numero = Number(valor);

    if (!Number.isSafeInteger(numero)) {
        mensaje.textContent = "Introduce un número entero válido.";
        mensaje.className = "incorrecto";
        return;
    }

   if (numero === respuestaCorrecta) {

    correctas++;
    puntos += 10;
    tiempo += 5;

    mensaje.textContent = "¡Correcto! +10 puntos y +5 segundos ⏱️🎉";
    mensaje.className = "correcto";
    } else {

        vidas--;

        mensaje.textContent =
            `Incorrecto. La respuesta era ${respuestaCorrecta}. Perdiste una vida.`;

        mensaje.className = "incorrecto";
    }

    actualizarInterfaz();

    if (vidas <= 0) {
        terminarJuego("¡Te quedaste sin vidas!");
        return;
    }

    // Evita que se envíen varias respuestas seguidas.
    bloqueado = true;
    botonResponder.disabled = true;
    respuesta.disabled = true;

    setTimeout(() => {
        if (!jugando) return;

        bloqueado = false;
        botonResponder.disabled = false;
        respuesta.disabled = false;

        nuevaPregunta();

    }, 650);
}

respuesta.addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
        comprobarRespuesta();
    }
});

async function guardarPuntaje() {

    if (puntos <= 0) {
        document.getElementById("resultadoGuardado").textContent =
            "No se guardó un récord porque no conseguiste puntos.";
        return;
    }

    document.getElementById("resultadoGuardado").textContent =
        "Guardando tu puntuación...";

    try {
        const datos = new URLSearchParams();

        datos.append("juego", "objetivos");
        datos.append("puntos", puntos);

        const respuestaServidor = await fetch("guardar_puntaje.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos
        });

        const resultado = await respuestaServidor.json();

        if (!resultado.ok) {
            throw new Error(resultado.mensaje || "No se pudo guardar.");
        }

        recordActual = Math.max(recordActual, resultado.record);

        document.getElementById("record").textContent = recordActual;

        document.getElementById("resultadoGuardado").textContent =
            puntos >= recordActual
                ? "¡Puntuación guardada correctamente!"
                : "Partida guardada. ¡Intenta superar tu récord!";

    } catch (error) {
        document.getElementById("resultadoGuardado").textContent =
            "No se pudo guardar la puntuación. Inténtalo nuevamente.";
        console.error(error);
    }
}

function terminarJuego(motivo) {
    if (!jugando) return;

    jugando = false;
    bloqueado = true;

    clearInterval(temporizador);

    respuesta.disabled = true;
    botonResponder.disabled = true;

    document.getElementById("tituloFinal").textContent = motivo;

    document.getElementById("resumenFinal").textContent =
        `Conseguiste ${puntos} puntos y respondiste correctamente ` +
        `${correctas} operaciones.`;

    document.getElementById("pantallaFinal").classList.remove("oculto");

    guardarPuntaje();
}

function reiniciarJuego() {
    document.getElementById("pantallaFinal").classList.add("oculto");
    iniciarJuego();
}

function volverArcade() {
    window.location.href = "index.php";
}
</script>

</body>
</html>
