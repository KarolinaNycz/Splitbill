<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Project;
use App\Repository\ProjectRepository;

final class ProjectController extends AppController
{
    private const STATUSES = ['planned', 'active', 'completed'];

    public function index(): void
    {
        $this->renderProjects();
    }

    public function create(): void
    {
        [$project, $error] = $this->projectFromRequest();

        if ($project === null) {
            $this->renderProjects($error);
            return;
        }

        (new ProjectRepository())->save($project);
        $this->redirect('/projects?created=1');
    }

    public function update(int $id): void
    {
        $repository = new ProjectRepository();
        if ($repository->find($id) === null) {
            http_response_code(404);
            $this->renderProjects('Nie znaleziono projektu.');
            return;
        }

        [$project, $error] = $this->projectFromRequest($id);
        if ($project === null) {
            $this->renderProjects($error);
            return;
        }

        $repository->update($project);
        $this->redirect('/projects?updated=1');
    }

    public function delete(int $id): void
    {
        (new ProjectRepository())->delete($id);
        $this->redirect('/projects?deleted=1');
    }

    /** @return array{0: ?Project, 1: ?string} */
    private function projectFromRequest(?int $id = null): array
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'planned');

        if ($title === '') {
            return [null, 'Tytuł projektu jest wymagany.'];
        }

        $titleLength = function_exists('mb_strlen') ? mb_strlen($title) : strlen($title);
        if ($titleLength > 150) {
            return [null, 'Tytuł może mieć maksymalnie 150 znaków.'];
        }

        if (!in_array($status, self::STATUSES, true)) {
            return [null, 'Wybrano niedozwolony status projektu.'];
        }

        return [new Project($id, $title, $description === '' ? null : $description, $status), null];
    }

    private function renderProjects(?string $error = null): void
    {
        $message = match (true) {
            isset($_GET['created']) => 'Projekt został dodany.',
            isset($_GET['updated']) => 'Projekt został zaktualizowany.',
            isset($_GET['deleted']) => 'Projekt został usunięty.',
            default => null,
        };

        $this->render('projects', [
            'pageTitle' => 'Projekty',
            'projects' => (new ProjectRepository())->findAll(),
            'statuses' => self::STATUSES,
            'message' => $message,
            'error' => $error,
        ]);
    }

    private function redirect(string $location): never
    {
        header('Location: ' . $location, true, 303);
        exit;
    }
}
