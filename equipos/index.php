<?php
include("../config/db.php");

$resultado = $conexion->query("SELECT id, numero_serie, nombre_equipo, tipo, estado_operativo FROM equipos_laboratorio ORDER BY id DESC");

include("../includes/header.php");
?>

<h2>Equipos de Laboratorio</h2>

<a href="crear.php" class="btn btn-primary mb-3">Anadir Nuevo</a>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Serie</th>
    <th>Nombre</th>
    <th>Tipo</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while ($fila = $resultado->fetch_assoc()) { ?>
<tr>
    <td><?= (int) $fila['id'] ?></td>
    <td><?= htmlspecialchars($fila['numero_serie']) ?></td>
    <td><?= htmlspecialchars($fila['nombre_equipo']) ?></td>
    <td><?= htmlspecialchars($fila['tipo']) ?></td>
    <td><?= (int) $fila['estado_operativo'] === 1 ? "Activo" : "En Reparacion" ?></td>
    <td class="d-flex gap-1">
        <a href="leer.php?id=<?= (int) $fila['id'] ?>" class="btn btn-info btn-sm">Ver</a>
        <a href="editar.php?id=<?= (int) $fila['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
        <form method="POST" action="eliminar.php" onsubmit="return confirm('¿Eliminar este equipo?');">
            <input type="hidden" name="id" value="<?= (int) $fila['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>
