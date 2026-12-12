<?php

class TaskController
{
    private Task $taskModel;

    public function __construct(Task $taskModel)
    {
        $this->taskModel = $taskModel;
    }

    /**
     * Affiche la liste des tâches avec filtrage (all | pending | done).
     */
    public function index(?string $error = null, ?array $editingTask = null): void
    {
        $allTasks = $this->taskModel->getAll();

        // Validation du filtre demandé via GET
        $filter = $_GET['filter'] ?? 'all';
        if (!in_array($filter, ['all', 'pending', 'done'], true)) {
            $filter = 'all';
        }

        // Application du filtre
        $tasks = array_filter($allTasks, function (array $task) use ($filter): bool {
            if ($filter === 'pending') {
                return (int) $task['done'] === 0;
            }
            if ($filter === 'done') {
                return (int) $task['done'] === 1;
            }
            return true;
        });

        $counts = [
            'all'     => count($allTasks),
            'pending' => count(array_filter($allTasks, fn($t) => (int) $t['done'] === 0)),
            'done'    => count(array_filter($allTasks, fn($t) => (int) $t['done'] === 1)),
        ];

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        ob_start();
        require __DIR__ . '/../views/task_list.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Traite l'ajout d'une tâche (POST classique ou AJAX).
     */
    public function add(): void
    {
        $this->requirePostMethod();
        $this->verifyCsrfToken();

        $title = trim($_POST['title'] ?? '');
        $validationError = $this->validateTitle($title);

        if ($validationError !== null) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => $validationError], 422);
            }
            $this->index($validationError);
            return;
        }

        $this->taskModel->add($title);

        if ($this->isAjaxRequest()) {
            // Récupère la dernière tâche insérée pour mise à jour immédiate du DOM
            $tasks = $this->taskModel->getAll();
            $createdTask = $tasks[0] ?? null;

            $this->jsonResponse([
                'success' => true,
                'message' => 'Tâche ajoutée avec succès.',
                'task'    => $createdTask,
            ]);
        }

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tâche ajoutée avec succès.'];
        $this->redirectToIndex();
    }

    /**
     * Affiche le formulaire d'édition pré-rempli.
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $this->render404('Identifiant de tâche invalide.');
            return;
        }

        $task = $this->taskModel->getById($id);
        if (!$task) {
            $this->render404('Tâche introuvable.');
            return;
        }

        $this->index(null, $task);
    }

    /**
     * Traite la mise à jour d'une tâche.
     */
    public function update(): void
    {
        $this->requirePostMethod();
        $this->verifyCsrfToken();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $title = trim($_POST['title'] ?? '');

        if (!$id || $id <= 0) {
            $this->render404('Identifiant de tâche invalide.');
            return;
        }

        $validationError = $this->validateTitle($title);
        if ($validationError !== null) {
            $editingTask = ['id' => $id, 'title' => $title];
            $this->index($validationError, $editingTask);
            return;
        }

        $this->taskModel->update($id, $title);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tâche modifiée avec succès.'];
        $this->redirectToIndex();
    }

    /**
     * Bascule l'état terminé/non terminé (POST classique ou AJAX).
     */
    public function toggle(): void
    {
        $this->requirePostMethod();
        $this->verifyCsrfToken();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'ID invalide.'], 400);
            }
            $this->redirectToIndex();
            return;
        }

        $this->taskModel->toggleDone($id);

        if ($this->isAjaxRequest()) {
            $updatedTask = $this->taskModel->getById($id);
            $this->jsonResponse([
                'success' => true,
                'done'    => (int) ($updatedTask['done'] ?? 0),
            ]);
        }

        $this->redirectToIndex();
    }

    /**
     * Supprime une tâche (POST classique ou AJAX).
     */
    public function delete(): void
    {
        $this->requirePostMethod();
        $this->verifyCsrfToken();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'ID invalide.'], 400);
            }
            $this->redirectToIndex();
            return;
        }

        $this->taskModel->delete($id);

        if ($this->isAjaxRequest()) {
            $this->jsonResponse([
                'success' => true,
                'message' => 'Tâche supprimée.',
            ]);
        }

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tâche supprimée.'];
        $this->redirectToIndex();
    }

    private function validateTitle(string $title): ?string
    {
        if ($title === '') {
            return 'Le titre de la tâche ne peut pas être vide.';
        }
        if (mb_strlen($title) > 255) {
            return 'Le titre ne doit pas dépasser 255 caractères.';
        }
        return null;
    }

    private function redirectToIndex(): void
    {
        header('Location: index.php?action=index');
        exit;
    }

    private function requirePostMethod(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Méthode HTTP non autorisée (POST requis).');
        }
    }

    private function verifyCsrfToken(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Jeton CSRF invalide.'], 403);
            }
            http_response_code(403);
            die('Jeton CSRF invalide.');
        }
    }

    private function isAjaxRequest(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    private function jsonResponse(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function render404(string $message = 'Page ou action introuvable.'): void
    {
        http_response_code(404);
        $content = '<div class="alert alert-error"><h2>Erreur 404</h2><p>'
                 . htmlspecialchars($message)
                 . '</p><a href="index.php?action=index" class="btn btn-primary">Retour à l\'accueil</a></div>';
        require __DIR__ . '/../views/layout.php';
    }
}