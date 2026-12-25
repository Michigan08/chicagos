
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
      AND juego = 'memoria'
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
<title>Sudoku | Chicago's Arcade</title>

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
    max-width: 850px;
    margin: auto;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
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
    text-decoration: none;
    color: #f5f0e8;
    background: #29231e;
    padding: 11px 17px;
    border-radius: 9px;
}

h1 {
    text-align: center;
    color: #dba33d;
    margin: 20px 0 8px;
    font-size: 32px;
}

.descripcion {
    text-align: center;
    color: #b9aea1;
    margin-bottom: 25px;
}

.informacion {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 22px;
}

.dato {
    background: #1d1916;
    border: 1px solid #393027;
    border-radius: 12px;
    padding: 15px 8px;
    text-align: center;
}

.dato small {
    display: block;
    color: #a99c8d;
    margin-bottom: 7px;
}

.dato strong {
    color: #dba33d;
    font-size: 21px;
}

.tablero-contenedor {
    display: flex;
    justify-content: center;
    overflow-x: auto;
    padding: 5px 0 15px;
}

#tablero {
    display: grid;
    grid-template-columns: repeat(9, minmax(0, 1fr));
    width: min(100%, 540px);
    aspect-ratio: 1;
    border: 3px solid #dba33d;
    background: #f5f0e8;
}

.celda {
    min-width: 0;
    border: 1px solid #bdb3a6;
    text-align: center;
    color: #171310;
    font-size: clamp(15px, 3.5vw, 25px);
    font-weight: bold;
    background: #f5f0e8;
    outline: none;
    width: 100%;
    height: 100%;
    border-radius: 0;
}

.celda:focus {
    background: #ffe6a9;
}

.celda.fija {
    background: #ded5c8;
    color: #33271c;
}

.celda:nth-child(3n) {
    border-right: 2px solid #544638;
}

.celda:nth-child(n+19):nth-child(-n+27),
.celda:nth-child(n+46):nth-child(-n+54) {
    border-bottom: 2px solid #544638;
}

.celda.incorrecta {
    background: #efaaa2;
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
    font-weight: bold;
    font-size: 15px;
    padding: 13px 20px;
    border-radius: 9px;
    transition: .2s;
}

button:hover {
    transform: translateY(-2px);
}

.boton-principal {
    background: #dba33d;
    color: #171310;
}

.boton-secundario {
    background: #302820;
    color: #f5f0e8;
    border: 1px solid #574735;
}

#mensaje {
    min-height: 28px;
    text-align: center;
    color: #dba33d;
    margin-top: 15px;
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
    margin-bottom: 13px;
    font-size: 27px;
}

.caja p {
    color: #c7bbae;
    line-height: 1.6;
    margin-bottom: 18px;
}

.caja .acciones {
    margin-top: 20px;
}

