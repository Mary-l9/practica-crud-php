<?php
include("../config/db.php");

$resultado = $conexion->query("SELECT id, titulo_evento, fecha_evento, modalidad, cupo_maximo FROM eventos_academicos ORDER BY fecha_evento DESC");

include("../includes/header.php");
?>

<h2>Eventos Academicos</h2>

<a href="crear.php" class="btn btn-primary mb-3">Anadir Nuevo</a>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Titulo</th>
    <th>Fecha</th>
    <th>Modalidad</th>
    <th>Cupo</th>
    <th>Acciones</th>
</tr>

<?php while ($fila = $resultado->fetch_assoc()) { ?>
<tr>
    <td><?= (int) $fila['id'] ?></td>
    <td><?= htmlspecialchars($fila['titulo_evento']) ?></td>
    <td><?= htmlspecialchars($fila['fecha_evento']) ?></td>
    <td><?= htmlspecialchars($fila['modalidad']) ?></td>
    <td><?= (int) $fila['cupo_maximo'] ?></td>
    <td class="d-flex gap-1">
        <a href="leer.php?id=<?= (int) $fila['id'] ?>" class="btn btn-info btn-sm">Ver</a>
        <a href="editar.php?id=<?= (int) $fila['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <form method="POST" action="eliminar.php" onsubmit="return confirm('¿Eliminar este evento?');">
            <input type="hidden" name="id" value="<?= (int) $fila['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>
