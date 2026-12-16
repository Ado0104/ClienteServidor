<?php

/**
 * Modelo de Alimentación - Dieta Semanal
 *
 * Administra planes nutricionales de lunes a domingo asignados a miembros.
 */

require_once __DIR__ . '/../config/database.php';

class Diet
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todas las dietas semanales con los datos del miembro.
     *
     * @return array
     */
    public function getAll(): array
    {
        $sql = 'SELECT d.*, m.name AS member_name, m.email AS member_email
                FROM weekly_diets d
                INNER JOIN members m ON d.member_id = m.id
                ORDER BY d.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una dieta semanal por ID.
     *
     * @param int $id ID del plan
     * @return array|false
     */
    public function getById(int $id)
    {
        $sql = 'SELECT d.*, m.name AS member_name
                FROM weekly_diets d
                INNER JOIN members m ON d.member_id = m.id
                WHERE d.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un plan de alimentación semanal en el SERVIDOR.
     *
     * @param array $data Datos del plan nutricional
     * @return int
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO weekly_diets (
                    member_id, plan_name, goal, daily_calories,
                    monday_menu, tuesday_menu, wednesday_menu, thursday_menu,
                    friday_menu, saturday_menu, sunday_menu, notes, status
                ) VALUES (
                    :member_id, :plan_name, :goal, :daily_calories,
                    :monday_menu, :tuesday_menu, :wednesday_menu, :thursday_menu,
                    :friday_menu, :saturday_menu, :sunday_menu, :notes, :status
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->bindParams($data));
        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un plan de alimentación semanal.
     *
     * @param int   $id   ID del plan
     * @param array $data Datos actualizados
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE weekly_diets
                SET member_id = :member_id,
                    plan_name = :plan_name,
                    goal = :goal,
                    daily_calories = :daily_calories,
                    monday_menu = :monday_menu,
                    tuesday_menu = :tuesday_menu,
                    wednesday_menu = :wednesday_menu,
                    thursday_menu = :thursday_menu,
                    friday_menu = :friday_menu,
                    saturday_menu = :saturday_menu,
                    sunday_menu = :sunday_menu,
                    notes = :notes,
                    status = :status
                WHERE id = :id';
        $params = $this->bindParams($data);
        $params['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Elimina un plan nutricional.
     *
     * @param int $id ID del plan
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM weekly_diets WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Prepara los parámetros comunes para insertar/actualizar una dieta semanal.
     *
     * @param array $data Datos del formulario
     * @return array
     */
    private function bindParams(array $data): array
    {
        return [
            'member_id' => (int) $data['member_id'],
            'plan_name' => trim((string) $data['plan_name']),
            'goal' => trim((string) $data['goal']),
            'daily_calories' => (int) $data['daily_calories'],
            'monday_menu' => trim((string) $data['monday_menu']),
            'tuesday_menu' => trim((string) $data['tuesday_menu']),
            'wednesday_menu' => trim((string) $data['wednesday_menu']),
            'thursday_menu' => trim((string) $data['thursday_menu']),
            'friday_menu' => trim((string) $data['friday_menu']),
            'saturday_menu' => trim((string) $data['saturday_menu']),
            'sunday_menu' => trim((string) $data['sunday_menu']),
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'status' => $data['status'] ?? 'active',
        ];
    }
}
