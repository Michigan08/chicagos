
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
      AND juego = 'hamburguesas'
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

<title>Dino Food Catcher | Chicago's Arcade</title>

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
    padding: 20px 12px;
}

.contenedor {
    max-width: 900px;
    margin: auto;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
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
    color: #f5f0e8;
    background: #29231e;
    padding: 11px 17px;
    border-radius: 9px;
    text-decoration: none;
}

h1 {
    text-align: center;
    color: #dba33d;
    font-size: 32px;
    margin-bottom: 8px;
}

.descripcion {
    text-align: center;
    color: #b9aea1;
    margin-bottom: 22px;
}

.informacion {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 15px;
}

.dato {
    background: #1d1916;
    border: 1px solid #393027;
    border-radius: 12px;
    padding: 13px;
    text-align: center;
}

.dato small {
    display: block;
    color: #a99c8d;
    margin-bottom: 7px;
}

.dato strong {
    font-size: 22px;
    color: #dba33d;
}

#vidas {
    color: #e45b4e;
    letter-spacing: 3px;
    font-size: 19px;
}

.zona-juego {
    position: relative;
    width: 100%;
    height: 500px;
    background:
        radial-gradient(ellipse at center, #30251b 0%, #1c1713 70%);
    border: 2px solid #8e682c;
    border-radius: 16px;
    overflow: hidden;
    touch-action: none;
    user-select: none;
}

.zona-juego::before {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 65px;
    background: #33251b;
    border-top: 4px solid #dba33d;
}

.dino {
    position: absolute;
    bottom: 55px;
    left: 50%;
    transform: translateX(-50%);
    width: 105px;
    height: 105px;
    object-fit: contain;
    z-index: 3;
    pointer-events: none;
    transition: left .04s linear;
}

.objeto {
    position: absolute;
    top: -55px;
    font-size: 38px;
    width: 50px;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 2;
    pointer-events: none;
}

.bomba {
    filter: drop-shadow(0 0 7px #e45b4e);
}

.efecto {
    position: absolute;
    color: #dba33d;
    font-weight: bold;
    font-size: 22px;
    pointer-events: none;
    animation: subir .6s forwards;
    z-index: 5;
}

@keyframes subir {
    to {
        transform: translateY(-45px);
        opacity: 0;
    }
}

.acciones {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 18px;
}

button {
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    padding: 13px 22px;
    border-radius: 9px;
    transition: .2s;
}

button:hover {
    transform: translateY(-2px);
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

.controles {
    display: flex;
    justify-content: center;
    gap: 25px;
    margin-top: 15px;
}

.control {
    width: 90px;
    height: 55px;
    font-size: 25px;
    background: #302820;
    color: #dba33d;
    border: 1px solid #8e682c;
    touch-action: none;
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.88);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    z-index: 10;
}

.oculto {
    display: none;
}

.caja {
    width: 100%;
    max-width: 430px;
    background: #1d1916;
    border: 1px solid #8e682c;
    border-radius: 18px;
    padding: 30px;
    text-align: center;
}

.caja h2 {
    color: #dba33d;
    font-size: 27px;
    margin-bottom: 15px;
}

.caja p {
    color: #c7bbae;
    line-height: 1.6;
    margin-bottom: 18px;
}

@media(max-width: 550px) {
    .zona-juego {
        height: 430px;
    }

    .dino {
        width: 90px;
        height: 90px;
    }

    h1 {
        font-size: 26px;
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

    <h1>🍔 Dino Food Catcher</h1>

    <p class="descripcion">
        ¡Atrapa la comida y evita las bombas!
    </p>

    <section class="informacion">

        <div class="dato">
            <small>Puntuación</small>
            <strong id="puntos">0</strong>
        </div>

        <div class="dato">
            <small>Vidas</small>
            <strong id="vidas">❤️❤️❤️</strong>
        </div>

        <div class="dato">
            <small>Récord</small>
            <strong id="record"><?= $record ?></strong>
        </div>

    </section>

    <div class="zona-juego" id="zonaJuego">

        <img
            src="../../img/dino_intermedio.png"
            class="dino"
            id="dino"
            alt="Dinosaurio de Chicago's"
        >

    </div>

    <div class="controles">
        <button class="control" id="izquierda">◀</button>
        <button class="control" id="derecha">▶</button>
    </div>

    <div class="acciones">
        <button class="principal" onclick="iniciarJuego()">
            Iniciar partida
        </button>

        <button class="secundario" onclick="volverArcade()">
            Salir
        </button>
    </div>

</div>

<div class="overlay" id="pantallaInicio">
    <div class="caja">
        <h2>🦖 ¡Dino tiene hambre!</h2>

        <p>
            Ayuda a nuestra mascota a recoger hamburguesas,
            papas fritas y otras delicias.
        </p>

        <p>
            Tienes 3 vidas. ¡Cuidado con las bombas!
            Cuanto más tiempo sobrevivas, más rápido caerá la comida.
        </p>

        <button class="principal" onclick="iniciarJuego()">
            ¡A jugar!
        </button>
    </div>
</div>

<div class="overlay oculto" id="pantallaFinal">
    <div class="caja">
        <h2>¡Fin de la partida! 💥</h2>

        <p id="resumenFinal"></p>
        <p id="resultadoGuardado"></p>

        <div class="acciones">
            <button class="principal" onclick="iniciarJuego()">
                Volver a jugar
            </button>

            <button class="secundario" onclick="volverArcade()">
                Volver al Arcade
            </button>
        </div>
    </div>
</div>

<script>
const zona = document.getElementById("zonaJuego");
const dino = document.getElementById("dino");

let puntos = 0;
let vidas = 3;
let recordActual = <?= $record ?>;

let jugando = false;
let objetos = [];

let velocidad = 2;
let intervaloCreacion = null;
let animacion = null;

let posicionDino = 50;
let moverIzquierda = false;
let moverDerecha = false;

let ultimoTiempo = 0;
let tiempoCreacion = 0;
let inicioPartida = 0;
let ultimoMovimiento = 0;

const alimentos = ["🍔", "🍟", "🌭", "🥤", "🍕", "🍗"];

function actualizarInterfaz() {
    document.getElementById("puntos").textContent = puntos;

    document.getElementById("vidas").textContent =
        "❤️".repeat(vidas) + "🖤".repeat(3 - vidas);

    document.getElementById("record").textContent = recordActual;
}

function moverDino() {
    const ancho = zona.clientWidth;
    const anchoDino = dino.offsetWidth;

    const porcentajeMaximo =
        ((ancho - anchoDino / 2) / ancho) * 100;

    const porcentajeMinimo =
        (anchoDino / 2 / ancho) * 100;

    if (moverIzquierda) posicionDino -= 1.2;
    if (moverDerecha) posicionDino += 1.2;

    posicionDino = Math.max(
        porcentajeMinimo,
        Math.min(porcentajeMaximo, posicionDino)
    );

    dino.style.left = posicionDino + "%";
}

function crearObjeto() {
    if (!jugando) return;

    const esBomba = Math.random() < 0.22;

    const elemento = document.createElement("div");

    elemento.className = "objeto";

    if (esBomba) {
        elemento.textContent = "💣";
        elemento.classList.add("bomba");
    } else {
        elemento.textContent =
            alimentos[Math.floor(Math.random() * alimentos.length)];
    }

    const ancho = zona.clientWidth;
    const margen = 35;

    const x = margen + Math.random() * (ancho - margen * 2);

    elemento.style.left = x + "px";

    zona.appendChild(elemento);

    objetos.push({
        elemento: elemento,
        x: x,
        y: -55,
        bomba: esBomba,
        procesado: false
    });
}

function mostrarEfecto(texto, x, y) {
    const efecto = document.createElement("div");

    efecto.className = "efecto";
    efecto.textContent = texto;

    efecto.style.left = x + "px";
    efecto.style.top = y + "px";

    zona.appendChild(efecto);

    setTimeout(() => efecto.remove(), 650);
}

function colision(objeto) {
    const zonaRect = zona.getBoundingClientRect();
    const dinoRect = dino.getBoundingClientRect();

    const objetoIzquierda = objeto.x;
    const objetoDerecha = objeto.x + 50;

    const objetoArriba = objeto.y;
    const objetoAbajo = objeto.y + 50;

    const dinoIzquierda = dinoRect.left - zonaRect.left;
    const dinoDerecha = dinoIzquierda + dinoRect.width;

    const dinoArriba = dinoRect.top - zonaRect.top;
    const dinoAbajo = dinoArriba + dinoRect.height;

    return (
        objetoDerecha > dinoIzquierda + 10 &&
        objetoIzquierda < dinoDerecha - 10 &&
        objetoAbajo > dinoArriba + 15 &&
        objetoArriba < dinoAbajo - 10
    );
}

function actualizarJuego(timestamp) {
    if (!jugando) return;

    if (!ultimoTiempo) ultimoTiempo = timestamp;

    const delta = Math.min((timestamp - ultimoTiempo) / 16.67, 2);
    ultimoTiempo = timestamp;

    const segundos = (Date.now() - inicioPartida) / 1000;

    // La velocidad aumenta gradualmente con el tiempo.
    velocidad = Math.min(2 + segundos * 0.055, 8);

    // Se crean objetos cada vez más rápido.
    const intervalo = Math.max(320, 1000 - segundos * 13);

    if (timestamp - tiempoCreacion >= intervalo) {
        crearObjeto();
        tiempoCreacion = timestamp;
    }

    if (timestamp - ultimoMovimiento >= 16) {
        moverDino();
        ultimoMovimiento = timestamp;
    }

    for (let i = objetos.length - 1; i >= 0; i--) {

        const objeto = objetos[i];

        objeto.y += velocidad * delta;

        objeto.elemento.style.top = objeto.y + "px";

        if (colision(objeto) && !objeto.procesado) {

            objeto.procesado = true;

            if (objeto.bomba) {

                vidas--;

                mostrarEfecto("-1 ❤️", objeto.x, objeto.y);

                actualizarInterfaz();

                if (vidas <= 0) {
                    objeto.elemento.remove();
                    objetos.splice(i, 1);
                    terminarJuego();
                    return;
                }

            } else {

                puntos += 10;

                mostrarEfecto("+10", objeto.x, objeto.y);

                actualizarInterfaz();
            }

            objeto.elemento.remove();
            objetos.splice(i, 1);

            continue;
        }

        // Los alimentos que se escapan no quitan vidas.
        if (objeto.y > zona.clientHeight) {
            objeto.elemento.remove();
            objetos.splice(i, 1);
        }
    }

    animacion = requestAnimationFrame(actualizarJuego);
}

function limpiarJuego() {
    clearInterval(intervaloCreacion);

    if (animacion) {
        cancelAnimationFrame(animacion);
        animacion = null;
    }

    objetos.forEach(objeto => objeto.elemento.remove());
    objetos = [];

    zona.querySelectorAll(".efecto").forEach(e => e.remove());

    moverIzquierda = false;
    moverDerecha = false;
}

function iniciarJuego() {
    limpiarJuego();

    document.getElementById("pantallaInicio").classList.add("oculto");
    document.getElementById("pantallaFinal").classList.add("oculto");

    puntos = 0;
    vidas = 3;
    velocidad = 2;

    posicionDino = 50;
    dino.style.left = "50%";

    jugando = true;

    ultimoTiempo = 0;
    tiempoCreacion = 0;
    inicioPartida = Date.now();
    ultimoMovimiento = 0;

    actualizarInterfaz();

    animacion = requestAnimationFrame(actualizarJuego);
}

async function guardarPuntaje() {
    if (puntos <= 0) {
        document.getElementById("resultadoGuardado").textContent =
            "No conseguiste puntos para guardar.";
        return;
    }

    document.getElementById("resultadoGuardado").textContent =
        "Guardando tu puntuación...";

    try {
        const datos = new URLSearchParams();

        datos.append("juego", "hamburguesas");
        datos.append("puntos", puntos);

        const respuesta = await fetch("guardar_puntaje.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos
        });

        const resultado = await respuesta.json();

        if (!resultado.ok) {
            throw new Error(resultado.mensaje);
        }

        recordActual = Math.max(recordActual, resultado.record);

        actualizarInterfaz();

        document.getElementById("resultadoGuardado").textContent =
            "¡Tu puntuación se guardó correctamente!";

    } catch (error) {
        document.getElementById("resultadoGuardado").textContent =
            "No se pudo guardar la puntuación. Inténtalo nuevamente.";

        console.error(error);
    }
}

function terminarJuego() {
    if (!jugando) return;

    jugando = false;

    limpiarJuego();

    document.getElementById("resumenFinal").textContent =
        `Conseguiste ${puntos} puntos y atrapaste comida hasta perder tus tres vidas.`;

    document.getElementById("pantallaFinal").classList.remove("oculto");

    guardarPuntaje();
}

// Teclado
document.addEventListener("keydown", function(event) {
    if (!jugando) return;

    if (event.key === "ArrowLeft" || event.key.toLowerCase() === "a") {
        moverIzquierda = true;
        event.preventDefault();
    }

    if (event.key === "ArrowRight" || event.key.toLowerCase() === "d") {
        moverDerecha = true;
        event.preventDefault();
    }
});

document.addEventListener("keyup", function(event) {
    if (event.key === "ArrowLeft" || event.key.toLowerCase() === "a") {
        moverIzquierda = false;
    }

    if (event.key === "ArrowRight" || event.key.toLowerCase() === "d") {
        moverDerecha = false;
    }
});

// Controles táctiles
function configurarControl(boton, direccion) {

    boton.addEventListener("pointerdown", function(event) {
        event.preventDefault();

        if (!jugando) return;

        if (direccion === "izquierda") moverIzquierda = true;
        if (direccion === "derecha") moverDerecha = true;

        boton.setPointerCapture(event.pointerId);
    });

    function detener() {
        if (direccion === "izquierda") moverIzquierda = false;
        if (direccion === "derecha") moverDerecha = false;
    }

    boton.addEventListener("pointerup", detener);
    boton.addEventListener("pointercancel", detener);
    boton.addEventListener("lostpointercapture", detener);
}

configurarControl(
    document.getElementById("izquierda"),
    "izquierda"
);

configurarControl(
    document.getElementById("derecha"),
    "derecha"
);

function volverArcade() {
    window.location.href = "index.php";
}

actualizarInterfaz();
</script>

</body>
</html>
