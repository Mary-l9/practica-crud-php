<?php
include("../config/db.php");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conexion->prepare("SELECT id, numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo FROM equipos_laboratorio WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$f = $res->fetch_assoc();
$stmt->close();

if (!$f) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $serie = trim($_POST['serie']);
    $nombre = trim($_POST['nombre']);
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha'];
    $estado = $_POST['estado'];

    if ($serie == "" || $nombre == "" || $tipo == "" || $fecha == "" || $estado == "") {
        $error = "Todos los campos deben completarse.";
    } elseif ($estado !== "0" && $estado !== "1") {
        $error = "El estado seleccionado no es valido.";
    } else {
        $stmt = $conexion->prepare("UPDATE equipos_laboratorio SET numero_serie = ?, nombre_equipo = ?, tipo = ?, fecha_adquisicion = ?, estado_operativo = ? WHERE id = ?");

        if ($stmt) {
            $estadoInt = (int) $estado;
            $stmt->bind_param("ssssii", $serie, $nombre, $tipo, $fecha, $estadoInt, $id);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: index.php");
                exit;
            }

            $error = "Error al actualizar: " . $stmt->error;
            $stmt->close();
        } else {
            $error = "Error en la consulta: " . $conexion->error;
        }
    }

    $f['numero_serie'] = $serie;
    $f['nombre_equipo'] = $nombre;
    $f['tipo'] = $tipo;
    $f['fecha_adquisicion'] = $fecha;
    $f['estado_operativo'] = $estado;
}

include("../includes/header.php");
?>

<h2>Editar Equipo</h2>

<?php if (isset($error)) { ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>

<form method="POST">
<input class="form-control mb-2" name="serie" required value="<?= htmlspecialchars($f['numero_serie']) ?>">
<input class="form-control mb-2" name="nombre" required value="<?= htmlspecialchars($f['nombre_equipo']) ?>">

<select class="form-control mb-2" name="tipo" required>
<option value="Computadora" <?= $f['tipo'] == "Computadora" ? "selected" : "" ?>>Computadora</option>
<option value="Proyector" <?= $f['tipo'] == "Proyector" ? "selected" : "" ?>>Proyector</option>
<option value="Servidor" <?= $f['tipo'] == "Servidor" ? "selected" : "" ?>>Servidor</option>
<option value="Redes" <?= $f['tipo'] == "Redes" ? "selected" : "" ?>>Redes</option>
</select>

<input type="date" class="form-control mb-2" name="fecha" required value="<?= htmlspecialchars($f['fecha_adquisicion']) ?>">

<select class="form-control mb-2" name="estado" required>
<option value="1" <?= (string) $f['estado_operativo'] === "1" ? "selected" : "" ?>>Activo</option>
<option value="0" <?= (string) $f['estado_operativo'] === "0" ? "selected" : "" ?>>En Reparacion</option>
</select>

<button class="btn btn-success">Actualizar</button>
</form>

<?php include("../includes/footer.php"); ?>
