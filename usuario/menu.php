
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "usuario") {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../conexion.php";

$consultaEstado = $conexion->query(
    "SELECT negocio_abierto FROM configuracion WHERE id = 1"
);

$configuracion = $consultaEstado->fetch();
$negocioAbierto = $configuracion
    ? (bool)$configuracion["negocio_abierto"]
    : false;

$consultaProductos = $conexion->query(
    "SELECT * FROM productos ORDER BY categoria ASC, nombre ASC"
);

$productos = $consultaProductos->fetchAll();

$categorias = [];

foreach ($productos as $producto) {
    if (!in_array($producto["categoria"], $categorias)) {
        $categorias[] = $producto["categoria"];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Menú | Chicago's Parrilla</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #100e0d;
    color: #f5f0e8;
}

header {
    background: #191614;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #332b24;
}

.logo {
    color: #dba33d;
    font-size: 25px;
    font-weight: bold;
    letter-spacing: 2px;
}

.logo span {
    display: block;
    color: #f5f0e8;
    font-size: 11px;
    letter-spacing: 5px;
    text-align: center;
}

.encabezado-botones {
    display: flex;
    align-items: center;
    gap: 12px;
}

.volver, .boton-carrito {
    text-decoration: none;
    color: #f5f0e8;
    border: 1px solid #dba33d;
    padding: 11px 17px;
    border-radius: 8px;
    cursor: pointer;
    background: transparent;
    font-size: 14px;
}

.boton-carrito {
    background: #dba33d;
    color: #100e0d;
    font-weight: bold;
}

.contador {
    background: #100e0d;
    color: #dba33d;
    padding: 3px 7px;
    border-radius: 20px;
    margin-left: 5px;
}

.contenedor {
    width: 90%;
    max-width: 1250px;
    margin: 40px auto;
}

.titulo {
    text-align: center;
    margin-bottom: 30px;
}

.titulo h1 {
    font-size: 38px;
    color: #dba33d;
    margin-bottom: 10px;
}

.titulo p {
    color: #b9afa3;
}

.estado {
    padding: 15px;
    text-align: center;
    border-radius: 10px;
    margin-bottom: 30px;
    font-weight: bold;
}

.abierto {
    background: #173d28;
    color: #75d99b;
}

.cerrado {
    background: #461d1b;
    color: #ff9993;
}

.buscador {
    width: 100%;
    max-width: 450px;
    display: block;
    margin: 0 auto 25px;
    padding: 14px 18px;
    background: #211d19;
    border: 1px solid #45382c;
    border-radius: 10px;
    color: white;
    font-size: 15px;
    outline: none;
}

.buscador:focus {
    border-color: #dba33d;
}

.categorias {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 35px;
}

.categoria-btn {
    background: #211d19;
    border: 1px solid #45382c;
    color: #f5f0e8;
    padding: 10px 18px;
    border-radius: 25px;
    cursor: pointer;
}

.categoria-btn:hover,
.categoria-btn.activa {
    background: #dba33d;
    color: #100e0d;
}

.productos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.producto {
    background: #1b1815;
    border: 1px solid #352d25;
    border-radius: 15px;
    overflow: hidden;
    transition: .3s;
}

.producto:hover {
    transform: translateY(-4px);
    border-color: #dba33d;
}

.imagen-contenedor {
    width: 100%;
    height: 250px;
    background: #211d19;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px;
}

.imagen-contenedor img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.producto-info {
    padding: 20px;
}

.producto-info h3 {
    font-size: 21px;
    margin-bottom: 8px;
}

.categoria-texto {
    color: #dba33d;
    font-size: 13px;
    margin-bottom: 12px;
    text-transform: uppercase;
    font-weight: bold;
}

.ingredientes {
    color: #b9afa3;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 12px;
}

.comentario {
    color: #dba33d;
    font-size: 13px;
    font-style: italic;
    margin-bottom: 15px;
}

.precio {
    font-size: 23px;
    color: #dba33d;
    font-weight: bold;
    margin-bottom: 12px;
}

.disponibilidad {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 12px;
}

.disponible {
    background: #173d28;
    color: #75d99b;
}

.no-disponible {
    background: #461d1b;
    color: #ff9993;
}

.producto.agotado {
    opacity: .65;
}

.producto.agotado img {
    filter: grayscale(100%);
}

.agregar {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #dba33d;
    color: #100e0d;
    font-weight: bold;
    cursor: pointer;
    font-size: 14px;
}

.agregar:hover {
    background: #f0bd5b;
}

.agregar:disabled {
    background: #51473a;
    color: #aaa;
    cursor: not-allowed;
}

.sin-productos, .sin-resultados {
    text-align: center;
    color: #b9afa3;
    padding: 40px;
    grid-column: 1 / -1;
}

.sin-resultados {
    display: none;
}

/* CARRITO */

.modal-carrito {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.8);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    padding: 15px;
}

.modal-carrito.activo {
    display: flex;
}

.contenido-carrito {
    background: #191614;
    border: 1px solid #dba33d;
    border-radius: 16px;
    width: 100%;
    max-width: 520px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 25px;
}

.cabecera-carrito {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.cabecera-carrito h2 {
    color: #dba33d;
}

.cerrar-modal {
    background: transparent;
    color: white;
    border: none;
    font-size: 27px;
    cursor: pointer;
}

.item-carrito {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 15px 0;
    border-bottom: 1px solid #3b3026;
}

.item-info {
    flex: 1;
}

.item-info h4 {
    margin-bottom: 6px;
}

.item-info p {
    color: #dba33d;
    font-size: 14px;
}

.cantidad {
    display: flex;
    align-items: center;
    gap: 10px;
}

.cantidad button {
    background: #dba33d;
    border: none;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.eliminar {
    background: transparent !important;
    color: #ff7770;
    font-size: 18px;
}

.total {
    display: flex;
    justify-content: space-between;
    margin: 22px 0;
    font-size: 21px;
    font-weight: bold;
    color: #dba33d;
}

.campo-cliente {
    margin-bottom: 15px;
}

.campo-cliente label {
    display: block;
    margin-bottom: 7px;
    font-size: 14px;
}

.campo-cliente input,
.campo-cliente textarea {
    width: 100%;
    padding: 12px;
    background: #211d19;
    border: 1px solid #45382c;
    border-radius: 8px;
    color: white;
    outline: none;
    font-family: Arial;
}

.campo-cliente textarea {
    resize: vertical;
}

.whatsapp {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 9px;
    background: #25D366;
    color: white;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
}

.whatsapp:hover {
    background: #1da851;
}

.whatsapp:disabled {
    background: #555;
    cursor: not-allowed;
}

.vacio {
    text-align: center;
    color: #b9afa3;
    padding: 30px 0;
}

footer {
    text-align: center;
    padding: 30px;
    margin-top: 60px;
    background: #191614;
    color: #8f8377;
    font-size: 13px;
}

@media(max-width:600px) {
    header {
        padding: 15px 4%;
    }

    .logo {
        font-size: 19px;
    }

    .encabezado-botones {
        gap: 7px;
    }

    .volver, .boton-carrito {
        padding: 9px;
        font-size: 12px;
    }

    .titulo h1 {
        font-size: 30px;
    }

    .productos {
        grid-template-columns: 1fr;
    }

    .imagen-contenedor {
        height: 230px;
    }

    .contenido-carrito {
        padding: 18px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">
        CHICAGO'S
        <span>PARRILLA</span>
    </div>

    <div class="encabezado-botones">
        <a href="index.php" class="volver">← Volver</a>

        <button class="boton-carrito" onclick="abrirCarrito()">
            🛒 Carrito
            <span class="contador" id="contador">0</span>
        </button>
    </div>
</header>

<main class="contenedor">

    <div class="titulo">
        <h1>NUESTRO MENÚ</h1>
        <p>Descubre los sabores de Chicago's Parrilla.</p>
    </div>

    <?php if ($negocioAbierto): ?>
        <div class="estado abierto">
            ● RESTAURANTE ABIERTO
        </div>
    <?php else: ?>
        <div class="estado cerrado">
            ● RESTAURANTE CERRADO. No estamos recibiendo pedidos.
        </div>
    <?php endif; ?>

    <input
        type="text"
        id="buscador"
        class="buscador"
        placeholder="🔎 Buscar un producto..."
    >

    <div class="categorias">
        <button class="categoria-btn activa" data-categoria="todas">
            Todos
        </button>

        <?php foreach ($categorias as $categoria): ?>
            <button
                class="categoria-btn"
                data-categoria="<?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?>"
            >
                <?= htmlspecialchars($categoria) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="productos" id="listaProductos">

        <?php if (count($productos) > 0): ?>

            <?php foreach ($productos as $producto): ?>

                <article
                    class="producto <?= !$producto["disponible"] ? 'agotado' : '' ?>"
                    data-categoria="<?= htmlspecialchars($producto["categoria"], ENT_QUOTES, 'UTF-8') ?>"
                    data-nombre="<?= htmlspecialchars($producto["nombre"], ENT_QUOTES, 'UTF-8') ?>"
                >

                    <div class="imagen-contenedor">
                        <img
                            src="../img/<?= htmlspecialchars($producto["imagen"], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($producto["nombre"], ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy"
                        >
                    </div>

                    <div class="producto-info">

                        <h3><?= htmlspecialchars($producto["nombre"]) ?></h3>

                        <div class="categoria-texto">
                            <?= htmlspecialchars($producto["categoria"]) ?>
                        </div>

                        <p class="ingredientes">
                            <?= nl2br(htmlspecialchars($producto["ingredientes"])) ?>
                        </p>

                        <?php if (!empty($producto["comentario"])): ?>
                            <p class="comentario">
                                <?= htmlspecialchars($producto["comentario"]) ?>
                            </p>
                        <?php endif; ?>

                        <div class="precio">
                            $<?= number_format((float)$producto["precio"], 0, ',', '.') ?>
                        </div>

                        <?php if ($producto["disponible"]): ?>

                            <span class="disponibilidad disponible">
                                ✓ Disponible
                            </span>

                            <button
                                class="agregar"
                                onclick="agregarCarrito(
                                    <?= (int)$producto['id'] ?>,
                                    <?= htmlspecialchars(json_encode($producto['nombre']), ENT_QUOTES, 'UTF-8') ?>,
                                    <?= (float)$producto['precio'] ?>
                                )"
                                <?= !$negocioAbierto ? 'disabled' : '' ?>
                            >
                                + Agregar al carrito
                            </button>

                        <?php else: ?>

                            <span class="disponibilidad no-disponible">
                                ✕ No disponible
                            </span>

                            <button class="agregar" disabled>
                                Producto agotado
                            </button>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="sin-productos">
                <h2>¡Próximamente!</h2>
                <p>Estamos preparando nuestro menú.</p>
            </div>

        <?php endif; ?>

    </div>

    <div class="sin-resultados" id="sinResultados">
        No encontramos productos con esa búsqueda.
    </div>

</main>

<!-- VENTANA DEL CARRITO -->

<div class="modal-carrito" id="modalCarrito">
    <div class="contenido-carrito">

        <div class="cabecera-carrito">
            <h2>🛒 Mi pedido</h2>
            <button class="cerrar-modal" onclick="cerrarCarrito()">×</button>
        </div>

        <div id="listaCarrito"></div>

        <div class="total">
            <span>Total:</span>
            <span id="total">$0</span>
        </div>

        <div class="campo-cliente">
            <label for="nombreCliente">Tu nombre</label>
            <input
                type="text"
                id="nombreCliente"
                placeholder="Escribe tu nombre"
                maxlength="80"
            >
        </div>

        <div class="campo-cliente">
            <label for="direccionCliente">Dirección de entrega</label>
            <input
                type="text"
                id="direccionCliente"
                placeholder="Dirección o lugar de entrega"
                maxlength="150"
            >
        </div>

        <div class="campo-cliente">
            <label for="observaciones">Observaciones (opcional)</label>
            <textarea
                id="observaciones"
                rows="3"
                placeholder="Ejemplo: sin cebolla, salsa aparte..."
                maxlength="500"
            ></textarea>
        </div>

        <button
            class="whatsapp"
            id="botonWhatsapp"
            onclick="enviarWhatsApp()"
            <?= !$negocioAbierto ? 'disabled' : '' ?>
        >
            📲 Enviar pedido 
        </button>

    </div>
</div>

<footer>
   Chicago's Parrilla.
</footer>

<script>
// CAMBIA ESTE NÚMERO CUANDO TENGAS EL WHATSAPP DEL NEGOCIO
const NUMERO_WHATSAPP = "57 3214486161";

const NEGOCIO_ABIERTO = <?= $negocioAbierto ? 'true' : 'false' ?>;

let carrito = [];

function formatoPrecio(precio) {
    return "$" + precio.toLocaleString("es-CO");
}

function agregarCarrito(id, nombre, precio) {
    if (!NEGOCIO_ABIERTO) return;

    const existente = carrito.find(p => p.id === id);

    if (existente) {
        existente.cantidad++;
    } else {
        carrito.push({
            id: id,
            nombre: nombre,
            precio: precio,
            cantidad: 1
        });
    }

    actualizarCarrito();
}

function actualizarCarrito() {
    const lista = document.getElementById("listaCarrito");
    const contador = document.getElementById("contador");
    const totalElemento = document.getElementById("total");

    let cantidadTotal = 0;
    let total = 0;

    if (carrito.length === 0) {
        lista.innerHTML = '<div class="vacio">Tu carrito está vacío 🍔</div>';
    } else {
        lista.innerHTML = carrito.map(producto => {
            const subtotal = producto.precio * producto.cantidad;

            cantidadTotal += producto.cantidad;
            total += subtotal;

            return `
                <div class="item-carrito">
                    <div class="item-info">
                        <h4>${escaparHTML(producto.nombre)}</h4>
                        <p>${formatoPrecio(subtotal)}</p>
                    </div>

                    <div class="cantidad">
                        <button onclick="cambiarCantidad(${producto.id}, -1)">−</button>
                        <span>${producto.cantidad}</span>
                        <button onclick="cambiarCantidad(${producto.id}, 1)">+</button>
                        <button class="eliminar" onclick="eliminarProducto(${producto.id})">×</button>
                    </div>
                </div>
            `;
        }).join("");
    }

    carrito.forEach(producto => {
        // Total calculado a partir de los productos del carrito
    });

    total = carrito.reduce(
        (suma, producto) => suma + producto.precio * producto.cantidad,
        0
    );

    cantidadTotal = carrito.reduce(
        (suma, producto) => suma + producto.cantidad,
        0
    );

    contador.textContent = cantidadTotal;
    totalElemento.textContent = formatoPrecio(total);
}

function cambiarCantidad(id, cambio) {
    const producto = carrito.find(p => p.id === id);

    if (!producto) return;

    producto.cantidad += cambio;

    if (producto.cantidad <= 0) {
        eliminarProducto(id);
    } else {
        actualizarCarrito();
    }
}

function eliminarProducto(id) {
    carrito = carrito.filter(p => p.id !== id);
    actualizarCarrito();
}

function abrirCarrito() {
    document.getElementById("modalCarrito").classList.add("activo");
}

function cerrarCarrito() {
    document.getElementById("modalCarrito").classList.remove("activo");
}

function escaparHTML(texto) {
    return String(texto).replace(/[&<>"']/g, caracter => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[caracter]);
}

function enviarWhatsApp() {
    if (!NEGOCIO_ABIERTO) {
        alert("El restaurante está cerrado.");
        return;
    }

    if (carrito.length === 0) {
        alert("Agrega al menos un producto a tu carrito.");
        return;
    }

    const nombre = document.getElementById("nombreCliente").value.trim();
    const direccion = document.getElementById("direccionCliente").value.trim();
    const observaciones = document.getElementById("observaciones").value.trim();

    if (!nombre) {
        alert("Por favor, escribe tu nombre.");
        document.getElementById("nombreCliente").focus();
        return;
    }

    const total = carrito.reduce(
        (suma, producto) => suma + producto.precio * producto.cantidad,
        0
    );

    let mensaje = `🍔 *NUEVO PEDIDO - CHICAGO'S PARRILLA*\n\n`;
    mensaje += `👤 Cliente: ${nombre}\n`;

    if (direccion) {
        mensaje += `📍 Dirección: ${direccion}\n`;
    }

    mensaje += `\n*PRODUCTOS:*\n`;

    carrito.forEach(producto => {
        mensaje += `• ${producto.cantidad} x ${producto.nombre}`;
        mensaje += ` — ${formatoPrecio(producto.precio * producto.cantidad)}\n`;
    });

    mensaje += `\n💰 *TOTAL: ${formatoPrecio(total)}*\n`;

    if (observaciones) {
        mensaje += `\n📝 Observaciones: ${observaciones}\n`;
    }

    mensaje += `\n¡Hola! Quedo pendiente de la confirmación de mi pedido.`;

    const numero = NUMERO_WHATSAPP.replace(/\D/g, "");

    if (!/^57\d{10}$/.test(numero)) {
        alert("Todavía debes configurar el número de WhatsApp del restaurante en el código.");
        return;
    }

    const url = "https://wa.me/" + numero + "?text=" + encodeURIComponent(mensaje);

    window.open(url, "_blank");
}

// BUSCADOR Y CATEGORÍAS

const buscador = document.getElementById("buscador");
const botones = document.querySelectorAll(".categoria-btn");
const productos = document.querySelectorAll(".producto");
const sinResultados = document.getElementById("sinResultados");

let categoriaSeleccionada = "todas";

function filtrarProductos() {
    const busqueda = buscador.value.toLowerCase().trim();
    let visibles = 0;

    productos.forEach(producto => {
        const nombre = producto.dataset.nombre.toLowerCase();
        const categoria = producto.dataset.categoria;

        const coincideNombre = nombre.includes(busqueda);
        const coincideCategoria =
            categoriaSeleccionada === "todas" ||
            categoria === categoriaSeleccionada;

        if (coincideNombre && coincideCategoria) {
            producto.style.display = "";
            visibles++;
        } else {
            producto.style.display = "none";
        }
    });

    sinResultados.style.display = visibles === 0 ? "block" : "none";
}

buscador.addEventListener("input", filtrarProductos);

botones.forEach(boton => {
    boton.addEventListener("click", () => {
        botones.forEach(b => b.classList.remove("activa"));

        boton.classList.add("activa");
        categoriaSeleccionada = boton.dataset.categoria;

        filtrarProductos();
    });
});

// Cerrar el carrito al pulsar fuera de la ventana
document.getElementById("modalCarrito").addEventListener("click", function(event) {
    if (event.target === this) {
        cerrarCarrito();
    }
});

// Estado inicial
actualizarCarrito();
</script>

</body>
</html>
