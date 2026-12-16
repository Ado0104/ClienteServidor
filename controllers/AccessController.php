<?php

/**
 * Controlador de Gestión de Accesos
 *
 * Registra entradas y salidas al gimnasio y valida en el SERVIDOR
 * si el miembro está activo antes de conceder el acceso.
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Access.php';
require_once __DIR__ . '/../models/Member.php';

class AccessController extends BaseController
{
    /** @var Access */
    private $accessModel;

    /** @var Member */
    private $memberModel;

    public function __construct()
    {
        $this->accessModel = new Access();
        $this->memberModel = new Member();
    }

    /**
     * Lista el historial de accesos.
     *
     * @return void
     */
    public function index(): void
    {
        $accessLogs = $this->accessModel->getAll();
        $this->render('accesses/index.php', ['accessLogs' => $accessLogs]);
    }

    /**
     * Muestra el formulario para registrar una entrada o salida.
     *
     * @return void
     */
    public function create(): void
    {
        $members = $this->memberModel->getAll();
        $this->render('accesses/create.php', [
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Procesa el registro de acceso aplicando validación de membresía en el SERVIDOR.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $payload = $this->enforceServerAccessPolicy($_POST);
            $this->accessModel->create($payload);
            $successFlag = $payload['access_status'] === 'denied' ? 'access_denied' : 'created';
            $this->redirect('access', 'index', ['success' => $successFlag]);
        }

        $members = $this->memberModel->getAll();
        $this->render('accesses/create.php', [
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Muestra el formulario de edición de acceso.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('access', 'index', ['error' => 'not_found']);
        }

        $accessLog = $this->accessModel->getById($id);
        if (!$accessLog) {
            $this->redirect('access', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('accesses/edit.php', [
            'accessLog' => $accessLog,
            'members' => $members,
            'errors' => [],
        ]);
    }

    /**
     * Actualiza un registro de acceso existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = $this->extractPositiveId($_POST);
        if ($id === null) {
            $this->redirect('access', 'index', ['error' => 'not_found']);
        }

        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $payload = $this->enforceServerAccessPolicy($_POST);
            $this->accessModel->update($id, $payload);
            $this->redirect('access', 'index', ['success' => 'updated']);
        }

        $accessLog = $this->accessModel->getById($id);
        if (!$accessLog) {
            $this->redirect('access', 'index', ['error' => 'not_found']);
        }

        $members = $this->memberModel->getAll();
        $this->render('accesses/edit.php', [
            'accessLog' => array_merge($accessLog, $_POST),
            'members' => $members,
            'errors' => $errors,
        ]);
    }

    /**
     * Elimina un registro de acceso.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = $this->extractPositiveId($_POST) ?? $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('access', 'index', ['error' => 'delete_failed']);
        }

        $this->accessModel->delete($id);
        $this->redirect('access', 'index', ['success' => 'deleted']);
    }

    /**
     * Regla de seguridad del SERVIDOR: si el miembro está inactivo o suspendido,
     * el servidor deniega automáticamente la entrada.
     *
     * @param array $data Datos del formulario
     * @return array
     */
    private function enforceServerAccessPolicy(array $data): array
    {
        $memberId = (int) $data['member_id'];
        $member = $this->memberModel->getById($memberId);

        $rawTime = trim((string) ($data['access_time'] ?? ''));
        $normalizedTime = $rawTime !== '' ? str_replace('T', ' ', $rawTime) : date('Y-m-d H:i:s');
        if (strlen($normalizedTime) === 16) {
            $normalizedTime .= ':00';
        }
        $data['access_time'] = $normalizedTime;

        if ($member && ($member['status'] ?? '') !== 'active' && ($data['access_type'] ?? '') === 'entry') {
            $data['access_status'] = 'denied';
            $reason = 'Denegado automáticamente por el servidor: miembro ' . $member['status'];
            $existingNotes = trim((string) ($data['notes'] ?? ''));
            $data['notes'] = $existingNotes !== '' ? $existingNotes . ' | ' . $reason : $reason;
        }

        return $data;
    }

    /**
     * Valida en el SERVIDOR los datos del acceso.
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

        $this->requireInList($data, 'access_type', 'El tipo de movimiento', ['entry', 'exit'], $errors);
        $this->requireInList($data, 'access_method', 'El método de acceso', ['qr', 'card', 'biometric', 'manual'], $errors);
        $this->requireText($data, 'zone', 'La zona', 60, $errors);
        $this->requireInList($data, 'access_status', 'El resultado del acceso', ['granted', 'denied'], $errors);
        $this->requireText($data, 'access_time', 'La fecha y hora', 30, $errors);

        return $errors;
    }
}
