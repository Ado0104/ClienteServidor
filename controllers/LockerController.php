<?php

/**
 * Controlador de Casilleros (Lockers)
 *
 * Coordina la administración de casilleros y asignación a miembros en el SERVIDOR.
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Locker.php';
require_once __DIR__ . '/../models/Member.php';

class LockerController extends BaseController
{
    /** @var Locker */
    private $lockerModel;

    /** @var Member */
    private $memberModel;

    public function __construct()
    {
        $this->lockerModel = new Locker();
        $this->memberModel = new Member();
    }

    /**
     * Lista todos los casilleros y su estado actual.
     *
     * @return void
     */
    public function index(): void
    {
        $lockers = $this->lockerModel->getAll();
        $this->render('lockers/index.php', ['lockers' => $lockers]);
    }

    /**
     * Muestra el formulario para registrar un nuevo casillero.
     *
     * @return void
     */
    public function create(): void
    {
        $members = $this->memberModel->getAll();
        $this->render('lockers/create.php', [
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Guarda un nuevo casillero aplicando reglas de asignación en el SERVIDOR.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $payload = $this->normalizePayload($_POST);
            $this->lockerModel->create($payload);
            $this->redirect('locker', 'index', ['success' => 'created']);
        }

        $members = $this->memberModel->getAll();
        $this->render('lockers/create.php', [
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Muestra el formulario de edición/asignación de casillero.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('locker', 'index', ['error' => 'not_found']);
        }

        $locker = $this->lockerModel->getById($id);
        if (!$locker) {
            $this->redirect('locker', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('lockers/edit.php', [
            'locker' => $locker,
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Actualiza un casillero existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = $this->extractPositiveId($_POST);
        if ($id === null) {
            $this->redirect('locker', 'index', ['error' => 'not_found']);
        }

        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $payload = $this->normalizePayload($_POST);
            $this->lockerModel->update($id, $payload);
            $this->redirect('locker', 'index', ['success' => 'updated']);
        }

        $locker = $this->lockerModel->getById($id);
        if (!$locker) {
            $this->redirect('locker', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('lockers/edit.php', [
            'locker' => array_merge($locker, $_POST),
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Elimina un casillero.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = $this->extractPositiveId($_POST) ?? $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('locker', 'index', ['error' => 'delete_failed']);
        }

        $this->lockerModel->delete($id);
        $this->redirect('locker', 'index', ['success' => 'deleted']);
    }

    /**
     * Normaliza la asignación miembro/fecha según el estado del casillero.
     *
     * @param array $data Datos del formulario
     * @return array
     */
    private function normalizePayload(array $data): array
    {
        $status = (string) ($data['status'] ?? 'available');
        if ($status !== 'occupied') {
            $data['member_id'] = null;
            $data['assigned_at'] = null;
        } else {
            $data['member_id'] = (int) $data['member_id'];
            $data['assigned_at'] = !empty($data['assigned_at']) ? $data['assigned_at'] : date('Y-m-d');
        }
        return $data;
    }

    /**
     * Valida en el SERVIDOR los datos del casillero.
     *
     * @param array    $data      Datos del formulario
     * @param int|null $excludeId ID a excluir en verificación de unicidad
     * @return array
     */
    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $this->requireText($data, 'locker_number', 'El código de casillero', 20, $errors);
        if (
            !isset($errors['locker_number'])
            && $this->lockerModel->numberExists((string) $data['locker_number'], $excludeId)
        ) {
            $errors['locker_number'] = 'Ese número de casillero ya está registrado';
        }

        $this->requireText($data, 'zone', 'La zona', 50, $errors);
        $this->requireInList($data, 'size', 'El tamaño', ['small', 'medium', 'large'], $errors);
        $this->requireInList($data, 'status', 'El estado', ['available', 'occupied', 'maintenance'], $errors);

        if (($data['status'] ?? '') === 'occupied') {
            $memberId = $this->extractPositiveId($data, 'member_id');
            if ($memberId === null || !$this->memberModel->getById($memberId)) {
                $errors['member_id'] = 'Debe asignar un miembro válido cuando el casillero está ocupado';
            }
        }

        return $errors;
    }
}
