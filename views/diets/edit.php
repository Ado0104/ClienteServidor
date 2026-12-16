<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedMember = (string) ($diet['member_id'] ?? '');
$selectedStatus = (string) ($diet['status'] ?? 'active');
$days = [
    'monday_menu' => 'Menú Lunes *',
    'tuesday_menu' => 'Menú Martes *',
    'wednesday_menu' => 'Menú Miércoles *',
    'thursday_menu' => 'Menú Jueves *',
    'friday_menu' => 'Menú Viernes *',
    'saturday_menu' => 'Menú Sábado *',
    'sunday_menu' => 'Menú Domingo *',
];
?>

<div class="page-header">
    <div>
        <h2>Editar Dieta Semanal</h2>
        <p class="page-subtitle">Actualizar menú nutricional semanal del miembro</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=diet&amp;action=update" class="form form-wide" data-validate="true">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $diet['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-grid">
        <div class="form-group">
            <label for="member_id">Miembro *</label>
            <select id="member_id" name="member_id" required>
                <?php foreach ($members as $member) : ?>
                    <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>"
                            <?php echo htmlspecialchars($selectedMember === (string) $member['id'] ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>
                        <?php echo htmlspecialchars((string) $member['name'] . ' - ' . $member['email'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="plan_name">Nombre del plan *</label>
            <input type="text" id="plan_name" name="plan_name" required maxlength="120"
                   value="<?php echo htmlspecialchars((string) ($diet['plan_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="goal">Objetivo nutricional *</label>
            <input type="text" id="goal" name="goal" required maxlength="60"
                   value="<?php echo htmlspecialchars((string) ($diet['goal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="daily_calories">Calorías diarias *</label>
            <input type="number" id="daily_calories" name="daily_calories" min="800" max="8000" required
                   value="<?php echo htmlspecialchars((string) ($diet['daily_calories'] ?? '2200'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="status">Estado *</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo htmlspecialchars($selectedStatus === 'active' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Activa</option>
                <option value="inactive" <?php echo htmlspecialchars($selectedStatus === 'inactive' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Inactiva</option>
            </select>
        </div>
    </div>

    <div class="form-grid">
        <?php foreach ($days as $field => $label) : ?>
            <div class="form-group">
                <label for="<?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></label>
                <textarea id="<?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>"
                          name="<?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>"
                          rows="2"
                          required><?php echo htmlspecialchars((string) ($diet[$field] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas y recomendaciones</label>
        <textarea id="notes" name="notes" rows="2"><?php echo htmlspecialchars((string) ($diet['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Dieta Semanal</button>
        <a href="/index.php?controller=diet&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
