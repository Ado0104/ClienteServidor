<?php

/**
 * Modelo de Servicios del Gimnasio
 *
 * Representa la capa de acceso a datos en el SERVIDOR para los servicios
 * adicionales ofrecidos por el gimnasio (entrenamiento personal, sauna, etc.).
 */

require_once __DIR__ . '/../config/database.php';

class Service
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todos los servicios registrados en el SERVIDOR.
     *
     * @return array
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM services ORDER BY category ASC, name ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un servicio por su ID.
     *
     * @param int $id ID del servicio
     * @return array|false
     */
    public function getById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo servicio en el SERVIDOR.
     *
     * @param array $data Datos validados del servicio
     * @return int ID creado
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO services (name, category, price, duration_minutes, status, description)
                VALUES (:name, :category, :price, :duration_minutes, :status, :description)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'status' => $data['status'] ?? 'active',
            'description' => trim((string) ($data['description'] ?? '')) ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un servicio existente.
     *
     * @param int   $id   ID del servicio
     * @param array $data Datos actualizados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE services
                SET name = :name,
                    category = :category,
                    price = :price,
                    duration_minutes = :duration_minutes,
                    status = :status,
                    description = :description
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'status' => $data['status'] ?? 'active',
            'description' => trim((string) ($data['description'] ?? '')) ?: null,
        ]);
    }

    /**
     * Elimina un servicio por ID.
     *
     * @param int $id ID del servicio
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM services WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si ya existe un servicio con el mismo nombre.
     *
     * @param string   $name      Nombre del servicio
     * @param int|null $excludeId ID a excluir en edición
     * @return bool
     */
    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM services WHERE LOWER(name) = LOWER(:name)';
        $params = ['name' => trim($name)];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }
}
