<?php
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $serie = trim($_POST['numero_serie']);
    $nombre = trim($_POST['nombre_equipo']);
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha'];
    $estado = $_POST['estado'];

    if ($serie == "" || $nombre == "" || $tipo == "" || $fecha == "" || $estado == "") {
        $error = "Todos los campos deben completarse.";
    } elseif ($estado !== "0" && $estado !== "1") {
        $error = "El estado seleccionado no es valido.";
    } else {
        $stmt = $conexion->prepare("INSERT INTO equipos_laboratorio (numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo) VALUES (?, ?, ?, ?, ?)");

        if ($stmt) {
            $estadoInt = (int) $estado;
            $stmt->bind_param("ssssi", $serie, $nombre, $tipo, $fecha, $estadoInt);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: index.php");
                exit;
            }

            $error = "Error al guardar: " . $stmt->error;
            $stmt->close();
        } else {
            $error = "Error en la consulta: " . $conexion->error;
        }
    }
}

include("../includes/header.php");
?>

<?php if (isset($error)) { ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>

<form method="POST">
    <input class="form-control mb-2" name="numero_serie" placeholder="Serie" required value="<?= isset($serie) ? htmlspecialchars($serie) : '' ?>">
    <input class="form-control mb-2" name="nombre_equipo" placeholder="Nombre" required value="<?= isset($nombre) ? htmlspecialchars($nombre) : '' ?>">

    <select class="form-control mb-2" name="tipo" required>
        <option value="">Seleccione tipo</option>
        <option value="Computadora" <?= isset($tipo) && $tipo == "Computadora" ? "selected" : "" ?>>Computadora</option>
        <option value="Proyector" <?= isset($tipo) && $tipo == "Proyector" ? "selected" : "" ?>>Proyector</option>
        <option value="Servidor" <?= isset($tipo) && $tipo == "Servidor" ? "selected" : "" ?>>Servidor</option>
        <option value="Redes" <?= isset($tipo) && $tipo == "Redes" ? "selected" : "" ?>>Redes</option>
    </select>

    <input type="date" class="form-control mb-2" name="fecha" required value="<?= isset($fecha) ? htmlspecialchars($fecha) : '' ?>">

    <select class="form-control mb-2" name="estado" required>
        <option value="1" <?= isset($estado) && $estado === "1" ? "selected" : "" ?>>Activo</option>
        <option value="0" <?= isset($estado) && $estado === "0" ? "selected" : "" ?>>En Reparacion</option>
    </select>

    <button class="btn btn-success">Guardar</button>
</form>

<?php include("../includes/footer.php"); ?>
