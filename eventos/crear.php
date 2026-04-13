<?php
include("../config/db.php");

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
        $sql = "INSERT INTO eventos_academicos (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);

        if ($stmt) {
            $cupo = (int) $cupo;
            $stmt->bind_param("ssssi", $titulo, $descripcion, $fecha, $modalidad, $cupo);

            if ($stmt->execute()) {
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
<input class="form-control mb-2" name="titulo" placeholder="Titulo" required value="<?= isset($titulo) ? htmlspecialchars($titulo) : '' ?>">

<textarea class="form-control mb-2" name="descripcion"><?= isset($descripcion) ? htmlspecialchars($descripcion) : '' ?></textarea>

<input type="datetime-local" class="form-control mb-2" name="fecha" required value="<?= isset($fecha) ? htmlspecialchars($fecha) : '' ?>">

<select class="form-control mb-2" name="modalidad" required>
<option value="">Seleccione modalidad</option>
<option value="Presencial" <?= isset($modalidad) && $modalidad == "Presencial" ? "selected" : "" ?>>Presencial</option>
<option value="Virtual" <?= isset($modalidad) && $modalidad == "Virtual" ? "selected" : "" ?>>Virtual</option>
<option value="Hibrido" <?= isset($modalidad) && $modalidad == "Hibrido" ? "selected" : "" ?>>Hibrido</option>
</select>

<input type="number" class="form-control mb-2" name="cupo" required min="1" value="<?= isset($cupo) ? (int) $cupo : '' ?>">

<button class="btn btn-success">Guardar</button>
</form>

<?php include("../includes/footer.php"); ?>
