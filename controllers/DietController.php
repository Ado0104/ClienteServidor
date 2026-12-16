<?php

/**
 * Controlador de Alimentación - Dieta Semanal
 *
 * Coordina los planes nutricionales semanales (Lunes a Domingo) en el SERVIDOR.
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Diet.php';
require_once __DIR__ . '/../models/Member.php';

class DietController extends BaseController
{
    /** @var Diet */
    private $dietModel;

    /** @var Member */
    private $memberModel;

    public function __construct()
    {
        $this->dietModel = new Diet();
        $this->memberModel = new Member();
    }

    /**
     * Lista los planes de dieta semanal.
     *
     * @return void
     */
    public function index(): void
    {
        $diets = $this->dietModel->getAll();
        $this->render('diets/index.php', ['diets' => $diets]);
    }

    /**
     * Muestra el detalle completo de los 7 días de una dieta semanal.
     *
     * @return void
     */
    public function show(): void
    {
        $id = $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }

        $diet = $this->dietModel->getById($id);
        if (!$diet) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }

        $this->render('diets/show.php', ['diet' => $diet]);
    }

    /**
     * Muestra el formulario para crear una dieta semanal.
     *
     * @return void
     */
    public function create(): void
    {
        $members = $this->memberModel->getAll();
        $this->render('diets/create.php', [
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Guarda una nueva dieta semanal en el SERVIDOR.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->dietModel->create($_POST);
            $this->redirect('diet', 'index', ['success' => 'created']);
        }

        $members = $this->memberModel->getAll();
        $this->render('diets/create.php', [
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Muestra el formulario de edición de dieta semanal.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }

        $diet = $this->dietModel->getById($id);
        if (!$diet) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('diets/edit.php', [
            'diet' => $diet,
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Actualiza una dieta semanal existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = $this->extractPositiveId($_POST);
        if ($id === null) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }

        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->dietModel->update($id, $_POST);
            $this->redirect('diet', 'index', ['success' => 'updated']);
        }

        $diet = $this->dietModel->getById($id);
        if (!$diet) {
            $this->redirect('diet', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('diets/edit.php', [
            'diet' => array_merge($diet, $_POST),
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Elimina una dieta semanal.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = $this->extractPositiveId($_POST) ?? $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('diet', 'index', ['error' => 'delete_failed']);
        }

        $this->dietModel->delete($id);
        $this->redirect('diet', 'index', ['success' => 'deleted']);
    }

    /**
     * Valida en el SERVIDOR los campos de la dieta semanal.
     *
     * @param array $data Datos del formulario
     * @return array
     */
    private function validate(array $data): array
    {
        $errors = [];

        $memberId = $this->extractPositiveId($data, 'member_id');
        if ($memberId === null || !$this->memberModel->getById($memberId)) {
            $errors['member_id'] = 'Debe seleccionar un miembro válido';
        }

        $this->requireText($data, 'plan_name', 'El nombre del plan', 120, $errors);
        $this->requireText($data, 'goal', 'El objetivo nutricional', 60, $errors);
        $this->requireIntRange($data, 'daily_calories', 'Las calorías diarias', 800, 8000, $errors);

        $days = [
            'monday_menu' => 'El menú del lunes',
            'tuesday_menu' => 'El menú del martes',
            'wednesday_menu' => 'El menú del miércoles',
            'thursday_menu' => 'El menú del jueves',
            'friday_menu' => 'El menú del viernes',
            'saturday_menu' => 'El menú del sábado',
            'sunday_menu' => 'El menú del domingo',
        ];
        foreach ($days as $field => $label) {
            $this->requireText($data, $field, $label, 1000, $errors);
        }

        $this->requireInList($data, 'status', 'El estado', ['active', 'inactive'], $errors);

        return $errors;
    }
}
