<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Transporte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="d-flex" style="min-height: 100vh;">
        <!-- Menú lateral -->
        <nav class="bg-dark text-white p-3" style="width: 220px;">
            <h4 class="mb-4">Transporte</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2"><a href="?view=dashboard" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item mb-2"><a href="?view=viajes_list" class="nav-link text-white">Viajes</a></li>
                <li class="nav-item mb-2"><a href="?view=vehiculos_list" class="nav-link text-white">Vehículos</a></li>
                <li class="nav-item mb-2"><a href="?view=conductores_list" class="nav-link text-white">Conductores</a></li>
                <li class="nav-item mb-2"><a href="?view=documentos" class="nav-link text-white">Documentos</a></li>
                <li class="nav-item mb-2"><a href="?view=reportes" class="nav-link text-white">Reportes</a></li>
            </ul>
        </nav>
        <!-- Contenido principal -->
        <div class="flex-grow-1">
            <!-- Header -->
            <nav class="navbar navbar-expand navbar-light bg-light">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1">Gestor de Transporte</span>
                </div>
            </nav>
            <div class="container-fluid p-4">
                <?php
                // Cargar la vista seleccionada (el chatbot ya va como popup global, ignorar si se pide directamente)
                $view = $_GET['view'] ?? 'dashboard';
                if ($view === 'chatbot') { $view = 'dashboard'; }
                $file = $view . '.php';
                if (file_exists($file)) {
                    include $file;
                } else {
                    echo "<div class='alert alert-warning'>Vista no encontrada.</div>";
                }
                ?>
            </div>
        </div>
    </div>
    <?php // Incluir el popup del chatbot persistente ?>
    <?php include 'chatbot.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>