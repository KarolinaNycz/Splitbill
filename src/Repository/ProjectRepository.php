<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database;
use App\Model\Project;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

final class ProjectRepository
{
    private PDO $database;

    public function __construct(?PDO $database = null)
    {
        $this->database = $database ?? Database::connection();
    }

    /** @return list<Project> */
    public function findAll(): array
    {
        $statement = $this->database->query(
            'SELECT id, title, description, status, created_at, updated_at
             FROM projects
             ORDER BY created_at DESC, id DESC',
        );

        return array_map(
            fn (array $row): Project => $this->mapRowToProject($row),
            $statement->fetchAll(),
        );
    }

    public function find(int $id): ?Project
    {
        $statement = $this->database->prepare(
            'SELECT id, title, description, status, created_at, updated_at
             FROM projects
             WHERE id = :id',
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row === false ? null : $this->mapRowToProject($row);
    }

    public function save(Project $project): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO projects (title, description, status)
             VALUES (:title, :description, :status)
             RETURNING id',
        );
        $statement->execute($this->projectParameters($project));
        $project->setId((int) $statement->fetchColumn());
    }

    public function update(Project $project): void
    {
        if ($project->getId() === null) {
            throw new InvalidArgumentException('Nie można zaktualizować projektu bez id.');
        }

        $statement = $this->database->prepare(
            'UPDATE projects
             SET title = :title,
                 description = :description,
                 status = :status,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id',
        );
        $statement->execute([
            'id' => $project->getId(),
            ...$this->projectParameters($project),
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare('DELETE FROM projects WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    /** @return array{title: string, description: ?string, status: string} */
    private function projectParameters(Project $project): array
    {
        return [
            'title' => $project->getTitle(),
            'description' => $project->getDescription(),
            'status' => $project->getStatus(),
        ];
    }

    /** @param array<string, mixed> $row */
    private function mapRowToProject(array $row): Project
    {
        return new Project(
            (int) $row['id'],
            (string) $row['title'],
            $row['description'] === null ? null : (string) $row['description'],
            (string) $row['status'],
            new DateTimeImmutable((string) $row['created_at']),
            new DateTimeImmutable((string) $row['updated_at']),
        );
    }
}
