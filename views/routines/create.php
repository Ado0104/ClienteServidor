<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedMember = (string) ($_POST['member_id'] ?? '');
$selectedDifficulty = (string) ($_POST['difficulty'] ?? 'intermediate');
$selectedStatus = (string) ($_POST['status'] ?? 'active');
?>

<div class="page-header">
    <div>
        <h2>Nueva Rutina de Ejercicios</h2>
        <p class="page-subtitle">Asignar plan de ejercicios personalizado a un miembro</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=routine&amp;action=store" class="form form-wide" data-validate="true">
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
            <label for="name">Nombre de la rutina *</label>
            <input type="text" id="name" name="name" required maxlength="120" placeholder="Ej: Hipertrofia Tren Superior"
                   value="<?php echo htmlspecialchars((string) ($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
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
            <input type="text" id="goal" name="goal" required maxlength="60" placeholder="Hipertrofia, Fuerza, Resistencia..."
                   value="<?php echo htmlspecialchars((string) ($_POST['goal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['goal'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="goal-error"
                   <?php endif; ?>>
            <?php if (isset($errors['goal'])) : ?>
                <span id="goal-error" class="error-message"><?php echo htmlspecialchars((string) $errors['goal'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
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
                   value="<?php echo htmlspecialchars((string) ($_POST['days_per_week'] ?? '4'), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['days_per_week'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="days-error"
                   <?php endif; ?>>
            <?php if (isset($errors['days_per_week'])) : ?>
                <span id="days-error" class="error-message"><?php echo htmlspecialchars((string) $errors['days_per_week'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="instructor_name">Instructor asignado *</label>
            <input type="text" id="instructor_name" name="instructor_name" required maxlength="100"
                   value="<?php echo htmlspecialchars((string) ($_POST['instructor_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['instructor_name'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="instructor-error"
                   <?php endif; ?>>
            <?php if (isset($errors['instructor_name'])) : ?>
                <span id="instructor-error" class="error-message"><?php echo htmlspecialchars((string) $errors['instructor_name'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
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
        <textarea id="exercises" name="exercises" rows="4" required
                  placeholder="Ej: Lunes: Sentadilla 4x8, Prensa 3x12..."
                  <?php if (isset($errors['exercises'])) : ?>
                      class="error" aria-invalid="true" aria-describedby="exercises-error"
                  <?php endif; ?>><?php echo htmlspecialchars((string) ($_POST['exercises'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
        <?php if (isset($errors['exercises'])) : ?>
            <span id="exercises-error" class="error-message"><?php echo htmlspecialchars((string) $errors['exercises'], ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Rutina</button>
        <a href="/index.php?controller=routine&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
