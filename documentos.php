<?php
require_once __DIR__.'/includes/db.php';
$where=[]; $params=[];
if (!empty($_GET['vencimiento'])) { $where[]='fecha_vencimiento <= :venc'; $params[':venc']=$_GET['vencimiento']; }
if (!empty($_GET['asociado'])) {
    if ($_GET['asociado']==='Vehículo') { $where[]='vehiculo_id IS NOT NULL'; }
    elseif ($_GET['asociado']==='Conductor') { $where[]='conductor_id IS NOT NULL'; }
}
$sql = "SELECT d.*, v.patente, c.nombre FROM documentos d LEFT JOIN vehiculos v ON v.id=d.vehiculo_id LEFT JOIN conductores c ON c.id=d.conductor_id";
if ($where) { $sql.=' WHERE '.implode(' AND ',$where); }
$sql.=' ORDER BY fecha_vencimiento ASC';
$st=$pdo->prepare($sql); $st->execute($params); $docs=$st->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Documentos</h3>
    <a href="#" class="btn btn-primary">+ Subir nuevo documento</a>
</div>

<!-- Filtro por vencimiento -->
<form class="row g-3 mb-4" method="get">
    <input type="hidden" name="view" value="documentos">
    <div class="col-md-4">
        <input type="date" class="form-control" name="vencimiento" value="<?= htmlspecialchars($_GET['vencimiento'] ?? '') ?>">
    </div>
    <div class="col-md-4">
        <select class="form-select" name="asociado">
            <?php $asSel = $_GET['asociado'] ?? ''; ?>
            <option value="" <?= $asSel===''?'selected':'' ?>>Todos</option>
            <option <?= $asSel==='Vehículo'?'selected':'' ?>>Vehículo</option>
            <option <?= $asSel==='Conductor'?'selected':'' ?>>Conductor</option>
        </select>
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100" type="submit">Filtrar</button>
    </div>
</form>

<!-- Tabla de documentos -->
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>Tipo documento</th>
                <th>Asociado</th>
                <th>Fecha de vencimiento</th>
                <th>Archivo PDF</th>
                <th>Alertas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$docs): ?>
                <tr><td colspan="6" class="text-center text-muted">Sin documentos.</td></tr>
            <?php else: foreach ($docs as $d): ?>
                <?php
                $alert='';
                $fv = $d['fecha_vencimiento'];
                $dias = (new DateTime())->diff(new DateTime($fv))->days * ((new DateTime($fv)) < new DateTime() ? -1:1);
                if ($fv < date('Y-m-d')) $alert = '<span class="badge bg-danger">Vencido</span>';
                elseif ($dias <= 15) $alert = '<span class="badge bg-warning text-dark">Próximo a vencer</span>';
                ?>
                <tr>
                    <td><?= htmlspecialchars($d['tipo']) ?></td>
                    <td>
                        <?php if ($d['vehiculo_id']): ?>Vehículo: <?= htmlspecialchars($d['patente']) ?><?php elseif($d['conductor_id']): ?>Conductor: <?= htmlspecialchars($d['nombre']) ?><?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($fv)) ?></td>
                    <td>
                        <?php if ($d['archivo']): ?>
                            <a href="<?= htmlspecialchars($d['archivo']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Ver PDF</a>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $alert ?></td>
                    <td><button class="btn btn-sm btn-danger" data-id="<?= (int)$d['id'] ?>">Eliminar</button></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
