<?php
require_once __DIR__ . '/../layouts/header.php';

$totalRoutines = count($routines);
$activeRoutines = count(array_filter($routines, static function ($r) {
    return ($r['status'] ?? '') === 'active';
}));
$difficultyLabels = ['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'];
$statusLabels = ['active' => 'Activa', 'completed' => 'Completada', 'paused' => 'Pausada'];
?>

<div class="page-header">
    <div>
        <h2>Gestión de Rutinas de Ejercicios</h2>
        <p class="page-subtitle">Planes de entrenamiento personalizados por miembro y objetivo</p>
    </div>
    <a href="/index.php?controller=routine&amp;action=create" class="btn btn-primary">Nueva Rutina</a>
</div>

<div class="telemetry-strip" aria-label="Resumen de rutinas">
    <div class="telemetry-cell">
        <div class="metric-label">Total rutinas</div>
        <div class="metric-value"><?php echo htmlspecialchars((string) $totalRoutines, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Rutinas activas</div>
        <div class="metric-value metric-primary"><?php echo htmlspecialchars((string) $activeRoutines, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
</div>

<div tabindex="0" role="region" aria-label="Listado de rutinas" class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Rutina</th>
                <th>Miembro</th>
                <th>Objetivo</th>
                <th>Dificultad</th>
                <th>Días/Sem</th>
                <th>Instructor</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($routines)) : ?>
                <tr>
                    <td colspan="9" class="text-center">No hay rutinas registradas</td>
                </tr>
            <?php else : ?>
                <?php foreach ($routines as $routine) : ?>
                    <?php
                    $routineId = (int) $routine['id'];
                    $status = (string) ($routine['status'] ?? 'active');
                    $badgeClass = $status === 'active' ? 'badge-success' : ($status === 'paused' ? 'badge-warning' : 'badge-neutral');
                    $difficulty = (string) ($routine['difficulty'] ?? 'intermediate');
                    ?>
                    <tr>
                        <td data-label="ID"><?php echo htmlspecialchars((string) $routineId, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Rutina">
                            <strong><?php echo htmlspecialchars((string) $routine['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        </td>
                        <td data-label="Miembro"><?php echo htmlspecialchars((string) $routine['member_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Objetivo"><?php echo htmlspecialchars((string) $routine['goal'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Dificultad"><?php echo htmlspecialchars($difficultyLabels[$difficulty] ?? $difficulty, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Días/Sem"><?php echo htmlspecialchars((string) $routine['days_per_week'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Instructor"><?php echo htmlspecialchars((string) $routine['instructor_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Estado">
                            <span class="badge <?php echo htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabels[$status] ?? $status, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td data-label="Acciones" class="actions-cell">
                            <a href="/index.php?controller=routine&amp;action=edit&amp;id=<?php echo htmlspecialchars((string) $routineId, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <form method="POST"
                                  action="/index.php?controller=routine&amp;action=delete"
                                  class="js-confirm-delete"
                                  data-confirm-message="¿Eliminar esta rutina de ejercicios?">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $routineId, ENT_QUOTES, 'UTF-8'); ?>">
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
