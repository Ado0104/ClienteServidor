<?php

/**
 * Controlador de Productos del Gimnasio
 *
 * Coordina inventario, precios y control de stock en el SERVIDOR.
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Product.php';

class ProductController extends BaseController
{
    /** @var Product */
    private $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    /**
     * Lista todos los productos del gimnasio.
     *
     * @return void
     */
    public function index(): void
    {
        $products = $this->productModel->getAll();
        $this->render('products/index.php', ['products' => $products]);
    }

    /**
     * Muestra el formulario para registrar un producto.
     *
     * @return void
     */
    public function create(): void
    {
        $this->render('products/create.php', ['errors' => []]);
    }

    /**
     * Almacena un nuevo producto en el SERVIDOR.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $payload = $this->syncInventoryStatus($_POST);
            $this->productModel->create($payload);
            $this->redirect('product', 'index', ['success' => 'created']);
        }

        $this->render('products/create.php', ['errors' => $errors]);
    }

    /**
     * Muestra el formulario de edición de producto.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('product', 'index', ['error' => 'not_found']);
        }

        $product = $this->productModel->getById($id);
        if (!$product) {
            $this->redirect('product', 'index', ['error' => 'not_found']);
        }

        $this->render('products/edit.php', [
            'product' => $product,
            'errors' => [],
        ]);
    }

    /**
     * Actualiza un producto existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = $this->extractPositiveId($_POST);
        if ($id === null) {
            $this->redirect('product', 'index', ['error' => 'not_found']);
        }

        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $payload = $this->syncInventoryStatus($_POST);
            $this->productModel->update($id, $payload);
            $this->redirect('product', 'index', ['success' => 'updated']);
        }

        $product = $this->productModel->getById($id);
        if (!$product) {
            $this->redirect('product', 'index', ['error' => 'not_found']);
        }

        $this->render('products/edit.php', [
            'product' => array_merge($product, $_POST),
            'errors' => $errors,
        ]);
    }

    /**
     * Elimina un producto del inventario.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = $this->extractPositiveId($_POST) ?? $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('product', 'index', ['error' => 'delete_failed']);
        }

        $this->productModel->delete($id);
        $this->redirect('product', 'index', ['success' => 'deleted']);
    }

    /**
     * Sincroniza automáticamente el estado cuando el stock es cero.
     *
     * @param array $data Datos del producto
     * @return array
     */
    private function syncInventoryStatus(array $data): array
    {
        $stock = (int) ($data['stock'] ?? 0);
        $status = (string) ($data['status'] ?? 'available');
        if ($stock === 0 && $status === 'available') {
            $data['status'] = 'out_of_stock';
        }
        return $data;
    }

    /**
     * Valida en el SERVIDOR los datos del producto.
     *
     * @param array    $data      Datos del formulario
     * @param int|null $excludeId ID a excluir en unicidad de SKU
     * @return array
     */
    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $this->requireText($data, 'sku', 'El SKU', 40, $errors);
        if (!isset($errors['sku']) && $this->productModel->skuExists((string) $data['sku'], $excludeId)) {
            $errors['sku'] = 'Ese código SKU ya existe';
        }

        $this->requireText($data, 'name', 'El nombre del producto', 120, $errors);
        $this->requireText($data, 'category', 'La categoría', 60, $errors);
        $this->requireNonNegativeDecimal($data, 'price', 'El precio', $errors);
        $this->requireIntRange($data, 'stock', 'El stock actual', 0, 100000, $errors);
        $this->requireIntRange($data, 'min_stock', 'El stock mínimo', 0, 100000, $errors);
        $this->requireInList($data, 'status', 'El estado', ['available', 'out_of_stock', 'discontinued'], $errors);

        return $errors;
    }
}
