<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedCategory = (string) ($service['category'] ?? '');
$selectedStatus = (string) ($service['status'] ?? 'active');
?>

<div class="page-header">
    <div>
        <h2>Editar Servicio</h2>
        <p class="page-subtitle">Actualizar información del servicio en el servidor</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=service&amp;action=update" class="form" data-validate="true">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="name">Nombre del servicio *</label>
        <input type="text" id="name" name="name" required maxlength="100"
               value="<?php echo htmlspecialchars((string) ($service['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
               <?php if (isset($errors['name'])) : ?>
                   class="error" aria-invalid="true" aria-describedby="name-error"
               <?php endif; ?>>
        <?php if (isset($errors['name'])) : ?>
            <span id="name-error" class="error-message"><?php echo htmlspecialchars((string) $errors['name'], ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="category">Categoría *</label>
            <select id="category" name="category" required>
                <?php foreach (['Entrenamiento', 'Bienestar', 'Salud', 'Adicional'] as $cat) : ?>
                    <option value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>"
                            <?php echo htmlspecialchars($selectedCategory === $cat ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>
                        <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Estado *</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo htmlspecialchars($selectedStatus === 'active' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Activo</option>
                <option value="inactive" <?php echo htmlspecialchars($selectedStatus === 'inactive' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Inactivo</option>
            </select>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="price">Precio (USD) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required
                   value="<?php echo htmlspecialchars((string) ($service['price'] ?? '0'), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['price'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="price-error"
                   <?php endif; ?>>
            <?php if (isset($errors['price'])) : ?>
                <span id="price-error" class="error-message"><?php echo htmlspecialchars((string) $errors['price'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="duration_minutes">Duración (minutos) *</label>
            <input type="number" id="duration_minutes" name="duration_minutes" min="5" max="600" required
                   value="<?php echo htmlspecialchars((string) ($service['duration_minutes'] ?? '60'), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['duration_minutes'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="duration-error"
                   <?php endif; ?>>
            <?php if (isset($errors['duration_minutes'])) : ?>
                <span id="duration-error" class="error-message"><?php echo htmlspecialchars((string) $errors['duration_minutes'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars((string) ($service['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
        <a href="/index.php?controller=service&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
