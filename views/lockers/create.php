<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedSize = (string) ($_POST['size'] ?? 'medium');
$selectedStatus = (string) ($_POST['status'] ?? 'available');
$selectedMember = (string) ($_POST['member_id'] ?? '');
?>

<div class="page-header">
    <div>
        <h2>Nuevo Casillero</h2>
        <p class="page-subtitle">Registrar casillero y definir estado inicial en el servidor</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=locker&amp;action=store" class="form" data-validate="true">
    <div class="form-grid">
        <div class="form-group">
            <label for="locker_number">Código de casillero *</label>
            <input type="text" id="locker_number" name="locker_number" required maxlength="20" placeholder="Ej: A-03"
                   value="<?php echo htmlspecialchars((string) ($_POST['locker_number'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['locker_number'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="locker-number-error"
                   <?php endif; ?>>
            <?php if (isset($errors['locker_number'])) : ?>
                <span id="locker-number-error" class="error-message"><?php echo htmlspecialchars((string) $errors['locker_number'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="zone">Zona *</label>
            <input type="text" id="zone" name="zone" required maxlength="50" placeholder="Ej: Vestuario Hombres"
                   value="<?php echo htmlspecialchars((string) ($_POST['zone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['zone'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="zone-error"
                   <?php endif; ?>>
            <?php if (isset($errors['zone'])) : ?>
                <span id="zone-error" class="error-message"><?php echo htmlspecialchars((string) $errors['zone'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="size">Tamaño *</label>
            <select id="size" name="size" required>
                <option value="small" <?php echo htmlspecialchars($selectedSize === 'small' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Pequeño</option>
                <option value="medium" <?php echo htmlspecialchars($selectedSize === 'medium' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Mediano</option>
                <option value="large" <?php echo htmlspecialchars($selectedSize === 'large' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Grande</option>
            </select>
        </div>

        <div class="form-group">
            <label for="locker_status">Estado *</label>
            <select id="locker_status" name="status" required>
                <option value="available" <?php echo htmlspecialchars($selectedStatus === 'available' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Disponible</option>
                <option value="occupied" <?php echo htmlspecialchars($selectedStatus === 'occupied' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Ocupado</option>
                <option value="maintenance" <?php echo htmlspecialchars($selectedStatus === 'maintenance' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Mantenimiento</option>
            </select>
        </div>
    </div>

    <div id="locker-member-group" class="form-grid">
        <div class="form-group">
            <label for="member_id">Miembro asignado (requerido si está ocupado)</label>
            <select id="member_id" name="member_id"
                    <?php if (isset($errors['member_id'])) : ?>
                        class="error" aria-invalid="true" aria-describedby="member-error"
                    <?php endif; ?>>
                <option value="">Sin asignar</option>
                <?php foreach ($members as $member) : ?>
                    <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>"
                            <?php echo htmlspecialchars($selectedMember === (string) $member['id'] ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>
                        <?php echo htmlspecialchars((string) $member['name'] . ' (' . $member['email'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['member_id'])) : ?>
                <span id="member-error" class="error-message"><?php echo htmlspecialchars((string) $errors['member_id'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="assigned_at">Fecha de asignación</label>
            <input type="date" id="assigned_at" name="assigned_at"
                   value="<?php echo htmlspecialchars((string) ($_POST['assigned_at'] ?? date('Y-m-d')), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes" name="notes" rows="2"><?php echo htmlspecialchars((string) ($_POST['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Casillero</button>
        <a href="/index.php?controller=locker&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
