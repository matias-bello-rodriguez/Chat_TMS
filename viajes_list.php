<?php
require_once __DIR__.'/includes/db.php';

// Filtros simples
$where = [];
$params = [];
if (!empty($_GET['fecha'])) {
    $where[] = 'DATE(v.fecha_salida) = :fecha';
    $params[':fecha'] = $_GET['fecha'];
}
if (!empty($_GET['estado'])) {
    $where[] = 'v.estado = :estado';
    $params[':estado'] = $_GET['estado'];
}
if (!empty($_GET['vehiculo'])) {
    $where[] = 'veh.id = :vehiculo_id';
    $params[':vehiculo_id'] = $_GET['vehiculo'];
}
$sql = "SELECT v.id, v.origen, v.destino, v.fecha_salida, v.fecha_llegada_estimada, v.estado, veh.patente, c.nombre as conductor
        FROM viajes v
        JOIN vehiculos veh ON veh.id = v.vehiculo_id
        JOIN conductores c ON c.id = v.conductor_id";
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY v.fecha_salida DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$viajes = $stmt->fetchAll();

$vehiculosStmt = $pdo->query("SELECT id, patente FROM vehiculos ORDER BY patente");
$vehiculosOptions = $vehiculosStmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Lista de Viajes</h3>
    <a href="index.php?view=viajes_form" class="btn btn-primary">+ Nuevo viaje</a>
</div>

<!-- Filtros -->
<form class="row g-3 mb-4" method="get">
    <input type="hidden" name="view" value="viajes_list">
    <div class="col-md-3">
        <input type="date" class="form-control" name="fecha" value="<?= htmlspecialchars($_GET['fecha'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <select class="form-select" name="estado">
            <option value="">Todos los estados</option>
            <?php
            $estados = ['Pendiente','En curso','Completado','Cancelado'];
            $estadoSel = $_GET['estado'] ?? '';
            foreach ($estados as $e) {
                $sel = $estadoSel === $e ? 'selected' : '';
                echo "<option $sel>".htmlspecialchars($e)."</option>";
            }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="vehiculo">
            <option value="">Todos los vehículos</option>
            <?php
            $vehSel = $_GET['vehiculo'] ?? '';
            foreach ($vehiculosOptions as $veh) {
                $sel = ($vehSel == $veh['id']) ? 'selected' : '';
                echo '<option value="'.(int)$veh['id'].'" '.$sel.'>'.htmlspecialchars($veh['patente']).'</option>';
            }
            ?>
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-secondary w-100" type="submit">Filtrar</button>
    </div>
</form>

<!-- Tabla de viajes -->
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Origen → Destino</th>
                <th>Salida / Llegada</th>
                <th>Estado</th>
                <th>Vehículo</th>
                <th>Conductor</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$viajes): ?>
                <tr><td colspan="7" class="text-center text-muted">No hay viajes para los filtros seleccionados.</td></tr>
            <?php else: ?>
                <?php foreach ($viajes as $v): ?>
                    <tr>
                        <td><?= (int)$v['id'] ?></td>
                        <td><?= htmlspecialchars($v['origen']) ?> → <?= htmlspecialchars($v['destino']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($v['fecha_salida'])) ?><br><?= $v['fecha_llegada_estimada'] ? date('d/m/Y H:i', strtotime($v['fecha_llegada_estimada'])) : '-' ?></td>
                        <td>
                            <?php
                            $badge = 'secondary';
                            if ($v['estado']==='En curso') $badge='success';
                            elseif ($v['estado']==='Completado') $badge='primary';
                            elseif ($v['estado']==='Pendiente') $badge='warning';
                            elseif ($v['estado']==='Cancelado') $badge='danger';
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($v['estado']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($v['patente']) ?></td>
                        <td><?= htmlspecialchars($v['conductor']) ?></td>
                        <td>
                            <a href="index.php?view=viajes_view&id=<?= (int)$v['id'] ?>" class="btn btn-sm btn-info">Ver</a>
                            <a href="index.php?view=viajes_form&id=<?= (int)$v['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <button class="btn btn-sm btn-danger" data-id="<?= (int)$v['id'] ?>">Eliminar</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>