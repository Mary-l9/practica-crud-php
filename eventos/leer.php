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

include("../includes/header.php");
?>

<h2>Detalle del Evento</h2>

<ul class="list-group">
<li class="list-group-item"><b>Titulo:</b> <?= htmlspecialchars($f['titulo_evento']) ?></li>
<li class="list-group-item"><b>Descripcion:</b> <?= nl2br(htmlspecialchars($f['descripcion'])) ?></li>
<li class="list-group-item"><b>Fecha:</b> <?= htmlspecialchars($f['fecha_evento']) ?></li>
<li class="list-group-item"><b>Modalidad:</b> <?= htmlspecialchars($f['modalidad']) ?></li>
<li class="list-group-item"><b>Cupo:</b> <?= (int) $f['cupo_maximo'] ?></li>
</ul>

<a href="index.php" class="btn btn-secondary mt-3">Volver</a>

<?php include("../includes/footer.php"); ?>
