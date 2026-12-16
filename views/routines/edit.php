<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedMember = (string) ($routine['member_id'] ?? '');
$selectedDifficulty = (string) ($routine['difficulty'] ?? 'intermediate');
$selectedStatus = (string) ($routine['status'] ?? 'active');
?>

<div class="page-header">
    <div>
        <h2>Editar Rutina de Ejercicios</h2>
        <p class="page-subtitle">Actualizar ejercicios, frecuencia o estado de la rutina</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=routine&amp;action=update" class="form form-wide" data-validate="true">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $routine['id'], ENT_QUOTES, 'UTF-8'); ?>">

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
            <label for="name">Nombre de la rutina *</label>
            <input type="text" id="name" name="name" required maxlength="120"
                   value="<?php echo htmlspecialchars((string) ($routine['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['name'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="name-error"
                   <?php endif; ?>>
            <?php if (isset($errors['name'])) : ?>
                <span id="name-error" class="error-message"><?php echo htmlspecialchars((string) $errors['name'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="goal">Objetivo *</label>
            <input type="text" id="goal" name="goal" required maxlength="60"
                   value="<?php echo htmlspecialchars((string) ($routine['goal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="difficulty">Dificultad *</label>
            <select id="difficulty" name="difficulty" required>
                <option value="beginner" <?php echo htmlspecialchars($selectedDifficulty === 'beginner' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Principiante</option>
                <option value="intermediate" <?php echo htmlspecialchars($selectedDifficulty === 'intermediate' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Intermedio</option>
                <option value="advanced" <?php echo htmlspecialchars($selectedDifficulty === 'advanced' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Avanzado</option>
            </select>
        </div>

        <div class="form-group">
            <label for="days_per_week">Días por semana *</label>
            <input type="number" id="days_per_week" name="days_per_week" min="1" max="7" required
                   value="<?php echo htmlspecialchars((string) ($routine['days_per_week'] ?? '4'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="instructor_name">Instructor asignado *</label>
            <input type="text" id="instructor_name" name="instructor_name" required maxlength="100"
                   value="<?php echo htmlspecialchars((string) ($routine['instructor_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="status">Estado *</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo htmlspecialchars($selectedStatus === 'active' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Activa</option>
                <option value="paused" <?php echo htmlspecialchars($selectedStatus === 'paused' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Pausada</option>
                <option value="completed" <?php echo htmlspecialchars($selectedStatus === 'completed' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Completada</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="exercises">Detalle de ejercicios, series y repeticiones *</label>
        <textarea id="exercises" name="exercises" rows="4" required><?php echo htmlspecialchars((string) ($routine['exercises'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Rutina</button>
        <a href="/index.php?controller=routine&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
