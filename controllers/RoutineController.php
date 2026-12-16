<?php

/**
 * Controlador de Rutinas de Ejercicios
 *
 * Coordina la gestión de rutinas personalizadas para los miembros en el SERVIDOR.
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Routine.php';
require_once __DIR__ . '/../models/Member.php';

class RoutineController extends BaseController
{
    /** @var Routine */
    private $routineModel;

    /** @var Member */
    private $memberModel;

    public function __construct()
    {
        $this->routineModel = new Routine();
        $this->memberModel = new Member();
    }

    /**
     * Lista todas las rutinas de ejercicios.
     *
     * @return void
     */
    public function index(): void
    {
        $routines = $this->routineModel->getAll();
        $this->render('routines/index.php', ['routines' => $routines]);
    }

    /**
     * Muestra el formulario para crear una rutina.
     *
     * @return void
     */
    public function create(): void
    {
        $members = $this->memberModel->getAll();
        $this->render('routines/create.php', [
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Almacena una nueva rutina de ejercicios.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->routineModel->create($_POST);
            $this->redirect('routine', 'index', ['success' => 'created']);
        }

        $members = $this->memberModel->getAll();
        $this->render('routines/create.php', [
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Muestra el formulario de edición de rutina.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }

        $routine = $this->routineModel->getById($id);
        if (!$routine) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('routines/edit.php', [
            'routine' => $routine,
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Actualiza una rutina existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = $this->extractPositiveId($_POST);
        if ($id === null) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }

        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->routineModel->update($id, $_POST);
            $this->redirect('routine', 'index', ['success' => 'updated']);
        }

        $routine = $this->routineModel->getById($id);
        if (!$routine) {
            $this->redirect('routine', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('routines/edit.php', [
            'routine' => array_merge($routine, $_POST),
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Elimina una rutina.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = $this->extractPositiveId($_POST) ?? $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('routine', 'index', ['error' => 'delete_failed']);
        }

        $this->routineModel->delete($id);
        $this->redirect('routine', 'index', ['success' => 'deleted']);
    }

    /**
     * Valida en el SERVIDOR los datos de la rutina.
     *
     * @param array $data Datos recibidos del cliente
     * @return array
     */
    private function validate(array $data): array
    {
        $errors = [];

        $memberId = $this->extractPositiveId($data, 'member_id');
        if ($memberId === null || !$this->memberModel->getById($memberId)) {
            $errors['member_id'] = 'Debe seleccionar un miembro válido';
        }

        $this->requireText($data, 'name', 'El nombre de la rutina', 120, $errors);
        $this->requireText($data, 'goal', 'El objetivo', 60, $errors);
        $this->requireInList($data, 'difficulty', 'La dificultad', ['beginner', 'intermediate', 'advanced'], $errors);
        $this->requireIntRange($data, 'days_per_week', 'Los días por semana', 1, 7, $errors);
        $this->requireText($data, 'exercises', 'Los ejercicios', 2000, $errors);
        $this->requireText($data, 'instructor_name', 'El instructor', 100, $errors);
        $this->requireInList($data, 'status', 'El estado', ['active', 'completed', 'paused'], $errors);

        return $errors;
    }
}
