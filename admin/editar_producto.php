
<?php

session_start();

if (!isset($_SESSION["usuario_id"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../conexion.php";

function volverMenu($mensaje = "error") {
    header("Location: menu_admin.php?mensaje=" . $mensaje);
    exit;
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
}

if (!$id || $id < 1) {
    volverMenu();
}

// Buscar el producto
$consulta = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
$consulta->execute([$id]);
$producto = $consulta->fetch();

if (!$producto) {
    volverMenu();
}

// Guardar modificaciones
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $ingredientes = trim($_POST["ingredientes"] ?? "");
    $precio = $_POST["precio"] ?? "";
    $comentario = trim($_POST["comentario"] ?? "");
    $disponible = isset($_POST["disponible"]) ? 1 : 0;

    if (
        $nombre === "" ||
        $categoria === "" ||
        $ingredientes === "" ||
        !is_numeric($precio) ||
        (float)$precio < 0
    ) {
        volverMenu();
    }

    $imagenActual = $producto["imagen"];
    $imagenNueva = null;
    $rutaImagenNueva = null;

    // Comprobar si se subió una fotografía nueva
    if (
        isset($_FILES["imagen"]) &&
        $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {
        $archivo = $_FILES["imagen"];

        if ($archivo["error"] !== UPLOAD_ERR_OK ||
            $archivo["size"] > 4 * 1024 * 1024) {
            volverMenu();
        }

        $tiposPermitidos = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($archivo["tmp_name"]);

        if (!isset($tiposPermitidos[$tipo])) {
            volverMenu();
        }

        $carpeta = __DIR__ . "/../img/productos/";

        if (!is_dir($carpeta) && !mkdir($carpeta, 0755, true)) {
            volverMenu();
        }

        $nombreArchivo = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipo];
        $rutaImagenNueva = $carpeta . $nombreArchivo;

        if (!move_uploaded_file($archivo["tmp_name"], $rutaImagenNueva)) {
            volverMenu();
        }

        $imagenNueva = "productos/" . $nombreArchivo;
    }

    try {
        $imagenFinal = $imagenNueva ?? $imagenActual;

        $sql = "UPDATE productos SET
                    nombre = :nombre,
                    categoria = :categoria,
                    ingredientes = :ingredientes,
                    precio = :precio,
                    comentario = :comentario,
                    imagen = :imagen,
                    disponible = :disponible
                WHERE id = :id";

        $actualizar = $conexion->prepare($sql);

        $actualizar->execute([
            ":nombre" => $nombre,
            ":categoria" => $categoria,
            ":ingredientes" => $ingredientes,
            ":precio" => $precio,
            ":comentario" => $comentario !== "" ? $comentario : null,
            ":imagen" => $imagenFinal,
            ":disponible" => $disponible,
            ":id" => $id
        ]);

        // Si se cambió la fotografía, eliminar la anterior
        if ($imagenNueva !== null) {
            $anterior = $producto["imagen"];

            if (
                strpos($anterior, "productos/") === 0 &&
                basename($anterior) === substr($anterior, strlen("productos/"))
            ) {
                $rutaAnterior = __DIR__ . "/../img/" . $anterior;

                if (is_file($rutaAnterior)) {
                    unlink($rutaAnterior);
                }
            }
        }

        volverMenu("actualizado");

    } catch (PDOException $e) {

        if ($rutaImagenNueva && is_file($rutaImagenNueva)) {
            unlink($rutaImagenNueva);
        }

        volverMenu();
    }
}

// Categorías disponibles
$categorias = [
    "Hamburguesas",
    "Perros calientes",
    "Salchipapas",
    "Comidas rápidas",
    "Bebidas",
    "Otros"
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar producto | Chicago's Parrilla</title>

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
            padding: 25px;
        }

        .contenedor {
            max-width: 750px;
            margin: 30px auto;
            background: #211d1a;
            padding: 30px;
            border-radius: 15px;
        }

        h1 {
            color: #dba33d;
            margin-bottom: 25px;
        }

        .campo {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            background: #100e0d;
            color: white;
            border: 1px solid #51463b;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .foto-actual {
            width: 100%;
            max-width: 280px;
            height: 190px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
            margin-bottom: 12px;
        }

        .disponibilidad {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .disponibilidad input {
            width: auto;
        }

        .botones {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .volver {
            flex: 1;
            padding: 13px;
            border: none;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        button {
            background: #dba33d;
            color: #100e0d;
        }

        .volver {
            background: #51463b;
            color: white;
        }

        @media (max-width: 500px) {
            .contenedor {
                padding: 20px;
            }

            .botones {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Editar producto</h1>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= (int)$producto["id"] ?>">

        <div class="campo">
            <label>Nombre del producto</label>
            <input
                type="text"
                name="nombre"
                maxlength="150"
                value="<?= htmlspecialchars($producto["nombre"]) ?>"
                required
            >
        </div>

        <div class="campo">
            <label>Categoría</label>
            <select name="categoria" required>
                <?php foreach ($categorias as $categoria): ?>
                    <option
                        value="<?= htmlspecialchars($categoria) ?>"
                        <?= $producto["categoria"] === $categoria ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($categoria) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label>Ingredientes</label>
            <textarea name="ingredientes" required><?= htmlspecialchars($producto["ingredientes"]) ?></textarea>
        </div>

        <div class="campo">
            <label>Precio (COP)</label>
            <input
                type="number"
                name="precio"
                min="0"
                step="100"
                value="<?= htmlspecialchars((string)$producto["precio"]) ?>"
                required
            >
        </div>

        <div class="campo">
            <label>Comentario (opcional)</label>
            <textarea name="comentario"><?= htmlspecialchars($producto["comentario"] ?? "") ?></textarea>
        </div>

        <div class="campo">
            <label>Fotografía actual</label>

            <img
                class="foto-actual"
                src="../img/<?= htmlspecialchars($producto["imagen"]) ?>"
                alt="Fotografía actual del producto"
            >

            <label>Seleccionar una fotografía nueva (opcional)</label>
            <input
                type="file"
                name="imagen"
                accept="image/jpeg,image/png,image/webp"
            >
        </div>

        <div class="campo disponibilidad">
            <input
                type="checkbox"
                name="disponible"
                id="disponible"
                <?= $producto["disponible"] ? "checked" : "" ?>
            >

            <label for="disponible">Producto disponible</label>
        </div>

        <div class="botones">
            <button type="submit">Guardar cambios</button>
            <a href="menu_admin.php" class="volver">Cancelar</a>
        </div>

    </form>

</div>

</body>
</html>
