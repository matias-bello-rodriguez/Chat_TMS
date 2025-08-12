<?php
require_once __DIR__.'/includes/db.php';
$vehiculos = $pdo->query("SELECT v.*, c.nombre AS conductor FROM vehiculos v LEFT JOIN conductores c ON c.vehiculo_asignado_id = v.id ORDER BY v.id DESC")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Lista de Vehículos</h3>
    <a href="index.php?view=vehiculos_form" class="btn btn-primary">+ Nuevo vehículo</a>
</div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Patente</th>
                <th>Marca / Modelo</th>
                <th>Año</th>
                <th>Estado</th>
                <th>Última ubicación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$vehiculos): ?>
                <tr><td colspan="7" class="text-center text-muted">Sin vehículos.</td></tr>
            <?php else: foreach ($vehiculos as $v): ?>
                <tr>
                    <td><?= (int)$v['id'] ?></td>
                    <td><?= htmlspecialchars($v['patente']) ?></td>
                    <td><?= htmlspecialchars($v['marca']).' / '.htmlspecialchars($v['modelo']) ?></td>
                    <td><?= (int)$v['anio'] ?></td>
                    <td>
                        <?php
                        $badge='secondary';
                        if ($v['estado']==='Activo') $badge='success';
                        elseif ($v['estado']==='Inactivo') $badge='danger';
                        elseif ($v['estado']==='Mantenimiento') $badge='secondary';
                        ?>
                        <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($v['estado']) ?></span>
                    </td>
                    <td><?= htmlspecialchars($v['ultima_ubicacion'] ?? '-') ?></td>
                    <td>
                        <a href="index.php?view=vehiculos_view&id=<?= (int)$v['id'] ?>" class="btn btn-sm btn-info">Ver</a>
                        <a href="index.php?view=vehiculos_form&id=<?= (int)$v['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                        <button class="btn btn-sm btn-danger" data-id="<?= (int)$v['id'] ?>">Eliminar</button>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>