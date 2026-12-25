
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

$usuarioId = (int) $_SESSION["usuario_id"];
$nombre = $_SESSION["nombre"] ?? "Jugador";

// Obtener el récord máximo de Dino Runner
$consultaRecord = $conexion->prepare("
    SELECT COALESCE(MAX(puntos), 0)
    FROM puntajes
    WHERE usuario_id = :usuario_id
      AND juego = 'dino_runner'
");

$consultaRecord->execute([
    ":usuario_id" => $usuarioId
]);

$recordGuardado = (int) $consultaRecord->fetchColumn();
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dino Runner | Chicago's Arcade</title>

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
    display: flex;
    flex-direction: column;
}

header {
    padding: 20px 6%;
    background: #181512;
    border-bottom: 1px solid #49351f;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.logo {
    font-weight: bold;
    color: #dba33d;
    font-size: 22px;
}

.logo span {
    color: white;
}

header a {
    color: #f5f0e8;
    text-decoration: none;
    border: 1px solid #594329;
    padding: 10px 15px;
    border-radius: 8px;
}

header a:hover {
    background: #dba33d;
    color: #100e0d;
}

main {
    width: 92%;
    max-width: 1000px;
    margin: 40px auto;
    flex: 1;
}

.titulo {
    text-align: center;
    margin-bottom: 25px;
}

.titulo h1 {
    color: #dba33d;
    font-size: clamp(28px, 5vw, 40px);
    margin-bottom: 10px;
}

.titulo p {
    color: #bdb4a9;
}

.panel {
    background: #1b1714;
    border: 1px solid #49351f;
    border-radius: 16px;
    padding: 22px;
}

.info {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.dato {
    background: #292017;
    padding: 12px 20px;
    border-radius: 10px;
    min-width: 130px;
}

.dato small {
    color: #bdb4a9;
}

.dato h2 {
    color: #dba33d;
    margin-top: 5px;
}

#zonaJuego {
    position: relative;
    width: 100%;
    height: 300px;
    overflow: hidden;
    border-radius: 12px;
    border: 1px solid #594329;
    background: linear-gradient(#29231d 0%, #191613 100%);
    touch-action: manipulation;
    user-select: none;
}

#zonaJuego::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 2px;
    bottom: 40px;
    background: #dba33d;
    opacity: .7;
}

#dinosaurio {
    position: absolute;
    width: 75px;
    height: 75px;
    bottom: 40px;
    left: 60px;
    object-fit: contain;
    z-index: 2;
    pointer-events: none;
}

.obstaculo {
    position: absolute;
    bottom: 40px;
    width: 30px;
    height: 45px;
    background: #b72c27;
    border-radius: 7px 7px 2px 2px;
    border: 2px solid #e14b40;
    z-index: 2;
}

.obstaculo::before {
    content: "";
    position: absolute;
    width: 12px;
    height: 12px;
    background: #b72c27;
    border-radius: 3px;
    top: -8px;
    left: -8px;
}

#mensaje {
    position: absolute;
    inset: 0;
    z-index: 5;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    background: rgba(16, 14, 13, .78);
    padding: 20px;
}

#mensaje h2 {
    color: #dba33d;
    font-size: 30px;
    margin-bottom: 10px;
}

#mensaje p {
    margin-bottom: 18px;
    color: #f5f0e8;
}

button {
    border: none;
    border-radius: 9px;
    padding: 13px 25px;
    background: #b72c27;
    color: white;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    background: #d13a33;
}

.controles {
    text-align: center;
    margin-top: 20px;
    color: #bdb4a9;
    line-height: 1.7;
}

.oculto {
    display: none !important;
}

footer {
    text-align: center;
    color: #81776c;
    padding: 25px;
}

