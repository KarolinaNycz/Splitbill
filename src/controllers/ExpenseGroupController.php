<?php

declare(strict_types=1);

namespace App\Controller;

use App\Csrf;
use App\Model\Currency;
use App\Model\ExpenseGroup;
use App\Model\GroupExpense;
use App\Repository\ExpenseGroupRepository;
use App\Repository\GroupExpenseRepository;
use App\Repository\UserRepository;

final class ExpenseGroupController extends AppController
{
    public function index(): void
    {
        $this->renderGroups($this->requireUserId());
    }

    public function show(int $id): void
    {
        $userId = $this->requireUserId();
        $group = $this->findGroup($id, $userId);
        if ($group !== null) {
            $this->renderGroup($group, $userId);
        }
    }

    public function addMember(int $id): void
    {
        $userId = $this->requireUserId();
        $group = $this->findGroup($id, $userId);
        if ($group === null) {
            return;
        }

        if (!$group->isOwnedBy($userId)) {
            http_response_code(403);
            $this->renderGroup($group, $userId, 'Tylko właściciel może dodawać osoby do grupy.');
            return;
        }
        if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $this->renderGroup($group, $userId, 'Formularz wygasł. Spróbuj ponownie.');
            return;
        }

        $email = $this->postString('email');
        $member = filter_var($email, FILTER_VALIDATE_EMAIL) !== false
            ? (new UserRepository())->findByEmail($email)
            : null;
        if ($member === null) {
            http_response_code(422);
            $this->renderGroup($group, $userId, 'Podaj e-mail istniejącego konta SplitBill.');
            return;
        }

        if (!$group->isOwnedBy($member->getId())) {
            (new ExpenseGroupRepository())->addMember($id, $member->getId());
        }
        header('Location: /groups/' . $id, true, 303);
    }

    public function addExpense(int $id): void
    {
        $userId = $this->requireUserId();
        $group = $this->findGroup($id, $userId);
        if ($group === null) {
            return;
        }
        if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $this->renderGroup($group, $userId, 'Formularz wygasł. Spróbuj ponownie.');
            return;
        }

        $name = $this->postString('expense_name');
        $amount = $this->postString('amount');
        $currencyCode = $this->postString('currency');
        $payerId = filter_input(INPUT_POST, 'payer_id', FILTER_VALIDATE_INT);
        $memberEmails = (new ExpenseGroupRepository())->members($id);
        $selected = filter_input(INPUT_POST, 'participants', FILTER_VALIDATE_INT, FILTER_REQUIRE_ARRAY) ?? [];
        $participantIds = is_array($selected) ? array_values(array_unique(array_filter($selected, 'is_int'))) : [];
        $validParticipants = is_array($selected) && $participantIds !== []
            && count($participantIds) === count($selected)
            && array_diff($participantIds, array_keys($memberEmails)) === [];
        $currency = Currency::tryFrom($currencyCode);
        $totalCents = $this->parseAmount($amount);

        $error = match (true) {
            $name === '', !mb_check_encoding($name, 'UTF-8'), mb_strlen($name) > 150, str_contains($name, "\0") =>
                'Podaj nazwę wydatku o długości od 1 do 150 znaków.',
            $totalCents === null => 'Podaj dodatnią kwotę z maksymalnie dwoma miejscami po przecinku.',
            $currency === null => 'Wybierz walutę.',
            !is_int($payerId), !isset($memberEmails[$payerId]) => 'Wybierz płatnika z grupy.',
            !$validParticipants => 'Wybierz co najmniej jednego uczestnika z grupy.',
            default => null,
        };
        if ($error !== null) {
            http_response_code(422);
            $this->renderGroup($group, $userId, $error, [
                'name' => $name, 'amount' => $amount, 'currency' => $currencyCode,
                'payer' => $payerId, 'participants' => $participantIds,
            ]);
            return;
        }

        $shares = GroupExpense::splitEqually($totalCents, $participantIds);
        (new GroupExpenseRepository())->create($id, $name, $payerId, $totalCents, $currency, $shares);
        header('Location: /groups/' . $id . '#group-expenses', true, 303);
    }

    public function create(): void
    {
        $userId = $this->requireUserId();
        if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $this->renderGroups($userId, 'Formularz wygasł. Spróbuj ponownie.');
            return;
        }

        $name = filter_input(INPUT_POST, 'name') ?? '';
        $description = filter_input(INPUT_POST, 'description') ?? '';
        $name = is_string($name) ? trim($name, " \t\n\r\v") : '';
        $description = is_string($description) ? trim($description, " \t\n\r\v") : '';

        $error = match (true) {
            $name === '', mb_strlen($name) > 150, str_contains($name, "\0") =>
                'Podaj nazwę grupy o długości od 1 do 150 znaków.',
            mb_strlen($description) > 500, str_contains($description, "\0") =>
                'Opis może mieć maksymalnie 500 znaków i nie może zawierać znaków NUL.',
            default => null,
        };
        if ($error !== null) {
            http_response_code(422);
            $this->renderGroups($userId, $error, $name, $description);
            return;
        }

        $id = (new ExpenseGroupRepository())->create($userId, $name, $description === '' ? null : $description);
        header('Location: /groups/' . $id, true, 303);
    }

    private function requireUserId(): int
    {
        $userId = $_SESSION['user']['id'] ?? null;
        if (!is_int($userId) || $userId <= 0) {
            header('Location: /login', true, 303);
            exit;
        }

        return $userId;
    }

    private function findGroup(int $id, int $userId): ?ExpenseGroup
    {
        $group = (new ExpenseGroupRepository())->findForMember($id, $userId);
        if ($group === null) {
            http_response_code(404);
            (new DefaultController())->notFound();
        }

        return $group;
    }

    private function renderGroup(ExpenseGroup $group, int $userId, ?string $error = null, array $expenseForm = []): void
    {
        $this->render('group', [
            'pageTitle' => $group->getName(),
            'group' => $group,
            'userId' => $userId,
            'members' => (new ExpenseGroupRepository())->members($group->getId()),
            'expenses' => (new GroupExpenseRepository())->findByGroup($group->getId()),
            'error' => $error,
            'expenseForm' => $expenseForm,
        ]);
    }

    private function postString(string $field): string
    {
        $value = filter_input(INPUT_POST, $field);

        return is_string($value) ? trim($value, " \t\n\r\v") : '';
    }

    private function parseAmount(string $amount): ?int
    {
        if (!preg_match('/\A([0-9]{1,10})(?:[.,]([0-9]{1,2}))?\z/', $amount, $parts)) {
            return null;
        }

        $cents = (int) $parts[1] * 100 + (int) str_pad($parts[2] ?? '', 2, '0', STR_PAD_RIGHT);

        return $cents > 0 ? $cents : null;
    }

    private function renderGroups(int $userId, ?string $error = null, string $name = '', string $description = ''): void
    {
        $this->render('groups', [
            'pageTitle' => 'Moje grupy',
            'groups' => (new ExpenseGroupRepository())->findByMember($userId),
            'error' => $error,
            'name' => $name,
            'description' => $description,
        ]);
    }
}
