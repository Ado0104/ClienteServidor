<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedCategory = (string) ($product['category'] ?? '');
$selectedStatus = (string) ($product['status'] ?? 'available');
?>

<div class="page-header">
    <div>
        <h2>Editar Producto</h2>
        <p class="page-subtitle">Actualizar precio, existencias o estado del artículo</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=product&amp;action=update" class="form" data-validate="true">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-grid">
        <div class="form-group">
            <label for="sku">Código SKU *</label>
            <input type="text" id="sku" name="sku" required maxlength="40"
                   value="<?php echo htmlspecialchars((string) ($product['sku'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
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
                   value="<?php echo htmlspecialchars((string) ($product['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="category">Categoría *</label>
            <select id="category" name="category" required>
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
                   value="<?php echo htmlspecialchars((string) ($product['price'] ?? '0'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="stock">Stock actual *</label>
            <input type="number" id="stock" name="stock" min="0" required
                   value="<?php echo htmlspecialchars((string) ($product['stock'] ?? '0'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="min_stock">Stock mínimo *</label>
            <input type="number" id="min_stock" name="min_stock" min="0" required
                   value="<?php echo htmlspecialchars((string) ($product['min_stock'] ?? '5'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="2"><?php echo htmlspecialchars((string) ($product['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
        <a href="/index.php?controller=product&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
