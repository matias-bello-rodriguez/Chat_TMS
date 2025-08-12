<?php
require_once __DIR__.'/includes/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT v.*, c.nombre AS conductor FROM vehiculos v LEFT JOIN conductores c ON c.vehiculo_asignado_id = v.id WHERE v.id=:id");
$stmt->execute([':id'=>$id]);
$vehiculo = $stmt->fetch();
if (!$vehiculo) { echo '<div class="alert alert-warning">Vehículo no encontrado.</div>'; return; }
$badge='secondary';
if ($vehiculo['estado']==='Activo') $badge='success';
elseif ($vehiculo['estado']==='Inactivo') $badge='danger';
elseif ($vehiculo['estado']==='Mantenimiento') $badge='secondary';
?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Vehículo #<?= (int)$vehiculo['id'] ?></h4>
        <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($vehiculo['estado']) ?></span>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Patente:</strong> <?= htmlspecialchars($vehiculo['patente']) ?><br>
                <strong>Marca:</strong> <?= htmlspecialchars($vehiculo['marca']) ?><br>
                <strong>Modelo:</strong> <?= htmlspecialchars($vehiculo['modelo']) ?><br>
                <strong>Año:</strong> <?= htmlspecialchars($vehiculo['anio']) ?><br>
                <strong>Capacidad:</strong> <?= $vehiculo['capacidad_tn'] ? htmlspecialchars($vehiculo['capacidad_tn']).' tn' : '-' ?><br>
            </div>
            <div class="col-md-4">
                <strong>Última ubicación:</strong> <?= htmlspecialchars($vehiculo['ultima_ubicacion'] ?? '-') ?><br>
                <strong>Conductor asignado:</strong> <?= htmlspecialchars($vehiculo['conductor'] ?? '-') ?><br>
                <strong>Creado:</strong> <?= date('d/m/Y H:i', strtotime($vehiculo['created_at'])) ?><br>
            </div>
            <div class="col-md-4">
                <strong>Foto:</strong><br>
                <?php if ($vehiculo['foto']): ?>
                    <img src="<?= htmlspecialchars($vehiculo['foto']) ?>" alt="Foto del vehículo" class="img-fluid rounded border">
                <?php else: ?>
                    <img src="https://via.placeholder.com/150x100?text=Vehiculo" alt="Foto del vehículo" class="img-fluid rounded border">
                <?php endif; ?>
            </div>
        </div>
        <hr>
        <div class="d-flex gap-2">
            <a href="index.php?view=vehiculos_form&id=<?= (int)$vehiculo['id'] ?>" class="btn btn-warning">Editar</a>
            <a href="index.php?view=vehiculos_list" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>