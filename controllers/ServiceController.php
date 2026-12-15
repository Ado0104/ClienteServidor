<?php

/**
 * Controlador de Servicios del Gimnasio
 *
 * Coordina las peticiones HTTP del CLIENTE con el modelo Service en el SERVIDOR.
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Service.php';

class ServiceController extends BaseController
{
    /** @var Service */
    private $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    /**
     * Lista todos los servicios disponibles.
     *
     * @return void
     */
    public function index(): void
    {
        $services = $this->serviceModel->getAll();
        $this->render('services/index.php', ['services' => $services]);
    }

    /**
     * Muestra el formulario de creación de servicio.
     *
     * @return void
     */
    public function create(): void
    {
        $this->render('services/create.php', ['errors' => []]);
    }

    /**
     * Procesa la creación de un nuevo servicio en el SERVIDOR.
     *
     * @return void
     */
    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->serviceModel->create($_POST);
            $this->redirect('service', 'index', ['success' => 'created']);
        }

        $this->render('services/create.php', ['errors' => $errors]);
    }

    /**
     * Muestra el formulario de edición de un servicio.
     *
     * @return void
     */
    public function edit(): void
    {
        $id = $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('service', 'index', ['error' => 'not_found']);
        }

        $service = $this->serviceModel->getById($id);
        if (!$service) {
            $this->redirect('service', 'index', ['error' => 'not_found']);
        }

        $this->render('services/edit.php', [
            'service' => $service,
            'errors' => [],
        ]);
    }

    /**
     * Procesa la actualización de un servicio existente.
     *
     * @return void
     */
    public function update(): void
    {
        $id = $this->extractPositiveId($_POST);
        if ($id === null) {
            $this->redirect('service', 'index', ['error' => 'not_found']);
        }

        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->serviceModel->update($id, $_POST);
            $this->redirect('service', 'index', ['success' => 'updated']);
        }

        $service = $this->serviceModel->getById($id);
        if (!$service) {
            $this->redirect('service', 'index', ['error' => 'not_found']);
        }

        $this->render('services/edit.php', [
            'service' => array_merge($service, $_POST),
            'errors' => $errors,
        ]);
    }

    /**
     * Elimina un servicio del SERVIDOR.
     *
     * @return void
     */
    public function delete(): void
    {
        $id = $this->extractPositiveId($_POST) ?? $this->extractPositiveId($_GET);
        if ($id === null) {
            $this->redirect('service', 'index', ['error' => 'delete_failed']);
        }

        $this->serviceModel->delete($id);
        $this->redirect('service', 'index', ['success' => 'deleted']);
    }

    /**
     * Valida en el SERVIDOR los datos enviados por el CLIENTE.
     *
     * @param array    $data      Datos del formulario
     * @param int|null $excludeId ID a excluir en unicidad
     * @return array
     */
    public function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        $this->requireText($data, 'name', 'El nombre del servicio', 100, $errors);
        if (!isset($errors['name']) && $this->serviceModel->nameExists((string) $data['name'], $excludeId)) {
            $errors['name'] = 'Ya existe un servicio con ese nombre';
        }

        $this->requireText($data, 'category', 'La categoría', 50, $errors);
        $this->requireNonNegativeDecimal($data, 'price', 'El precio', $errors);
        $this->requireIntRange($data, 'duration_minutes', 'La duración (min)', 5, 600, $errors);
        $this->requireInList($data, 'status', 'El estado', ['active', 'inactive'], $errors);

        return $errors;
    }
}
