<?php

/**
 * Modelo de Casilleros (Lockers)
 *
 * Gestiona la disponibilidad, asignación a miembros y mantenimiento
 * de los casilleros en el SERVIDOR PostgreSQL.
 */

require_once __DIR__ . '/../config/database.php';

class Locker
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todos los casilleros junto con el nombre del miembro asignado si existe.
     *
     * @return array
     */
    public function getAll(): array
    {
        $sql = 'SELECT l.*, m.name AS member_name, m.email AS member_email
                FROM lockers l
                LEFT JOIN members m ON l.member_id = m.id
                ORDER BY l.locker_number ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un casillero por ID.
     *
     * @param int $id ID del casillero
     * @return array|false
     */
    public function getById(int $id)
    {
        $sql = 'SELECT l.*, m.name AS member_name
                FROM lockers l
                LEFT JOIN members m ON l.member_id = m.id
                WHERE l.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo casillero en el SERVIDOR.
     *
     * @param array $data Datos validados
     * @return int
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO lockers (locker_number, zone, size, status, member_id, assigned_at, notes)
                VALUES (:locker_number, :zone, :size, :status, :member_id, :assigned_at, :notes)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'locker_number' => strtoupper(trim((string) $data['locker_number'])),
            'zone' => trim((string) $data['zone']),
            'size' => $data['size'] ?? 'medium',
            'status' => $data['status'] ?? 'available',
            'member_id' => $data['member_id'] ?? null,
            'assigned_at' => $data['assigned_at'] ?? null,
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un casillero existente.
     *
     * @param int   $id   ID del casillero
     * @param array $data Datos validados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE lockers
                SET locker_number = :locker_number,
                    zone = :zone,
                    size = :size,
                    status = :status,
                    member_id = :member_id,
                    assigned_at = :assigned_at,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'locker_number' => strtoupper(trim((string) $data['locker_number'])),
            'zone' => trim((string) $data['zone']),
            'size' => $data['size'] ?? 'medium',
            'status' => $data['status'] ?? 'available',
            'member_id' => $data['member_id'] ?? null,
            'assigned_at' => $data['assigned_at'] ?? null,
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
        ]);
    }

    /**
     * Elimina un casillero.
     *
     * @param int $id ID del casillero
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM lockers WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica si el código de casillero ya existe.
     *
     * @param string   $lockerNumber Código de casillero
     * @param int|null $excludeId    ID a excluir
     * @return bool
     */
    public function numberExists(string $lockerNumber, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM lockers WHERE UPPER(locker_number) = UPPER(:locker_number)';
        $params = ['locker_number' => trim($lockerNumber)];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }
}
