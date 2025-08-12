<?php
require_once __DIR__.'/includes/db.php';
$tipo = $_GET['tipo_reporte'] ?? '';
$labels = []; $dataset = []; $titulo = '';
if ($tipo === 'Eficiencia por vehículo') {
    $q = $pdo->query("SELECT v.patente label, COUNT(*) total FROM viajes vi JOIN vehiculos v ON v.id=vi.vehiculo_id GROUP BY v.patente ORDER BY total DESC LIMIT 10");
    foreach($q as $r){ $labels[]=$r['label']; $dataset[]=(int)$r['total']; }
    $titulo='Viajes por vehículo';
} elseif ($tipo === 'Consumo combustible') {
    $q = $pdo->query("SELECT DATE_FORMAT(fecha_salida,'%Y-%m') mes, SUM(CASE WHEN vc.tipo='Combustible' THEN vc.monto ELSE 0 END) total FROM viajes v LEFT JOIN viaje_costos vc ON vc.viaje_id=v.id GROUP BY mes ORDER BY mes DESC LIMIT 8");
    $rows=$q->fetchAll(); $rows=array_reverse($rows); foreach($rows as $r){ $labels[]=date('M Y', strtotime($r['mes'].'-01')); $dataset[]=(float)$r['total']; }
    $titulo='Combustible mensual';
} elseif ($tipo === 'Tiempo promedio por ruta') {
    $q = $pdo->query("SELECT CONCAT(origen,' → ',destino) ruta, AVG(TIMESTAMPDIFF(HOUR,fecha_salida,fecha_llegada_estimada)) horas FROM viajes GROUP BY ruta HAVING horas IS NOT NULL ORDER BY horas DESC LIMIT 10");
    foreach($q as $r){ $labels[]=$r['ruta']; $dataset[]=round($r['horas'],1); }
    $titulo='Horas promedio por ruta';
} elseif ($tipo === 'Costos por viaje') {
    $q = $pdo->query("SELECT v.id, SUM(vc.monto) total FROM viajes v LEFT JOIN viaje_costos vc ON vc.viaje_id=v.id GROUP BY v.id ORDER BY v.id DESC LIMIT 10");
    foreach($q as $r){ $labels[]='Viaje #'.$r['id']; $dataset[]=(float)$r['total']; }
    $titulo='Costos por viaje';
}
?>
<div class="card mb-4">
    <div class="card-header">
        <h3>Reportes</h3>
    </div>
    <div class="card-body">
        <form class="row g-3 mb-4" method="get">
            <div class="col-md-6 col-lg-4">
                <label for="tipo_reporte" class="form-label">Tipo de reporte</label>
                <select class="form-select" id="tipo_reporte" name="tipo_reporte" onchange="this.form.submit()">
                    <?php $opts=['Eficiencia por vehículo','Consumo combustible','Tiempo promedio por ruta','Costos por viaje'];
                    echo '<option '.($tipo==''?'selected':'').' disabled>Selecciona un reporte</option>';
                    foreach($opts as $o){ $sel=$tipo===$o?'selected':''; echo "<option $sel>".htmlspecialchars($o)."</option>"; } ?>
                </select>
            </div>
            <div class="col-md-6 col-lg-4 align-self-end">
                <button class="btn btn-primary w-100" type="submit">Generar</button>
            </div>
            <div class="col-md-12 col-lg-4 align-self-end text-end">
                <button class="btn btn-outline-success me-2" type="button">Exportar PDF</button>
                <button class="btn btn-outline-primary" type="button">Exportar Excel</button>
            </div>
        </form>
        <div class="card">
            <div class="card-header">Gráfico dinámico <?= $titulo? ' - '.htmlspecialchars($titulo):'' ?></div>
            <div class="card-body">
                <canvas id="reporteChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN y script de ejemplo -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('reporteChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: '<?= $titulo ? htmlspecialchars($titulo) : 'Datos' ?>',
                data: <?= json_encode($dataset) ?>,
                borderColor: 'rgba(13,110,253,0.7)',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });
});
</script>
