<?php
require_once __DIR__.'/includes/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT v.*, veh.patente, veh.marca, veh.modelo, c.nombre as conductor FROM viajes v JOIN vehiculos veh ON veh.id=v.vehiculo_id JOIN conductores c ON c.id=v.conductor_id WHERE v.id=:id");
$stmt->execute([':id'=>$id]);
$viaje = $stmt->fetch();
if (!$viaje) {
    echo '<div class="alert alert-warning">Viaje no encontrado.</div>';
    return;
}
$costosStmt = $pdo->prepare("SELECT tipo, monto, descripcion FROM viaje_costos WHERE viaje_id = :id");
$costosStmt->execute([':id'=>$id]);
$costos = $costosStmt->fetchAll();
$total = 0; foreach ($costos as $c) { $total += $c['monto']; }
?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Detalle del Viaje #<?= (int)$viaje['id'] ?></h4>
        <span class="badge bg-primary"><?= htmlspecialchars($viaje['estado']) ?></span>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Origen:</strong> <?= htmlspecialchars($viaje['origen']) ?><br>
                <strong>Destino:</strong> <?= htmlspecialchars($viaje['destino']) ?><br>
                <strong>Salida:</strong> <?= date('d/m/Y H:i', strtotime($viaje['fecha_salida'])) ?><br>
                <strong>Llegada estimada:</strong> <?= $viaje['fecha_llegada_estimada'] ? date('d/m/Y H:i', strtotime($viaje['fecha_llegada_estimada'])) : '-' ?><br>
            </div>
            <div class="col-md-6">
                <strong>Vehículo:</strong> <?= htmlspecialchars($viaje['patente'].' '.$viaje['marca'].' '.$viaje['modelo']) ?><br>
                <strong>Conductor:</strong> <?= htmlspecialchars($viaje['conductor']) ?><br>
                <strong>Notas:</strong> <?= nl2br(htmlspecialchars($viaje['notas'])) ?><br>
            </div>
        </div>
        <hr>
        <h5>Cálculo de costos</h5>
        <?php if (!$costos): ?>
            <p class="text-muted">Sin costos registrados.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($costos as $c): ?>
                    <li><?= htmlspecialchars($c['tipo']) ?>: $<?= number_format($c['monto'],2,',','.') ?> <?= $c['descripcion']? '('.htmlspecialchars($c['descripcion']).')':'' ?></li>
                <?php endforeach; ?>
                <li><strong>Total: $<?= number_format($total,2,',','.') ?></strong></li>
            </ul>
        <?php endif; ?>
        <hr>
        <div class="d-flex gap-2">
            <a href="index.php?view=viajes_form&id=<?= (int)$viaje['id'] ?>" class="btn btn-secondary">Editar</a>
            <a href="index.php?view=viajes_list" class="btn btn-outline-primary">Volver</a>
        </div>
    </div>
</div>