@media(max-width: 600px) {
    header {
        flex-direction: column;
    }

    main {
        margin: 25px auto;
    }

    #zonaJuego {
        height: 260px;
    }

    #dinosaurio {
        left: 25px;
    }

    .dato {
        flex: 1;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">CHICAGO'S <span>ARCADE</span></div>
    <a href="index.php">← Volver al Arcade</a>
</header>

<main>

    <div class="titulo">
        <h1>🦖 DINO RUNNER</h1>
        <p>¡Demuestra cuánto tiempo puedes sobrevivir!</p>
    </div>

    <section class="panel">

        <div class="info">

            <div class="dato">
                <small>Jugador</small>
                <h2><?= htmlspecialchars($nombre) ?></h2>
            </div>

            <div class="dato">
                <small>Puntuación</small>
                <h2 id="puntuacion">0</h2>
            </div>

            <div class="dato">
                <small>Tu récord</small>
                <h2 id="record"><?= number_format($recordGuardado) ?></h2>
            </div>

        </div>

        <div id="zonaJuego">

            <div id="mensaje">
                <h2>¡Prepárate!</h2>
                <p>Esquiva los obstáculos y consigue puntos.</p>
                <button id="botonInicio">COMENZAR JUEGO</button>
            </div>

            <img
                src="../../img/dino_intermedio.png"
                id="dinosaurio"
                alt="Dinosaurio de Chicago's Parrilla"
            >

        </div>

        <div class="controles">
            <p>⌨️ Presiona ESPACIO o FLECHA ARRIBA para saltar.</p>
            <p>📱 En celular, toca la zona del juego.</p>
        </div>

    </section>

</main>

<footer>
    Chicago's Parrilla · Chicago's Arcade
</footer>

<script>
const zona = document.getElementById("zonaJuego");
const dinosaurio = document.getElementById("dinosaurio");
const puntuacionTexto = document.getElementById("puntuacion");
const recordTexto = document.getElementById("record");
const mensaje = document.getElementById("mensaje");
const botonInicio = document.getElementById("botonInicio");

let jugando = false;
let saltando = false;

let puntos = 0;
let record = <?= $recordGuardado ?>;

let velocidad = 5;
let obstaculos = [];

let temporizadorObstaculos = null;
let animacion = null;

let ultimoTiempo = 0;
let acumulado = 0;

let alturaSalto = 0;
let velocidadSalto = 0;

const suelo = 40;

recordTexto.textContent = record;

// Iniciar partida
function comenzarJuego() {

    cancelarPartida();

    puntos = 0;
    velocidad = 5;

    alturaSalto = 0;
    velocidadSalto = 0;
    saltando = false;

    ultimoTiempo = 0;
    acumulado = 0;

    jugando = true;

    puntuacionTexto.textContent = "0";

    dinosaurio.style.bottom = suelo + "px";

    mensaje.classList.add("oculto");

    crearObstaculo();

    animacion = requestAnimationFrame(actualizarJuego);
}

// Detener partida y limpiar obstáculos
function cancelarPartida() {

    jugando = false;

    if (animacion !== null) {
        cancelAnimationFrame(animacion);
        animacion = null;
    }

    if (temporizadorObstaculos !== null) {
        clearTimeout(temporizadorObstaculos);
        temporizadorObstaculos = null;
    }

    obstaculos.forEach(obstaculo => {
        obstaculo.elemento.remove();
    });

    obstaculos = [];
}

// Salto del dinosaurio
function saltar() {

    if (!jugando || saltando) {
        return;
    }

    saltando = true;
    velocidadSalto = 12;
}

// Crear obstáculos
function crearObstaculo() {

    if (!jugando) {
        return;
    }

    const elemento = document.createElement("div");

    elemento.className = "obstaculo";

    zona.appendChild(elemento);

    obstaculos.push({
        elemento: elemento,
        x: zona.clientWidth + 10
    });

    const espera = Math.max(800, 1600 - velocidad * 80);

    temporizadorObstaculos = setTimeout(
        crearObstaculo,
        espera + Math.random() * 600
    );
}

// Bucle principal
function actualizarJuego(tiempo) {

    if (!jugando) {
        return;
    }

    if (!ultimoTiempo) {
        ultimoTiempo = tiempo;
    }

    const delta = Math.min(
        (tiempo - ultimoTiempo) / 16.67,
        2
    );

    ultimoTiempo = tiempo;

    // Movimiento del salto
    if (saltando) {

        alturaSalto += velocidadSalto * delta;
        velocidadSalto -= 0.65 * delta;

        if (alturaSalto <= 0) {

            alturaSalto = 0;
            velocidadSalto = 0;
            saltando = false;
        }

        dinosaurio.style.bottom =
            (suelo + alturaSalto) + "px";
    }

    // Movimiento de obstáculos
    for (let i = obstaculos.length - 1; i >= 0; i--) {

        const obstaculo = obstaculos[i];

        obstaculo.x -= velocidad * delta;

        obstaculo.elemento.style.left =
            obstaculo.x + "px";

        if (obstaculo.x < -50) {

            obstaculo.elemento.remove();

            obstaculos.splice(i, 1);
        }
    }

    // Detectar colisiones
    const zonaRect = zona.getBoundingClientRect();
    const dinoRect = dinosaurio.getBoundingClientRect();

    const dino = {

        left: dinoRect.left - zonaRect.left + 9,

        right: dinoRect.right - zonaRect.left - 10,

        top: dinoRect.top - zonaRect.top + 8,

        bottom: dinoRect.bottom - zonaRect.top - 5
    };

    for (const obstaculo of obstaculos) {

        const caja = {

            left: obstaculo.x,

            right: obstaculo.x + 30,

            top: zona.clientHeight - suelo - 45,

            bottom: zona.clientHeight - suelo
        };

        const colision =
            dino.right > caja.left &&
            dino.left < caja.right &&
            dino.bottom > caja.top &&
            dino.top < caja.bottom;

        if (colision) {

            terminarJuego();

            return;
        }
    }

    // Sumar puntos
    acumulado += delta;

    if (acumulado >= 5) {

        puntos += Math.floor(acumulado / 5);

        acumulado %= 5;

        puntuacionTexto.textContent = puntos;
    }

    // Aumentar dificultad progresivamente
    velocidad = Math.min(5 + puntos / 100, 12);

    animacion = requestAnimationFrame(actualizarJuego);
}

// Finalizar partida
async function terminarJuego() {

    if (!jugando) {
        return;
    }

    cancelarPartida();

    const nuevoRecord = puntos > record;

    if (nuevoRecord) {
        record = puntos;
        recordTexto.textContent = record;
    }

    mensaje.classList.remove("oculto");

    mensaje.innerHTML = `
        <h2>¡GAME OVER!</h2>

        <p>Conseguiste ${puntos} puntos.</p>

        <p>
            ${nuevoRecord
                ? "🏆 ¡Nuevo récord personal!"
                : "Tu récord sigue siendo " + record + " puntos."}
        </p>

        <button id="botonReintentar">
            VOLVER A JUGAR
        </button>

        <p id="estadoGuardado" style="margin-top:12px"></p>
    `;

    document.getElementById("botonReintentar")
        .addEventListener("click", comenzarJuego);

    if (puntos > 0) {
        await guardarPuntaje(puntos);
    } else {
        document.getElementById("estadoGuardado").textContent =
            "No se registraron puntos en esta partida.";
    }
}

// Guardar puntuación en MySQL
async function guardarPuntaje(puntuacion) {

    const estado = document.getElementById("estadoGuardado");

    estado.textContent = "Guardando resultado...";

    try {

        const respuesta = await fetch("guardar_puntaje.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },

            body:
                "juego=dino_runner&puntos=" +
                encodeURIComponent(puntuacion)
        });

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.ok) {
            throw new Error(
                datos.mensaje || "No se pudo guardar el récord."
            );
        }

        // Usar el récord confirmado por MySQL
        record = Number(datos.record);

        recordTexto.textContent = record;

        estado.textContent =
            "✓ Récord guardado. Puntaje global: " +
            Number(datos.total).toLocaleString("es-CO") +
            " puntos.";

    } catch (error) {

        estado.textContent =
            "No se pudo guardar el resultado: " + error.message;
    }
}

// Botón de inicio
botonInicio.addEventListener("click", comenzarJuego);

// Controles táctiles
zona.addEventListener("pointerdown", evento => {

    if (evento.target.closest("button")) {
        return;
    }

    saltar();
});

// Controles de teclado
document.addEventListener("keydown", evento => {

    if (
        evento.code === "Space" ||
        evento.code === "ArrowUp"
    ) {

        evento.preventDefault();

        if (
            !jugando &&
            !mensaje.classList.contains("oculto")
        ) {

            comenzarJuego();

        } else {

            saltar();
        }
    }
});

</script>

</body>
</html>
