<?php

/**
 * Modelo de Rutinas de Ejercicios
 *
 * Administra planes de entrenamiento asignados a miembros en el SERVIDOR.
 */

require_once __DIR__ . '/../config/database.php';

class Routine
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todas las rutinas con información del miembro asociado.
     *
     * @return array
     */
    public function getAll(): array
    {
        $sql = 'SELECT r.*, m.name AS member_name, m.email AS member_email
                FROM routines r
                INNER JOIN members m ON r.member_id = m.id
                ORDER BY r.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una rutina por ID.
     *
     * @param int $id ID de la rutina
     * @return array|false
     */
    public function getById(int $id)
    {
        $sql = 'SELECT r.*, m.name AS member_name
                FROM routines r
                INNER JOIN members m ON r.member_id = m.id
                WHERE r.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea una nueva rutina en el SERVIDOR.
     *
     * @param array $data Datos de la rutina
     * @return int
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO routines (
                    member_id, name, goal, difficulty, days_per_week, exercises, instructor_name, status
                ) VALUES (
                    :member_id, :name, :goal, :difficulty, :days_per_week, :exercises, :instructor_name, :status
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'name' => trim((string) $data['name']),
            'goal' => trim((string) $data['goal']),
            'difficulty' => $data['difficulty'] ?? 'intermediate',
            'days_per_week' => (int) $data['days_per_week'],
            'exercises' => trim((string) $data['exercises']),
            'instructor_name' => trim((string) $data['instructor_name']),
            'status' => $data['status'] ?? 'active',
        ]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza una rutina existente.
     *
     * @param int   $id   ID de la rutina
     * @param array $data Datos actualizados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE routines
                SET member_id = :member_id,
                    name = :name,
                    goal = :goal,
                    difficulty = :difficulty,
                    days_per_week = :days_per_week,
                    exercises = :exercises,
                    instructor_name = :instructor_name,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'name' => trim((string) $data['name']),
            'goal' => trim((string) $data['goal']),
            'difficulty' => $data['difficulty'] ?? 'intermediate',
            'days_per_week' => (int) $data['days_per_week'],
            'exercises' => trim((string) $data['exercises']),
            'instructor_name' => trim((string) $data['instructor_name']),
            'status' => $data['status'] ?? 'active',
        ]);
    }

    /**
     * Elimina una rutina.
     *
     * @param int $id ID de la rutina
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM routines WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
