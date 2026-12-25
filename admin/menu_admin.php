
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../conexion.php";

$consulta = $conexion->query(
    "SELECT * FROM productos ORDER BY fecha_creacion DESC"
);

$productos = $consulta->fetchAll();

$mensaje = $_GET["mensaje"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrar menú | Chicago's Parrilla</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #100e0d;
            color: #f5f0e8;
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .contenedor {
            max-width: 1100px;
            margin: auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        h1, h2 {
            color: #dba33d;
        }

        h2 {
            margin-bottom: 20px;
        }

        a {
            text-decoration: none;
        }

        .volver {
            background: #b72c27;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
        }

        .formulario {
            background: #211d1a;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 35px;
        }

        .campos {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .campo.completo {
            grid-column: 1 / -1;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #51463b;
            border-radius: 8px;
            background: #100e0d;
            color: white;
            font-size: 15px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        button {
            border: none;
            cursor: pointer;
            padding: 13px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .guardar {
            margin-top: 20px;
            background: #dba33d;
            color: #100e0d;
        }

        .productos {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        .producto {
            background: #211d1a;
            border-radius: 12px;
            overflow: hidden;
        }

        .producto img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #332d27;
        }

        .informacion {
            padding: 16px;
        }

        .informacion h3 {
            color: #dba33d;
            margin-bottom: 8px;
        }

        .informacion p {
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .precio {
            font-size: 20px;
            font-weight: bold;
            margin: 12px 0;
        }

        .estado {
            color: #dba33d;
        }

        /* BOTONES SIMÉTRICOS */

        .acciones {
            display: flex;
            gap: 10px;
            width: 100%;
            margin-top: 15px;
        }

        .acciones a,
        .acciones button {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 0;
            height: 42px;
            padding: 0 12px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            cursor: pointer;
        }

        .acciones form {
            display: flex;
            flex: 1;
            min-width: 0;
        }

        .editar {
            background: #dba33d;
            color: #100e0d;
        }

        .eliminar {
            background: #b72c27;
            color: white;
        }

        .mensaje {
            background: #30291f;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        /* VENTANA DE CONFIRMACIÓN */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal.activo {
            display: flex;
        }

        .modal-contenido {
            background: #211d1a;
            border: 1px solid #51463b;
            border-radius: 18px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: aparecer 0.2s ease;
        }

        .modal-icono {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .modal-contenido h2 {
            margin-bottom: 12px;
        }

        .modal-contenido p {
            color: #c9c0b5;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .modal-botones {
            display: flex;
            gap: 12px;
        }

        .modal-botones button {
            flex: 1;
            min-height: 43px;
        }

        .cancelar {
            background: #51463b;
            color: white;
        }

        .confirmar {
            background: #b72c27;
            color: white;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .campos {
                grid-template-columns: 1fr;
            }

            .campo.completo {
                grid-column: auto;
            }

            .modal-botones {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <header>
        <h1>Chicago's Parrilla</h1>

        <a class="volver" href="index.php">
            Volver al panel
        </a>
    </header>

    <?php if ($mensaje === "creado"): ?>
        <div class="mensaje">Producto agregado correctamente.</div>

    <?php elseif ($mensaje === "actualizado"): ?>
        <div class="mensaje">Producto actualizado correctamente.</div>

    <?php elseif ($mensaje === "eliminado"): ?>
        <div class="mensaje">Producto eliminado correctamente.</div>

    <?php elseif ($mensaje === "error"): ?>
        <div class="mensaje">No se pudo completar la operación. Revisa los datos.</div>
    <?php endif; ?>

    <section class="formulario">

        <h2>Agregar producto</h2>

        <form action="guardar_producto.php"
              method="POST"
              enctype="multipart/form-data">

            <div class="campos">

                <div class="campo">
                    <label>Nombre del producto</label>
                    <input type="text" name="nombre" maxlength="150" required>
                </div>

                <div class="campo">
                    <label>Categoría</label>

                    <select name="categoria" required>
                        <option value="">Selecciona una categoría</option>
                        <option value="Hamburguesas">Hamburguesas</option>
                        <option value="Perros calientes">Perros calientes</option>
                        <option value="Salchipapas">Salchipapas</option>
                        <option value="Comidas rápidas">Comidas rápidas</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Otros">Otros</option>
                    </select>
                </div>

                <div class="campo completo">
                    <label>Ingredientes</label>
                    <textarea name="ingredientes" required
                        placeholder="Carne, queso, lechuga, tomate..."></textarea>
                </div>

                <div class="campo">
                    <label>Precio (COP)</label>
                    <input type="number" name="precio"
                        min="0" step="100" required>
                </div>

                <div class="campo">
                    <label>Fotografía</label>
                    <input type="file" name="imagen"
                        accept="image/jpeg,image/png,image/webp" required>
                </div>

                <div class="campo completo">
                    <label>Comentario (opcional)</label>
                    <textarea name="comentario"
                        placeholder="Un comentario adicional..."></textarea>
                </div>

            </div>

            <button class="guardar" type="submit">
                Agregar producto
            </button>

        </form>

    </section>

    <section>

        <h2>Productos registrados (<?= count($productos) ?>)</h2>

        <div class="productos">

            <?php foreach ($productos as $producto): ?>

                <article class="producto">

                    <img
                        src="../img/<?= htmlspecialchars($producto["imagen"]) ?>"
                        alt="<?= htmlspecialchars($producto["nombre"]) ?>"
                    >

                    <div class="informacion">

                        <h3>
                            <?= htmlspecialchars($producto["nombre"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($producto["categoria"]) ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($producto["ingredientes"]) ?>
                        </p>

                        <?php if (!empty($producto["comentario"])): ?>
                            <p><?= htmlspecialchars($producto["comentario"]) ?></p>
                        <?php endif; ?>

                        <p class="precio">
                            $<?= number_format((float)$producto["precio"], 0, ",", ".") ?>
                        </p>

                        <p class="estado">
                            <?= $producto["disponible"] ? "Disponible" : "Agotado" ?>
                        </p>

                        <div class="acciones">

                            <a class="editar"
                               href="editar_producto.php?id=<?= (int)$producto["id"] ?>">
                                Editar
                            </a>

                            <form action="eliminar_producto.php"
                                  method="POST"
                                  class="form-eliminar">

                                <input type="hidden" name="id"
                                       value="<?= (int)$producto["id"] ?>">

                                <button type="button"
                                        class="eliminar"
                                        onclick="abrirConfirmacion(this)">
                                    Eliminar
                                </button>

                            </form>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

            <?php if (count($productos) === 0): ?>
                <p>Aún no hay productos registrados.</p>
            <?php endif; ?>

        </div>

    </section>

</div>

<!-- VENTANA PERSONALIZADA -->

<div class="modal" id="modalEliminar">

    <div class="modal-contenido">

        <div class="modal-icono">⚠️</div>

        <h2>¿Eliminar producto?</h2>

        <p>
            Esta acción eliminará el producto del menú
            y su fotografía. No podrás recuperar esta información.
        </p>

        <div class="modal-botones">

            <button type="button"
                    class="cancelar"
                    onclick="cerrarConfirmacion()">
                Cancelar
            </button>

            <button type="button"
                    class="confirmar"
                    onclick="confirmarEliminacion()">
                Sí, eliminar
            </button>

        </div>

    </div>

</div>

<script>
    let formularioEliminar = null;

    function abrirConfirmacion(boton) {
        formularioEliminar = boton.closest("form");

        document.getElementById("modalEliminar")
            .classList.add("activo");
    }

    function cerrarConfirmacion() {
        document.getElementById("modalEliminar")
            .classList.remove("activo");

        formularioEliminar = null;
    }

    function confirmarEliminacion() {
        if (formularioEliminar) {
            formularioEliminar.submit();
        }
    }

    // Cerrar al hacer clic fuera de la ventana
    document.getElementById("modalEliminar")
        .addEventListener("click", function(event) {
            if (event.target === this) {
                cerrarConfirmacion();
            }
        });

    // Cerrar con la tecla Escape
    document.addEventListener("keydown", function(event) {
        if (event.key === "Escape") {
            cerrarConfirmacion();
        }
    });
</script>

</body>
</html>
