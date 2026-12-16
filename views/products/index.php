<?php
require_once __DIR__ . '/../layouts/header.php';

$totalProducts = count($products);
$lowStockCount = count(array_filter($products, static function ($p) {
    return (int) ($p['stock'] ?? 0) <= (int) ($p['min_stock'] ?? 0);
}));
$totalUnits = array_reduce($products, static function ($acc, $p) {
    return $acc + (int) ($p['stock'] ?? 0);
}, 0);
$statusLabels = ['available' => 'Disponible', 'out_of_stock' => 'Agotado', 'discontinued' => 'Descontinuado'];
?>

<div class="page-header">
    <div>
        <h2>Gestión de Productos del Gimnasio</h2>
        <p class="page-subtitle">Control de catálogo, precios y alertas de inventario mínimo</p>
    </div>
    <a href="/index.php?controller=product&amp;action=create" class="btn btn-primary">Nuevo Producto</a>
</div>

<div class="telemetry-strip" aria-label="Resumen de productos">
    <div class="telemetry-cell">
        <div class="metric-label">Productos registrados</div>
        <div class="metric-value"><?php echo htmlspecialchars((string) $totalProducts, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Unidades en stock</div>
        <div class="metric-value metric-primary"><?php echo htmlspecialchars((string) $totalUnits, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
    <div class="telemetry-cell">
        <div class="metric-label">Alertas stock bajo</div>
        <div class="metric-value metric-accent"><?php echo htmlspecialchars((string) $lowStockCount, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>
</div>

<div tabindex="0" role="region" aria-label="Listado de productos" class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)) : ?>
                <tr>
                    <td colspan="7" class="text-center">No hay productos registrados</td>
                </tr>
            <?php else : ?>
                <?php foreach ($products as $product) : ?>
                    <?php
                    $productId = (int) $product['id'];
                    $stock = (int) $product['stock'];
                    $minStock = (int) $product['min_stock'];
                    $status = (string) ($product['status'] ?? 'available');
                    $badgeClass = $status === 'available' ? ($stock <= $minStock ? 'badge-warning' : 'badge-success') : 'badge-danger';
                    $lowStockNote = ($stock > 0 && $stock <= $minStock) ? ' (Stock bajo)' : '';
                    ?>
                    <tr>
                        <td data-label="SKU"><strong><?php echo htmlspecialchars((string) $product['sku'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td data-label="Producto"><?php echo htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Categoría"><?php echo htmlspecialchars((string) $product['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Precio">$<?php echo htmlspecialchars(number_format((float) $product['price'], 2), ENT_QUOTES, 'UTF-8'); ?></td>
                        <td data-label="Stock">
                            <?php echo htmlspecialchars((string) $stock . ' / mín ' . $minStock . $lowStockNote, ENT_QUOTES, 'UTF-8'); ?>
                        </td>
                        <td data-label="Estado">
                            <span class="badge <?php echo htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($statusLabels[$status] ?? $status, ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td data-label="Acciones" class="actions-cell">
                            <a href="/index.php?controller=product&amp;action=edit&amp;id=<?php echo htmlspecialchars((string) $productId, ENT_QUOTES, 'UTF-8'); ?>"
                               class="btn btn-sm btn-secondary">Editar</a>
                            <form method="POST"
                                  action="/index.php?controller=product&amp;action=delete"
                                  class="js-confirm-delete"
                                  data-confirm-message="¿Eliminar este producto del inventario?">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $productId, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
