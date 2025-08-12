
<?php
require_once __DIR__.'/includes/db.php';
$editId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$mensaje = '';
$viaje = [
  'origen'=>'','destino'=>'','fecha_salida'=>'','fecha_llegada_estimada'=>'','vehiculo_id'=>'','conductor_id'=>'','notas'=>''
];
if ($editId) {
    $stmt = $pdo->prepare("SELECT * FROM viajes WHERE id = :id");
    $stmt->execute([':id'=>$editId]);
    $viaje = $stmt->fetch() ?: $viaje;
}
// Cargar listas
$vehiculos = $pdo->query("SELECT id, patente FROM vehiculos ORDER BY patente")->fetchAll();
$conductores = $pdo->query("SELECT id, nombre FROM conductores ORDER BY nombre")->fetchAll();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = [
      'origen'=>$_POST['origen'] ?? '',
      'destino'=>$_POST['destino'] ?? '',
      'fecha_salida'=>$_POST['fecha_salida'] ?? '',
      'fecha_llegada_estimada'=>$_POST['fecha_llegada'] ?? null,
      'vehiculo_id'=>$_POST['vehiculo'] ?? '',
      'conductor_id'=>$_POST['conductor'] ?? '',
      'notas'=>$_POST['notas'] ?? ''
    ];
    if ($editId) {
        $sql = "UPDATE viajes SET origen=:origen,destino=:destino,fecha_salida=:fecha_salida,fecha_llegada_estimada=:fecha_llegada_estimada,vehiculo_id=:vehiculo_id,conductor_id=:conductor_id,notas=:notas WHERE id=:id";
        $data['id']=$editId;
    } else {
        $sql = "INSERT INTO viajes (origen,destino,fecha_salida,fecha_llegada_estimada,vehiculo_id,conductor_id,notas) VALUES (:origen,:destino,:fecha_salida,:fecha_llegada_estimada,:vehiculo_id,:conductor_id,:notas)";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    $mensaje = $editId ? 'Viaje actualizado' : 'Viaje creado';
    if (!$editId) {
        $editId = (int)$pdo->lastInsertId();
    }
    // Refrescar datos
    $stmt = $pdo->prepare("SELECT * FROM viajes WHERE id = :id");
    $stmt->execute([':id'=>$editId]);
    $viaje = $stmt->fetch() ?: $viaje;
}
?>
<div class="card mb-4">
    <div class="card-header">
        <h4><?= $editId ? 'Editar Viaje #'.(int)$editId : 'Nuevo Viaje' ?></h4>
    </div>
    <div class="card-body">
        <?php if ($mensaje): ?>
            <div class="alert alert-success py-2 mb-3"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="origen" class="form-label">Origen</label>
                    <input type="text" class="form-control" id="origen" name="origen" value="<?= htmlspecialchars($viaje['origen']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="destino" class="form-label">Destino</label>
                    <input type="text" class="form-control" id="destino" name="destino" value="<?= htmlspecialchars($viaje['destino']) ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="fecha_salida" class="form-label">Fecha y hora de salida</label>
                    <input type="datetime-local" class="form-control" id="fecha_salida" name="fecha_salida" value="<?= $viaje['fecha_salida'] ? date('Y-m-d\TH:i', strtotime($viaje['fecha_salida'])) : '' ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="fecha_llegada" class="form-label">Fecha y hora estimada de llegada</label>
                    <input type="datetime-local" class="form-control" id="fecha_llegada" name="fecha_llegada" value="<?= $viaje['fecha_llegada_estimada'] ? date('Y-m-d\TH:i', strtotime($viaje['fecha_llegada_estimada'])) : '' ?>">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="vehiculo" class="form-label">Vehículo</label>
                    <select class="form-select" id="vehiculo" name="vehiculo" required>
                        <option value="" disabled <?= !$viaje['vehiculo_id'] ? 'selected' : '' ?>>Selecciona un vehículo</option>
                        <?php foreach ($vehiculos as $veh): ?>
                            <option value="<?= (int)$veh['id'] ?>" <?= ($viaje['vehiculo_id']==$veh['id']) ? 'selected' : '' ?>><?= htmlspecialchars($veh['patente']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="conductor" class="form-label">Conductor</label>
                    <select class="form-select" id="conductor" name="conductor" required>
                        <option value="" disabled <?= !$viaje['conductor_id'] ? 'selected' : '' ?>>Selecciona un conductor</option>
                        <?php foreach ($conductores as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= ($viaje['conductor_id']==$c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="notas" class="form-label">Notas</label>
                <textarea class="form-control" id="notas" name="notas" rows="3" placeholder="Observaciones adicionales"><?= htmlspecialchars($viaje['notas']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-success">Guardar viaje</button>
            <a href="index.php?view=viajes_list" class="btn btn-secondary ms-2">Volver</a>
        </form>
    </div>
</div>