@media(max-width: 520px) {
    body {
        padding: 15px 9px;
    }

    h1 {
        font-size: 26px;
    }

    .informacion {
        gap: 6px;
    }

    .dato {
        padding: 12px 5px;
    }

    .dato strong {
        font-size: 17px;
    }

    .celda {
        font-size: 17px;
    }

    button {
        padding: 12px 14px;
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

    <h1>🧩 Sudoku contrarreloj</h1>
    <p class="descripcion">
        Completa el tablero antes de que el tiempo se convierta en tu enemigo.
    </p>

    <section class="informacion">
        <div class="dato">
            <small>Nivel</small>
            <strong id="nivel">1</strong>
        </div>

        <div class="dato">
            <small>Tiempo</small>
            <strong id="tiempo">00:00</strong>
        </div>

        <div class="dato">
            <small>Tu récord</small>
            <strong id="record"><?= $record ?></strong>
        </div>
    </section>

    <div class="tablero-contenedor">
        <div id="tablero"></div>
    </div>

    <div class="acciones">
        <button class="boton-principal" onclick="comprobarSudoku()">
            Comprobar
        </button>

        <button class="boton-secundario" onclick="reiniciarNivel()">
            Reiniciar tablero
        </button>
    </div>

    <p id="mensaje"></p>

</div>

<div class="overlay" id="pantallaInicio">
    <div class="caja">
        <h2>🧩 Sudoku Chicago's</h2>
        <p>
            Completa cada tablero correctamente para avanzar.
            Cada nivel tendrá un Sudoku diferente y será más difícil.
            ¡Intenta hacerlo en el menor tiempo posible!
        </p>
        <button class="boton-principal" onclick="iniciarJuego()">
            Comenzar partida
        </button>
    </div>
</div>

<div class="overlay oculto" id="pantallaVictoria">
    <div class="caja">
        <h2>¡Nivel completado! 🎉</h2>
        <p id="resumenNivel"></p>

        <div class="acciones">
            <button class="boton-principal" onclick="siguienteNivel()">
                Siguiente nivel
            </button>

            <button class="boton-secundario" onclick="volverArcade()">
                Volver al Arcade
            </button>
        </div>
    </div>
</div>

<script>
let nivelActual = 1;
let segundos = 0;
let temporizador = null;
let jugando = false;

let solucion = [];
let puzzleOriginal = [];
let puntosAcumulados = 0;
let recordActual = <?= $record ?>;

const tablero = document.getElementById("tablero");
const mensaje = document.getElementById("mensaje");

function mezclar(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

function crearVacio() {
    return Array.from({length: 9}, () => Array(9).fill(0));
}

function candidatos(grid, fila, columna) {
    const usados = new Set();

    for (let i = 0; i < 9; i++) {
        usados.add(grid[fila][i]);
        usados.add(grid[i][columna]);
    }

    const inicioFila = Math.floor(fila / 3) * 3;
    const inicioColumna = Math.floor(columna / 3) * 3;

    for (let f = inicioFila; f < inicioFila + 3; f++) {
        for (let c = inicioColumna; c < inicioColumna + 3; c++) {
            usados.add(grid[f][c]);
        }
    }

    return [1,2,3,4,5,6,7,8,9].filter(n => !usados.has(n));
}

function llenarTablero(grid) {
    for (let fila = 0; fila < 9; fila++) {
        for (let columna = 0; columna < 9; columna++) {
            if (grid[fila][columna] === 0) {
                const opciones = mezclar(candidatos(grid, fila, columna));

                for (const numero of opciones) {
                    grid[fila][columna] = numero;

                    if (llenarTablero(grid)) {
                        return true;
                    }
                }

                grid[fila][columna] = 0;
                return false;
            }
        }
    }

    return true;
}

// Cuenta soluciones hasta un máximo de 2.
function contarSoluciones(grid) {
    let mejor = null;
    let mejoresOpciones = null;

    for (let f = 0; f < 9; f++) {
        for (let c = 0; c < 9; c++) {
            if (grid[f][c] === 0) {
                const opciones = candidatos(grid, f, c);

                if (opciones.length === 0) return 0;

                if (!mejoresOpciones || opciones.length < mejoresOpciones.length) {
                    mejor = [f, c];
                    mejoresOpciones = opciones;
                }
            }
        }
    }

    if (!mejor) return 1;

    let total = 0;
    const [fila, columna] = mejor;

    for (const numero of mejoresOpciones) {
        grid[fila][columna] = numero;
        total += contarSoluciones(grid);
        grid[fila][columna] = 0;

        if (total >= 2) return 2;
    }

    return total;
}

function generarSudoku() {
    const completo = crearVacio();
    llenarTablero(completo);

    solucion = completo.map(fila => [...fila]);

    const puzzle = completo.map(fila => [...fila]);

    // La dificultad aumenta con cada nivel.
    const casillasVacias = Math.min(35 + (nivelActual - 1) * 2, 55);

    const posiciones = mezclar(
        Array.from({length: 81}, (_, i) => i)
    );

    let eliminadas = 0;

    for (const posicion of posiciones) {
        if (eliminadas >= casillasVacias) break;

        const fila = Math.floor(posicion / 9);
        const columna = posicion % 9;

        const anterior = puzzle[fila][columna];
        puzzle[fila][columna] = 0;

        const copia = puzzle.map(f => [...f]);

        if (contarSoluciones(copia) === 1) {
            eliminadas++;
        } else {
            puzzle[fila][columna] = anterior;
        }
    }

    puzzleOriginal = puzzle.map(fila => [...fila]);

    dibujarTablero();
}

function dibujarTablero() {
    tablero.innerHTML = "";

    for (let fila = 0; fila < 9; fila++) {
        for (let columna = 0; columna < 9; columna++) {
            const valor = puzzleOriginal[fila][columna];

            const celda = document.createElement("input");
            celda.type = "text";
            celda.inputMode = "numeric";
            celda.maxLength = 1;
            celda.className = "celda";

            celda.dataset.fila = fila;
            celda.dataset.columna = columna;

            if (valor !== 0) {
                celda.value = valor;
                celda.readOnly = true;
                celda.classList.add("fija");
            } else {
                celda.addEventListener("input", function() {
                    this.value = this.value.replace(/[^1-9]/g, "").slice(0, 1);
                    this.classList.remove("incorrecta");
                });
            }

            tablero.appendChild(celda);
        }
    }
}

function iniciarJuego() {
    document.getElementById("pantallaInicio").classList.add("oculto");
    iniciarNivel();
}

function iniciarNivel() {
    clearInterval(temporizador);

    segundos = 0;
    jugando = true;

    document.getElementById("nivel").textContent = nivelActual;
    document.getElementById("tiempo").textContent = "00:00";
    mensaje.textContent = "";

    generarSudoku();

    temporizador = setInterval(() => {
        if (!jugando) return;

        segundos++;

        const minutos = Math.floor(segundos / 60);
        const resto = segundos % 60;

        document.getElementById("tiempo").textContent =
            String(minutos).padStart(2, "0") + ":" +
            String(resto).padStart(2, "0");

    }, 1000);
}

function reiniciarNivel() {
    if (!jugando) return;

    dibujarTablero();
    mensaje.textContent = "Tablero reiniciado. ¡Inténtalo otra vez!";
}

function comprobarSudoku() {
    if (!jugando) return;

    const celdas = tablero.querySelectorAll(".celda");
    let correcto = true;
    let completo = true;

    celdas.forEach(celda => {
        const fila = Number(celda.dataset.fila);
        const columna = Number(celda.dataset.columna);
        const valor = Number(celda.value);

        celda.classList.remove("incorrecta");

        if (!valor) {
            completo = false;
            return;
        }

        if (valor !== solucion[fila][columna]) {
            correcto = false;
            celda.classList.add("incorrecta");
        }
    });

    if (!completo) {
        mensaje.textContent = "Todavía tienes casillas vacías.";
        return;
    }

    if (!correcto) {
        mensaje.textContent = "Hay números incorrectos. ¡Revisa las casillas rojas!";
        return;
    }

    completarNivel();
}

async function guardarPuntaje() {
    try {
        const datos = new URLSearchParams();
        datos.append("juego", "memoria");
        datos.append("puntos", puntosAcumulados);

        const respuesta = await fetch("guardar_puntaje.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: datos
        });

        const resultado = await respuesta.json();

        if (resultado.ok) {
            recordActual = Math.max(recordActual, resultado.record);
            document.getElementById("record").textContent = recordActual;
        }

    } catch (error) {
        console.error("No se pudo guardar el récord:", error);
    }
}

async function completarNivel() {
    jugando = false;
    clearInterval(temporizador);

    const bonificacion = Math.max(0, 300 - segundos);
    const puntosNivel = (nivelActual * 100) + bonificacion;

    puntosAcumulados += puntosNivel;

    await guardarPuntaje();

    document.getElementById("resumenNivel").textContent =
        `Completaste el nivel ${nivelActual} en ${segundos} segundos. ` +
        `Ganaste ${puntosNivel} puntos y llevas ${puntosAcumulados} puntos acumulados.`;

    document.getElementById("pantallaVictoria").classList.remove("oculto");
}

function siguienteNivel() {
    document.getElementById("pantallaVictoria").classList.add("oculto");

    nivelActual++;
    iniciarNivel();
}

function volverArcade() {
    window.location.href = "index.php";
}
</script>

</body>
</html>
