<?php
include("../config/db.php");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conexion->prepare("SELECT id, titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo FROM eventos_academicos WHERE id = ?");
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
    $titulo = trim($_POST["titulo"]);
    $descripcion = trim($_POST["descripcion"]);
    $fecha = $_POST["fecha"];
    $modalidad = $_POST["modalidad"];
    $cupo = $_POST["cupo"];

    if ($titulo == "" || $fecha == "" || $modalidad == "" || $cupo == "") {
        $error = "Todos los campos obligatorios deben completarse.";
    } elseif (!is_numeric($cupo) || (int) $cupo < 1) {
        $error = "El cupo debe ser un numero valido.";
    } else {
        $stmt = $conexion->prepare("UPDATE eventos_academicos SET titulo_evento = ?, descripcion = ?, fecha_evento = ?, modalidad = ?, cupo_maximo = ? WHERE id = ?");

        if ($stmt) {
            $cupo = (int) $cupo;
            $stmt->bind_param("ssssii", $titulo, $descripcion, $fecha, $modalidad, $cupo, $id);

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

    $f['titulo_evento'] = $titulo;
    $f['descripcion'] = $descripcion;
    $f['fecha_evento'] = $fecha;
    $f['modalidad'] = $modalidad;
    $f['cupo_maximo'] = $cupo;
}

include("../includes/header.php");
?>

<?php if (isset($error)) { ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>

<form method="POST">
<input class="form-control mb-2" name="titulo" required value="<?= htmlspecialchars($f['titulo_evento']) ?>">

<textarea class="form-control mb-2" name="descripcion"><?= htmlspecialchars($f['descripcion']) ?></textarea>

<input type="datetime-local" class="form-control mb-2" name="fecha" required value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($f['fecha_evento']))) ?>">

<select class="form-control mb-2" name="modalidad" required>
<option value="Presencial" <?= $f['modalidad'] == "Presencial" ? "selected" : "" ?>>Presencial</option>
<option value="Virtual" <?= $f['modalidad'] == "Virtual" ? "selected" : "" ?>>Virtual</option>
<option value="Hibrido" <?= $f['modalidad'] == "Hibrido" ? "selected" : "" ?>>Hibrido</option>
</select>

<input type="number" class="form-control mb-2" name="cupo" required min="1" value="<?= (int) $f['cupo_maximo'] ?>">

<button class="btn btn-success">Actualizar</button>
</form>

<?php include("../includes/footer.php"); ?>
