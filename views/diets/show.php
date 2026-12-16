<?php
require_once __DIR__ . '/../layouts/header.php';
$days = [
    'monday_menu' => 'Lunes',
    'tuesday_menu' => 'Martes',
    'wednesday_menu' => 'Miércoles',
    'thursday_menu' => 'Jueves',
    'friday_menu' => 'Viernes',
    'saturday_menu' => 'Sábado',
    'sunday_menu' => 'Domingo',
];
$dietId = (int) $diet['id'];
?>

<div class="page-header">
    <div>
        <h2><?php echo htmlspecialchars((string) $diet['plan_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="page-subtitle">
            Miembro: <?php echo htmlspecialchars((string) $diet['member_name'], ENT_QUOTES, 'UTF-8'); ?> |
            Objetivo: <?php echo htmlspecialchars((string) $diet['goal'], ENT_QUOTES, 'UTF-8'); ?> |
            Meta: <?php echo htmlspecialchars((string) $diet['daily_calories'], ENT_QUOTES, 'UTF-8'); ?> kcal/día
        </p>
    </div>
    <div class="actions">
        <a href="/index.php?controller=diet&amp;action=edit&amp;id=<?php echo htmlspecialchars((string) $dietId, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary">Editar Plan</a>
        <a href="/index.php?controller=diet&amp;action=index" class="btn btn-secondary">Volver a Dietas</a>
    </div>
</div>

<div class="week-grid">
    <?php foreach ($days as $field => $dayName) : ?>
        <section class="day-card">
            <h3><?php echo htmlspecialchars($dayName, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo htmlspecialchars((string) ($diet[$field] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
        </section>
    <?php endforeach; ?>
</div>

<?php if (!empty($diet['notes'])) : ?>
    <div class="alert alert-success" style="margin-top: 1.25rem;">
        <strong>Notas nutricionales:</strong>
        <?php echo htmlspecialchars((string) $diet['notes'], ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
