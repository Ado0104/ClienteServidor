<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedCategory = (string) ($_POST['category'] ?? '');
$selectedStatus = (string) ($_POST['status'] ?? 'active');
?>

<div class="page-header">
    <div>
        <h2>Nuevo Servicio</h2>
        <p class="page-subtitle">Registrar un nuevo servicio adicional en el servidor</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=service&amp;action=store" class="form" data-validate="true">
    <div class="form-group">
        <label for="name">Nombre del servicio *</label>
        <input type="text" id="name" name="name" required maxlength="100"
               value="<?php echo htmlspecialchars((string) ($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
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
            <select id="category" name="category" required
                    <?php if (isset($errors['category'])) : ?>
                        class="error" aria-invalid="true" aria-describedby="category-error"
                    <?php endif; ?>>
                <option value="">Seleccione una categoría</option>
                <?php foreach (['Entrenamiento', 'Bienestar', 'Salud', 'Adicional'] as $cat) : ?>
                    <option value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>"
                            <?php echo htmlspecialchars($selectedCategory === $cat ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>
                        <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])) : ?>
                <span id="category-error" class="error-message"><?php echo htmlspecialchars((string) $errors['category'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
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
                   value="<?php echo htmlspecialchars((string) ($_POST['price'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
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
                   value="<?php echo htmlspecialchars((string) ($_POST['duration_minutes'] ?? '60'), ENT_QUOTES, 'UTF-8'); ?>"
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
        <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars((string) ($_POST['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Servicio</button>
        <a href="/index.php?controller=service&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
