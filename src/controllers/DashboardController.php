<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Currency;
use App\Repository\BillRepository;

final class DashboardController extends AppController
{
    public function index(): void
    {
        $billName = '';
        $peopleCount = '';
        $totalAmount = '';
        $currency = Currency::PLN;
        $amountPerPerson = null;
        $error = null;
        $pendingBill = $_SESSION['pending_bill'] ?? null;

        if ($this->isPost()) {
            $pendingBill = null;
            unset($_SESSION['pending_bill']);
            $billName = trim(filter_input(INPUT_POST, 'bill_name') ?? '');
            $peopleCount = filter_input(INPUT_POST, 'people_count', FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 2147483647],
            ]);
            $totalAmount = str_replace(',', '.', trim(filter_input(INPUT_POST, 'total_amount') ?? ''));
            $currencyCode = $_POST['currency'] ?? Currency::PLN->value;
            $currency = is_string($currencyCode) ? Currency::tryFrom($currencyCode) : null;

            if ($billName === '' || mb_strlen($billName) > 150 || str_contains($billName, "\0")) {
                $error = 'Podaj nazwę rachunku (od 1 do 150 znaków).';
            } elseif (!is_int($peopleCount)) {
                $error = 'Podaj liczbę osób od 1 do 2 147 483 647.';
            } elseif (!preg_match('/\A[0-9]{1,10}(?:\.[0-9]{1,2})?\z/', $totalAmount) || (float) $totalAmount <= 0) {
                $error = 'Podaj dodatnią kwotę z maksymalnie dwoma miejscami po przecinku.';
            } elseif ($currency === null) {
                $error = 'Wybierz walutę z listy.';
            } else {
                $pendingBill = [
                    'name' => $billName,
                    'people_count' => $peopleCount,
                    'total_amount' => $totalAmount,
                    'currency' => $currency->value,
                    'token' => bin2hex(random_bytes(32)),
                ];
                $_SESSION['pending_bill'] = $pendingBill;
            }
        } elseif ($pendingBill !== null) {
            $billName = $pendingBill['name'];
            $peopleCount = $pendingBill['people_count'];
            $totalAmount = $pendingBill['total_amount'];
            $currency = Currency::from($pendingBill['currency'] ?? Currency::PLN->value);
        }

        if ($pendingBill !== null) {
            $amountPerPerson = round((float) $totalAmount / $peopleCount, 2);
        }

        $this->render('dashboard', [
            'pageTitle' => 'Podział rachunku',
            'billName' => $billName,
            'peopleCount' => $peopleCount,
            'totalAmount' => $totalAmount,
            'currency' => $currency ?? Currency::PLN,
            'amountPerPerson' => $amountPerPerson,
            'saveToken' => $pendingBill['token'] ?? null,
            'canSave' => isset($_SESSION['user']['id']),
            'error' => $error,
        ]);
    }

    public function save(): void
    {
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId === null) {
            header('Location: /login', true, 303);
            return;
        }

        $pendingBill = $_SESSION['pending_bill'] ?? null;
        $token = $_POST['save_token'] ?? null;
        if ($pendingBill === null || !is_string($token) || !hash_equals($pendingBill['token'], $token)) {
            header('Location: /dashboard', true, 303);
            return;
        }

        (new BillRepository())->save(
            $userId,
            $pendingBill['name'],
            $pendingBill['people_count'],
            $pendingBill['total_amount'],
            Currency::from($pendingBill['currency'] ?? Currency::PLN->value),
        );
        unset($_SESSION['pending_bill']);
        $_SESSION['bill_saved'] = true;

        header('Location: /bills/history', true, 303);
    }

    public function history(): void
    {
        $userId = $_SESSION['user']['id'] ?? null;
        $saved = $_SESSION['bill_saved'] ?? false;
        unset($_SESSION['bill_saved']);

        $this->render('bill-history', [
            'pageTitle' => 'Historia rachunków',
            'signedIn' => $userId !== null,
            'bills' => $userId === null ? [] : (new BillRepository())->findByUser($userId),
            'saved' => $saved,
        ]);
    }
}
