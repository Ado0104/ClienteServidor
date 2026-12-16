<?php
require_once __DIR__ . '/../layouts/header.php';

$totalDiets = count($diets);
$activeDiets = count(array_filter($diets, static function ($d) {
    return ($d['status'] ?? '') === 'active';
}));
?>

<div class="page-header">
    <div>
        <h2>Alimentación y Dieta Semanal</h2>
        <p class="page-subtitle">Planes nutricionales de lunes a domingo asignados a cada miembro</p>
    </div>
    <a href="/index.php?controller=diet&amp;action=create" class="btn btn-primary">Nueva Dieta Semanal</a>
</div>

<div class="telemetry-strip" aria-label="Resumen de dietas semanales">
    <div class="telemetry-cell">
        <div class="metric-label">Planes registrados</div>
        <div class="metric-value"><?php echo htmlspecialchars((string) $totalDiets, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Planes activos</div>
        <div class="metric-value metric-primary"><?php echo htmlspecialchars((string) $activeDiets, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
</div>

<div tabindex="0" role="region" aria-label="Listado de dietas semanales" class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Plan Nutricional</th>
                <th>Miembro</th>
                <th>Objetivo</th>
                <th>Calorías / Día</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($diets)) : ?>
                <tr>
                    <td colspan="7" class="text-center">No hay dietas semanales registradas</td>
                </tr>
            <?php else : ?>
                <?php foreach ($diets as $diet) : ?>
                    <?php
                    $dietId = (int) $diet['id'];
                    $isActive = ($diet['status'] ?? '') === 'active';
                    $badgeClass = $isActive ? 'badge-success' : 'badge-neutral';
                    $statusLabel = $isActive ? 'Activa' : 'Inactiva';
                    ?>
                    <tr>
                        <td data-label="ID"><?php echo htmlspecialchars((string) $dietId, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Plan Nutricional"><strong><?php echo htmlspecialchars((string) $diet['plan_name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td data-label="Miembro"><?php echo htmlspecialchars((string) $diet['member_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Objetivo"><?php echo htmlspecialchars((string) $diet['goal'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Calorías / Día"><?php echo htmlspecialchars((string) $diet['daily_calories'], ENT_QUOTES, 'UTF-8'); ?> kcal</td>
                        <td data-label="Estado">
                            <span class="badge <?php echo htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td data-label="Acciones" class="actions-cell">
                            <a href="/index.php?controller=diet&amp;action=show&amp;id=<?php echo htmlspecialchars((string) $dietId, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-primary">Ver Semana</a>
                            <a href="/index.php?controller=diet&amp;action=edit&amp;id=<?php echo htmlspecialchars((string) $dietId, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <form method="POST"
                                  action="/index.php?controller=diet&amp;action=delete"
                                  class="js-confirm-delete"
                                  data-confirm-message="¿Eliminar este plan de dieta semanal?">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $dietId, ENT_QUOTES, 'UTF-8'); ?>">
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
