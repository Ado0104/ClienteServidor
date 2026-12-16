<?php
require_once __DIR__ . '/../layouts/header.php';

$totalAccesses = count($accessLogs);
$grantedCount = count(array_filter($accessLogs, static function ($a) {
    return ($a['access_status'] ?? '') === 'granted';
}));
$deniedCount = count(array_filter($accessLogs, static function ($a) {
    return ($a['access_status'] ?? '') === 'denied';
}));
$typeLabels = ['entry' => 'Entrada', 'exit' => 'Salida'];
$methodLabels = ['qr' => 'Código QR', 'card' => 'Tarjeta RFID', 'biometric' => 'Biométrico', 'manual' => 'Manual'];
?>

<div class="page-header">
    <div>
        <h2>Control de Accesos</h2>
        <p class="page-subtitle">Registro de entradas y salidas con validación de estado de membresía en el servidor</p>
    </div>
    <a href="/index.php?controller=access&amp;action=create" class="btn btn-primary">Registrar Acceso</a>
</div>

<div class="telemetry-strip" aria-label="Resumen de accesos">
    <div class="telemetry-cell">
        <div class="metric-label">Total eventos</div>
        <div class="metric-value"><?php echo htmlspecialchars((string) $totalAccesses, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Concedidos</div>
        <div class="metric-value metric-primary"><?php echo htmlspecialchars((string) $grantedCount, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Denegados</div>
        <div class="metric-value metric-accent"><?php echo htmlspecialchars((string) $deniedCount, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
</div>

<div tabindex="0" role="region" aria-label="Historial de accesos" class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Miembro</th>
                <th>Movimiento</th>
                <th>Método</th>
                <th>Zona</th>
                <th>Resultado</th>
                <th>Fecha y Hora</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($accessLogs)) : ?>
                <tr>
                    <td colspan="8" class="text-center">No hay eventos de acceso registrados</td>
                </tr>
            <?php else : ?>
                <?php foreach ($accessLogs as $log) : ?>
                    <?php
                    $logId = (int) $log['id'];
                    $granted = ($log['access_status'] ?? '') === 'granted';
                    $badgeClass = $granted ? 'badge-success' : 'badge-danger';
                    $statusLabel = $granted ? 'Concedido' : 'Denegado';
                    $typeKey = (string) ($log['access_type'] ?? 'entry');
                    $methodKey = (string) ($log['access_method'] ?? 'qr');
                    $timeDisplay = date('Y-m-d H:i', strtotime((string) $log['access_time']));
                    ?>
                    <tr>
                        <td data-label="ID"><?php echo htmlspecialchars((string) $logId, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Miembro">
                            <?php echo htmlspecialchars((string) $log['member_name'], ENT_QUOTES, 'UTF-8'); ?>
                            <small>(<?php echo htmlspecialchars((string) $log['member_status'], ENT_QUOTES, 'UTF-8'); ?>)</small>
                        </td>
                        <td data-label="Movimiento"><?php echo htmlspecialchars($typeLabels[$typeKey] ?? $typeKey, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Método"><?php echo htmlspecialchars($methodLabels[$methodKey] ?? $methodKey, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Zona"><?php echo htmlspecialchars((string) $log['zone'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Resultado">
                            <span class="badge <?php echo htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td data-label="Fecha y Hora"><?php echo htmlspecialchars($timeDisplay, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Acciones" class="actions-cell">
                            <a href="/index.php?controller=access&amp;action=edit&amp;id=<?php echo htmlspecialchars((string) $logId, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <form method="POST"
                                  action="/index.php?controller=access&amp;action=delete"
                                  class="js-confirm-delete"
                                  data-confirm-message="¿Eliminar este registro de acceso?">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $logId, ENT_QUOTES, 'UTF-8'); ?>">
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
