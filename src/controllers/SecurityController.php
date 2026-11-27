<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;

final class SecurityController extends AppController
{
    public function login(): void
    {
        if ($this->isPost()) {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            // sprawdzamy czy email jest w bazie danych
            $user = (new UserRepository())->findByEmail($email);

            // porównujemy hash hasła z tym przesłanym w formularzu
            if ($user === null || !password_verify($password, $user['password'])) {
                $this->render('login', [
                    'pageTitle' => 'Logowanie',
                    'formHeading' => 'Zaloguj się do SplitBill',
                    'error' => 'Nieprawidłowy adres e-mail lub hasło.',
                    'email' => $email,
                ]);

                return;
            }

            // tworzymy sesję użytkownika
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'email' => $user['email'],
            ];

            header('Location: /dashboard');
            exit;
        }

        $this->render('login', [
            'pageTitle' => 'Logowanie',
            'formHeading' => 'Zaloguj się do SplitBill',
        ]);
    }

    public function register(): void
    {
        if ($this->isPost()) {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $passwordRepeat = (string) ($_POST['password_repeat'] ?? '');
            $error = null;

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Podaj poprawny adres e-mail.';
            } elseif (strlen($password) < 6) {
                $error = 'Hasło musi mieć co najmniej 6 znaków.';
            } elseif ($password !== $passwordRepeat) {
                $error = 'Podane hasła nie są takie same.';
            }

            $users = new UserRepository();

            if ($error === null && $users->findByEmail($email) !== null) {
                $error = 'Konto z takim adresem e-mail już istnieje.';
            }

            if ($error !== null) {
                $this->render('register', [
                    'pageTitle' => 'Rejestracja',
                    'error' => $error,
                    'email' => $email,
                ]);

                return;
            }

            $users->create($email, $password);
            $_SESSION['success'] = 'Konto zostało utworzone. Możesz się zalogować.';

            header('Location: /login');
            exit;
        }

        $this->render('register', [
            'pageTitle' => 'Rejestracja',
        ]);
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        header('Location: /login');
        exit;
    }
}
