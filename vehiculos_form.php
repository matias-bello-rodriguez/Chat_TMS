<?php
require_once __DIR__.'/includes/db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$vehiculo = [
  'patente'=>'','marca'=>'','modelo'=>'','anio'=>'','capacidad_tn'=>'','estado'=>'','foto'=>'','ultima_ubicacion'=>''
];
$mensaje = '';
if ($id) {
    $st = $pdo->prepare("SELECT * FROM vehiculos WHERE id=:id");
    $st->execute([':id'=>$id]);
    $vehiculo = $st->fetch() ?: $vehiculo;
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = [
      'patente'=>$_POST['patente'] ?? '',
      'marca'=>$_POST['marca'] ?? '',
      'modelo'=>$_POST['modelo'] ?? '',
      'anio'=>$_POST['anio'] ?? null,
      'capacidad_tn'=>$_POST['capacidad'] ?? null,
      'estado'=>$_POST['estado'] ?? 'Activo',
      'ultima_ubicacion'=>$_POST['ultima_ubicacion'] ?? '',
      'foto'=>''
    ];
    if ($id) {
        $sql = "UPDATE vehiculos SET patente=:patente,marca=:marca,modelo=:modelo,anio=:anio,capacidad_tn=:capacidad_tn,estado=:estado,ultima_ubicacion=:ultima_ubicacion WHERE id=:id";
        $data['id']=$id;
    } else {
        $sql = "INSERT INTO vehiculos (patente,marca,modelo,anio,capacidad_tn,estado,ultima_ubicacion,foto) VALUES (:patente,:marca,:modelo,:anio,:capacidad_tn,:estado,:ultima_ubicacion,:foto)";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    if (!$id) { $id = (int)$pdo->lastInsertId(); }
    $mensaje = $mensaje ?: ($id ? 'Vehículo guardado' : 'Vehículo creado');
    $st = $pdo->prepare("SELECT * FROM vehiculos WHERE id=:id");
    $st->execute([':id'=>$id]);
    $vehiculo = $st->fetch() ?: $vehiculo;
}
?>
<div class="card mb-4">
    <div class="card-header">
        <h4><?= $id ? 'Editar Vehículo #'.(int)$id : 'Nuevo Vehículo' ?></h4>
    </div>
    <div class="card-body">
        <?php if ($mensaje): ?><div class="alert alert-success py-2 mb-3"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
        <form method="post">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="patente" class="form-label">Patente</label>
                    <input type="text" class="form-control" id="patente" name="patente" value="<?= htmlspecialchars($vehiculo['patente']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="marca" class="form-label">Marca</label>
                    <input type="text" class="form-control" id="marca" name="marca" value="<?= htmlspecialchars($vehiculo['marca']) ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="modelo" class="form-label">Modelo</label>
                    <input type="text" class="form-control" id="modelo" name="modelo" value="<?= htmlspecialchars($vehiculo['modelo']) ?>" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="anio" class="form-label">Año</label>
                    <input type="number" class="form-control" id="anio" name="anio" value="<?= htmlspecialchars($vehiculo['anio']) ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="capacidad" class="form-label">Capacidad (toneladas)</label>
                    <input type="number" class="form-control" id="capacidad" name="capacidad" value="<?= htmlspecialchars($vehiculo['capacidad_tn']) ?>">
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select" id="estado" name="estado" required>
                        <?php $estSel = $vehiculo['estado']; ?>
                        <option value="Activo" <?= $estSel==='Activo'?'selected':'' ?>>Activo</option>
                        <option value="Inactivo" <?= $estSel==='Inactivo'?'selected':'' ?>>Inactivo</option>
                        <option value="Mantenimiento" <?= $estSel==='Mantenimiento'?'selected':'' ?>>Mantenimiento</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="foto" class="form-label">Foto (opcional)</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="ultima_ubicacion" class="form-label">Última ubicación</label>
                    <input type="text" class="form-control" id="ultima_ubicacion" name="ultima_ubicacion" value="<?= htmlspecialchars($vehiculo['ultima_ubicacion']) ?>" placeholder="Ciudad / Coordenadas">
                </div>
            </div>
            <button type="submit" class="btn btn-success">Guardar vehículo</button>
            <a href="index.php?view=vehiculos_list" class="btn btn-secondary ms-2">Volver</a>
        </form>
    </div>