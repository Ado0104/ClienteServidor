<?php
require_once __DIR__ . '/../../config/AppHelper.php';

$isPartial = AppHelper::isPartialRequest();
$activeController = (string) ($_GET['controller'] ?? 'member');

$navItems = [
    'member' => 'Miembros',
    'class' => 'Clases',
    'payment' => 'Pagos',
    'service' => 'Servicios',
    'locker' => 'Casilleros',
    'routine' => 'Rutinas',
    'diet' => 'Dietas',
    'access' => 'Accesos',
    'product' => 'Productos',
];

$successMessages = [
    'created' => 'Registro creado exitosamente en el servidor',
    'updated' => 'Registro actualizado exitosamente en el servidor',
    'deleted' => 'Registro eliminado exitosamente del servidor',
    'access_denied' => 'Acceso registrado como DENEGADO por estado de membresía',
];

$errorMessages = [
    'not_found' => 'Registro no encontrado en el servidor',
    'delete_failed' => 'Error al eliminar el registro',
];

if (!$isPartial) :
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Gimnasio - Cliente/Servidor MVC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Saltar al contenido principal</a>
    <header class="header site-header">
        <div class="container">
            <div class="brand-group">
                <span class="brand-dot" aria-hidden="true"></span>
                <a href="/index.php?controller=member&amp;action=index" class="logo">Gimnasio MVC</a>
                <span class="brand-badge">Cliente-Servidor</span>
            </div>
            <nav class="nav" aria-label="Navegación principal">
                <?php foreach ($navItems as $ctrl => $label) : ?>
                    <a href="/index.php?controller=<?php echo htmlspecialchars($ctrl, ENT_QUOTES, 'UTF-8'); ?>&amp;action=index"
                       class="nav-link"
                       <?php if ($activeController === $ctrl) : ?>
                           aria-current="page"
                       <?php endif; ?>>
                        <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main id="main-content" class="main container">
<?php endif; ?>

<?php if (isset($_GET['success'])) : ?>
    <?php
    $successKey = (string) $_GET['success'];
    $alertClass = $successKey === 'access_denied' ? 'alert-warning' : 'alert-success';
    $successText = $successMessages[$successKey] ?? 'Operación exitosa';
    ?>
    <div class="alert <?php echo htmlspecialchars($alertClass, ENT_QUOTES, 'UTF-8'); ?>" role="status">
        <?php echo htmlspecialchars($successText, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])) : ?>
    <?php
    $errorKey = (string) $_GET['error'];
    $errorText = $errorMessages[$errorKey] ?? 'Ha ocurrido un error';
    ?>
    <div class="alert alert-error" role="alert">
        <?php echo htmlspecialchars($errorText, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>
