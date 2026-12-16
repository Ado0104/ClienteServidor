<?php

/**
 * Modelo de Productos del Gimnasio
 *
 * Administra el inventario y precios de suplementos, bebidas y accesorios.
 */

require_once __DIR__ . '/../config/database.php';

class Product
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todos los productos del inventario.
     *
     * @return array
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM products ORDER BY category ASC, name ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un producto por ID.
     *
     * @param int $id ID del producto
     * @return array|false
     */
    public function getById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo producto en el SERVIDOR.
     *
     * @param array $data Datos del producto
     * @return int
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO products (sku, name, category, price, stock, min_stock, status, description)
                VALUES (:sku, :name, :category, :price, :stock, :min_stock, :status, :description)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'sku' => strtoupper(trim((string) $data['sku'])),
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'stock' => (int) $data['stock'],
            'min_stock' => (int) $data['min_stock'],
            'status' => $data['status'] ?? 'available',
            'description' => trim((string) ($data['description'] ?? '')) ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un producto existente.
     *
     * @param int   $id   ID del producto
     * @param array $data Datos actualizados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET sku = :sku,
                    name = :name,
                    category = :category,
                    price = :price,
                    stock = :stock,
                    min_stock = :min_stock,
                    status = :status,
                    description = :description
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'sku' => strtoupper(trim((string) $data['sku'])),
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'stock' => (int) $data['stock'],
            'min_stock' => (int) $data['min_stock'],
            'status' => $data['status'] ?? 'available',
            'description' => trim((string) ($data['description'] ?? '')) ?: null,
        ]);
    }

    /**
     * Elimina un producto del inventario.
     *
     * @param int $id ID del producto
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si el SKU ya está registrado.
     *
     * @param string   $sku       Código SKU
     * @param int|null $excludeId ID a excluir en edición
     * @return bool
     */
    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE UPPER(sku) = UPPER(:sku)';
        $params = ['sku' => trim($sku)];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }
}
