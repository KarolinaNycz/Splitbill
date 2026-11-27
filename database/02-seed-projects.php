<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Model\Project;
use App\Repository\ProjectRepository;

$repository = new ProjectRepository();
$existingTitles = array_map(
    static fn (Project $project): string => $project->getTitle(),
    $repository->findAll(),
);

$projects = [
    new Project(null, 'Aplikacja do planowania nauki', 'Projekt rozwijany podczas laboratoriów', 'active'),
    new Project(null, 'Portfolio studenckie', 'Prezentacja ukończonych projektów', 'completed'),
    new Project(null, 'System rezerwacji sal', 'Analiza wymagań i przygotowanie makiet', 'planned'),
];

foreach ($projects as $project) {
    if (!in_array($project->getTitle(), $existingTitles, true)) {
        $repository->save($project);
        echo sprintf("Dodano projekt #%d: %s\n", $project->getId(), $project->getTitle());
    }
}
