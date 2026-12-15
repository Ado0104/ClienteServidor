<?php
require_once __DIR__ . '/../layouts/header.php';

$totalLockers = count($lockers);
$availableLockers = count(array_filter($lockers, static function ($l) {
    return ($l['status'] ?? '') === 'available';
}));
$occupiedLockers = count(array_filter($lockers, static function ($l) {
    return ($l['status'] ?? '') === 'occupied';
}));
?>

<div class="page-header">
    <div>
        <h2>Gestión de Casilleros</h2>
        <p class="page-subtitle">Control de disponibilidad, asignación a miembros y mantenimiento</p>
    </div>
    <a href="/index.php?controller=locker&amp;action=create" class="btn btn-primary">Nuevo Casillero</a>
</div>

<div class="telemetry-strip" aria-label="Resumen de casilleros">
    <div class="telemetry-cell">
        <div class="metric-label">Total casilleros</div>
        <div class="metric-value"><?php echo htmlspecialchars((string) $totalLockers, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Disponibles</div>
        <div class="metric-value metric-primary"><?php echo htmlspecialchars((string) $availableLockers, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Ocupados</div>
        <div class="metric-value metric-accent"><?php echo htmlspecialchars((string) $occupiedLockers, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
</div>

<div tabindex="0" role="region" aria-label="Listado de casilleros" class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Zona</th>
                <th>Tamaño</th>
                <th>Estado</th>
                <th>Miembro Asignado</th>
                <th>Fecha Asignación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($lockers)) : ?>
                <tr>
                    <td colspan="7" class="text-center">No hay casilleros registrados</td>
                </tr>
            <?php else : ?>
                <?php foreach ($lockers as $locker) : ?>
                    <?php
                    $status = (string) ($locker['status'] ?? 'available');
                    $badgeClass = $status === 'available' ? 'badge-success' : ($status === 'occupied' ? 'badge-warning' : 'badge-danger');
                    $statusLabels = ['available' => 'Disponible', 'occupied' => 'Ocupado', 'maintenance' => 'Mantenimiento'];
                    $sizeLabels = ['small' => 'Pequeño', 'medium' => 'Mediano', 'large' => 'Grande'];
                    $lockerId = (int) $locker['id'];
                    ?>
                    <tr>
                        <td data-label="Código"><strong><?php echo htmlspecialchars((string) $locker['locker_number'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td data-label="Zona"><?php echo htmlspecialchars((string) $locker['zone'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Tamaño"><?php echo htmlspecialchars($sizeLabels[$locker['size']] ?? (string) $locker['size'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Estado">
                            <span class="badge <?php echo htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabels[$status] ?? $status, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td data-label="Miembro Asignado"><?php echo htmlspecialchars((string) ($locker['member_name'] ?? 'Sin asignar'), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Fecha Asignación"><?php echo htmlspecialchars((string) ($locker['assigned_at'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Acciones" class="actions-cell">
                            <a href="/index.php?controller=locker&amp;action=edit&amp;id=<?php echo htmlspecialchars((string) $lockerId, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <form method="POST"
                                  action="/index.php?controller=locker&amp;action=delete"
                                  class="js-confirm-delete"
                                  data-confirm-message="¿Eliminar este casillero del registro?">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $lockerId, ENT_QUOTES, 'UTF-8'); ?>">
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
