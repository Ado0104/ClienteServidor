<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedCategory = (string) ($_POST['category'] ?? '');
$selectedStatus = (string) ($_POST['status'] ?? 'available');
?>

<div class="page-header">
    <div>
        <h2>Nuevo Producto</h2>
        <p class="page-subtitle">Registrar artículo en el inventario del gimnasio</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=product&amp;action=store" class="form" data-validate="true">
    <div class="form-grid">
        <div class="form-group">
            <label for="sku">Código SKU *</label>
            <input type="text" id="sku" name="sku" required maxlength="40" placeholder="Ej: SUP-PROT-01"
                   value="<?php echo htmlspecialchars((string) ($_POST['sku'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                   <?php if (isset($errors['sku'])) : ?>
                       class="error" aria-invalid="true" aria-describedby="sku-error"
                   <?php endif; ?>>
            <?php if (isset($errors['sku'])) : ?>
                <span id="sku-error" class="error-message"><?php echo htmlspecialchars((string) $errors['sku'], ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="name">Nombre del producto *</label>
            <input type="text" id="name" name="name" required maxlength="120"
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
            <label for="category">Categoría *</label>
            <select id="category" name="category" required>
                <option value="">Seleccione categoría</option>
                <?php foreach (['Suplementos', 'Bebidas', 'Accesorios', 'Indumentaria'] as $cat) : ?>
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
                <option value="available" <?php echo htmlspecialchars($selectedStatus === 'available' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Disponible</option>
                <option value="out_of_stock" <?php echo htmlspecialchars($selectedStatus === 'out_of_stock' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Agotado</option>
                <option value="discontinued" <?php echo htmlspecialchars($selectedStatus === 'discontinued' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Descontinuado</option>
            </select>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="price">Precio (USD) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required
                   value="<?php echo htmlspecialchars((string) ($_POST['price'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="stock">Stock actual *</label>
            <input type="number" id="stock" name="stock" min="0" required
                   value="<?php echo htmlspecialchars((string) ($_POST['stock'] ?? '10'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="min_stock">Stock mínimo *</label>
            <input type="number" id="min_stock" name="min_stock" min="0" required
                   value="<?php echo htmlspecialchars((string) ($_POST['min_stock'] ?? '5'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="2"><?php echo htmlspecialchars((string) ($_POST['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Producto</button>
        <a href="/index.php?controller=product&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
