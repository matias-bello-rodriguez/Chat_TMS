<?php
require_once __DIR__.'/includes/db.php';
// Totales
$totalViajes = (int)$pdo->query("SELECT COUNT(*) FROM viajes")->fetchColumn();
$viajesEnCurso = (int)$pdo->query("SELECT COUNT(*) FROM viajes WHERE estado='En curso'")->fetchColumn();
$vehActivos = (int)$pdo->query("SELECT COUNT(*) FROM vehiculos WHERE estado='Activo'")->fetchColumn();
$vehInactivos = (int)$pdo->query("SELECT COUNT(*) FROM vehiculos WHERE estado='Inactivo'")->fetchColumn();
$alertasDocs = (int)$pdo->query("SELECT COUNT(*) FROM documentos WHERE fecha_vencimiento <= DATE_ADD(CURDATE(), INTERVAL 15 DAY)")->fetchColumn();
// Próximos viajes
$proxStmt = $pdo->query("SELECT id, origen, destino, fecha_salida FROM viajes WHERE fecha_salida >= NOW() ORDER BY fecha_salida ASC LIMIT 5");
$proximos = $proxStmt->fetchAll();
// Datos para gráfico (últimos 8 meses contando mes actual)
$chartStmt = $pdo->query("SELECT DATE_FORMAT(fecha_salida,'%Y-%m') ym, COUNT(*) total FROM viajes GROUP BY ym ORDER BY ym DESC LIMIT 8");
$rows = $chartStmt->fetchAll();
$rows = array_reverse($rows);
$labels=[]; $values=[]; foreach($rows as $r){ $labels[] = date('M Y', strtotime($r['ym'].'-01')); $values[]=(int)$r['total']; }
?>
<div class="row g-4 mb-4">
    <!-- Cards resumen -->
    <div class="col-md-3">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total de viajes</h5>
                <p class="card-text fs-2"><?= $totalViajes ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">Viajes en curso</h5>
                <p class="card-text fs-2"><?= $viajesEnCurso ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info">
            <div class="card-body">
                <h5 class="card-title">Vehículos activos</h5>
                <p class="card-text fs-2 d-inline"><?= $vehActivos ?></p>
                <small class="text-muted ms-2" >Inactivos: <?= $vehInactivos ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-danger">
            <div class="card-body">
                <h5 class="card-title">Alertas de documentos</h5>
                <p class="card-text fs-2"><?= $alertasDocs ?></p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Gráfico de viajes por mes -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Viajes por mes</div>
            <div class="card-body">
                <canvas id="viajesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <!-- Próximos viajes -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Próximos viajes</div>
            <ul class="list-group list-group-flush">
                <?php if (!$proximos): ?>
                    <li class="list-group-item text-muted">Sin próximos viajes</li>
                <?php else: foreach ($proximos as $p): ?>
                    <li class="list-group-item">
                        <?= date('d/m/Y H:i', strtotime($p['fecha_salida'])) ?> - <?= htmlspecialchars($p['origen']) ?> → <?= htmlspecialchars($p['destino']) ?>
                    </li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>
</div>



<!-- Chart.js CDN y script de ejemplo -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('viajesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Viajes',
                data: <?= json_encode($values) ?>,
                backgroundColor: 'rgba(13,110,253,0.7)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>