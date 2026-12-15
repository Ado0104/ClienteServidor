<?php
require_once __DIR__ . '/../layouts/header.php';

$totalServices = count($services);
$activeServices = count(array_filter($services, static function ($s) {
    return ($s['status'] ?? '') === 'active';
}));
?>

<div class="page-header">
    <div>
        <h2>Gestión de Servicios</h2>
        <p class="page-subtitle">Catálogo de servicios adicionales ofrecidos por el gimnasio</p>
    </div>
    <a href="/index.php?controller=service&amp;action=create" class="btn btn-primary">Nuevo Servicio</a>
</div>

<div class="telemetry-strip" aria-label="Resumen de servicios">
    <div class="telemetry-cell">
        <div class="metric-label">Total servicios</div>
        <div class="metric-value metric-primary"><?php echo htmlspecialchars((string) $totalServices, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Servicios activos</div>
        <div class="metric-value"><?php echo htmlspecialchars((string) $activeServices, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
</div>

<div tabindex="0" role="region" aria-label="Listado de servicios" class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Duración</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($services)) : ?>
                <tr>
                    <td colspan="7" class="text-center">No hay servicios registrados</td>
                </tr>
            <?php else : ?>
                <?php foreach ($services as $service) : ?>
                    <?php
                    $isActive = ($service['status'] ?? '') === 'active';
                    $badgeClass = $isActive ? 'badge-success' : 'badge-neutral';
                    $statusLabel = $isActive ? 'Activo' : 'Inactivo';
                    $serviceId = (int) $service['id'];
                    ?>
                    <tr>
                        <td data-label="ID"><?php echo htmlspecialchars((string) $serviceId, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Nombre"><?php echo htmlspecialchars((string) $service['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Categoría"><?php echo htmlspecialchars((string) $service['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Precio">$<?php echo htmlspecialchars(number_format((float) $service['price'], 2), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Duración"><?php echo htmlspecialchars((string) $service['duration_minutes'], ENT_QUOTES, 'UTF-8'); ?> min</td>
                        <td data-label="Estado">
                            <span class="badge <?php echo htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td data-label="Acciones" class="actions-cell">
                            <a href="/index.php?controller=service&amp;action=edit&amp;id=<?php echo htmlspecialchars((string) $serviceId, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <form method="POST"
                                  action="/index.php?controller=service&amp;action=delete"
                                  class="js-confirm-delete"
                                  data-confirm-message="¿Eliminar el servicio seleccionado del catálogo?">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $serviceId, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
