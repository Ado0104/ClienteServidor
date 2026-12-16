<?php

/**
 * Modelo de Control de Accesos
 *
 * Registra y consulta entradas/salidas de los miembros en las zonas del gimnasio.
 */

require_once __DIR__ . '/../config/database.php';

class Access
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene el historial de accesos con información del miembro.
     *
     * @return array
     */
    public function getAll(): array
    {
        $sql = 'SELECT a.*, m.name AS member_name, m.email AS member_email, m.status AS member_status
                FROM access_logs a
                INNER JOIN members m ON a.member_id = m.id
                ORDER BY a.access_time DESC, a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un registro de acceso por ID.
     *
     * @param int $id ID del registro
     * @return array|false
     */
    public function getById(int $id)
    {
        $sql = 'SELECT a.*, m.name AS member_name
                FROM access_logs a
                INNER JOIN members m ON a.member_id = m.id
                WHERE a.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Registra un evento de acceso en el SERVIDOR.
     *
     * @param array $data Datos del acceso
     * @return int
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO access_logs (
                    member_id, access_type, access_method, zone, access_status, access_time, notes
                ) VALUES (
                    :member_id, :access_type, :access_method, :zone, :access_status, :access_time, :notes
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'access_type' => $data['access_type'],
            'access_method' => $data['access_method'],
            'zone' => trim((string) $data['zone']),
            'access_status' => $data['access_status'],
            'access_time' => $data['access_time'],
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un registro de acceso existente.
     *
     * @param int   $id   ID del registro
     * @param array $data Datos actualizados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE access_logs
                SET member_id = :member_id,
                    access_type = :access_type,
                    access_method = :access_method,
                    zone = :zone,
                    access_status = :access_status,
                    access_time = :access_time,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'access_type' => $data['access_type'],
            'access_method' => $data['access_method'],
            'zone' => trim((string) $data['zone']),
            'access_status' => $data['access_status'],
            'access_time' => $data['access_time'],
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
        ]);
    }

    /**
     * Elimina un registro de acceso.
     *
     * @param int $id ID del registro
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM access_logs WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
