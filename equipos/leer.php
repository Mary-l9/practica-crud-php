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

include("../includes/header.php");
?>

<h2>Detalle del Equipo</h2>

<ul class="list-group">
<li class="list-group-item"><b>Serie:</b> <?= htmlspecialchars($f['numero_serie']) ?></li>
<li class="list-group-item"><b>Nombre:</b> <?= htmlspecialchars($f['nombre_equipo']) ?></li>
<li class="list-group-item"><b>Tipo:</b> <?= htmlspecialchars($f['tipo']) ?></li>
<li class="list-group-item"><b>Fecha:</b> <?= htmlspecialchars($f['fecha_adquisicion']) ?></li>
<li class="list-group-item"><b>Estado:</b> <?= (int) $f['estado_operativo'] === 1 ? "Activo" : "En Reparacion" ?></li>
</ul>

<a href="index.php" class="btn btn-secondary mt-3">Volver</a>

<?php include("../includes/footer.php"); ?>
