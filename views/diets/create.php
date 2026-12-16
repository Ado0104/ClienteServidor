<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedMember = (string) ($_POST['member_id'] ?? '');
$selectedStatus = (string) ($_POST['status'] ?? 'active');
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
        <h2>Nueva Dieta Semanal</h2>
        <p class="page-subtitle">Definir menú diario de lunes a domingo en el servidor</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=diet&amp;action=store" class="form form-wide" data-validate="true">
    <div class="form-grid">
        <div class="form-group">
            <label for="member_id">Miembro *</label>
            <select id="member_id" name="member_id" required
                    <?php if (isset($errors['member_id'])) : ?>
                        class="error" aria-invalid="true" aria-describedby="member-error"
                    <?php endif; ?>>
                <option value="">Seleccione un miembro</option>
                <?php foreach ($members as $member) : ?>
                    <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>"
                            <?php echo htmlspecialchars($selectedMember === (string) $member['id'] ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>
                        <?php echo htmlspecialchars((string) $member['name'] . ' - ' . $member['email'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['member_id'])) : ?>
                <span id="member-error" class="error-message"><?php echo htmlspecialchars((string) $errors['member_id'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="plan_name">Nombre del plan *</label>
            <input type="text" id="plan_name" name="plan_name" required maxlength="120" placeholder="Ej: Plan Definición 2100 kcal"
                   value="<?php echo htmlspecialchars((string) ($_POST['plan_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['plan_name'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="plan-error"
                   <?php endif; ?>>
            <?php if (isset($errors['plan_name'])) : ?>
                <span id="plan-error" class="error-message"><?php echo htmlspecialchars((string) $errors['plan_name'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="goal">Objetivo nutricional *</label>
            <input type="text" id="goal" name="goal" required maxlength="60" placeholder="Definición, Volumen, Mantenimiento..."
                   value="<?php echo htmlspecialchars((string) ($_POST['goal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['goal'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="goal-error"
                   <?php endif; ?>>
            <?php if (isset($errors['goal'])) : ?>
                <span id="goal-error" class="error-message"><?php echo htmlspecialchars((string) $errors['goal'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="daily_calories">Calorías diarias *</label>
            <input type="number" id="daily_calories" name="daily_calories" min="800" max="8000" required
                   value="<?php echo htmlspecialchars((string) ($_POST['daily_calories'] ?? '2200'), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['daily_calories'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="cal-error"
                   <?php endif; ?>>
            <?php if (isset($errors['daily_calories'])) : ?>
                <span id="cal-error" class="error-message"><?php echo htmlspecialchars((string) $errors['daily_calories'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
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
                          required><?php echo htmlspecialchars((string) ($_POST[$field] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
                <?php if (isset($errors[$field])) : ?>
                    <span class="error-message"><?php echo htmlspecialchars((string) $errors[$field], ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas y recomendaciones</label>
        <textarea id="notes" name="notes" rows="2"><?php echo htmlspecialchars((string) ($_POST['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Dieta Semanal</button>
        <a href="/index.php?controller=diet&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
