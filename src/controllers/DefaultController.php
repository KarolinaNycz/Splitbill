<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ExpenseGroupRepository;
use App\Repository\GroupExpenseRepository;

final class DefaultController extends AppController
{
    public function index(): void
    {
        $userId = $_SESSION['user']['id'] ?? null;
        if (is_int($userId)) {
            $expenses = new GroupExpenseRepository();
            $groups = (new ExpenseGroupRepository())->findByMember($userId);
            $this->render('overview', [
                'pageTitle' => 'Pulpit | SplitBill',
                'balances' => $expenses->balancesForUser($userId),
                'recentExpenses' => $expenses->findRecentForMember($userId),
                'groups' => array_slice($groups, 0, 4),
                'addExpensePath' => match (count($groups)) {
                    0 => '/groups#create-group-heading',
                    1 => '/groups/' . $groups[0]->getId() . '#add-expense',
                    default => '/groups#group-list-heading',
                },
            ]);
            return;
        }

        $this->render('home', [
            'pageTitle' => 'SplitBill',
            'heading' => 'Dziel rachunki szybko i po równo',
        ]);
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => 'Nie znaleziono strony',
        ]);
    }
}
