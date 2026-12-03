<?php

declare(strict_types=1);

namespace App\Controller;

use App\Csrf;
use App\Repository\UserRepository;

final class SecurityController extends AppController
{
    private const CSRF_ERROR = 'Formularz wygasł. Spróbuj ponownie.';

    public function login(): void
    {
        if ($this->isPost()) {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
                http_response_code(403);
                $this->renderLogin($email, self::CSRF_ERROR);
                return;
            }

            $user = (new UserRepository())->findByEmail($email);
            if ($user === null || !$user->verifyPassword($password)) {
                $this->renderLogin($email, 'Nieprawidłowy adres e-mail lub hasło.');
                return;
            }

            session_regenerate_id(true);
            unset($_SESSION['csrf_token']);
            $_SESSION['user'] = [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
            ];

            header('Location: /dashboard', true, 303);
            exit;
        }

        $this->renderLogin();
    }

    public function register(): void
    {
        if ($this->isPost()) {
            $displayNameInput = $_POST['display_name'] ?? '';
            $displayName = is_string($displayNameInput) ? trim($displayNameInput, " \t\r\n\v\f") : '';
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $passwordRepeat = (string) ($_POST['password_repeat'] ?? '');
            $error = null;

            if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
                http_response_code(403);
                $error = self::CSRF_ERROR;
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Podaj poprawny adres e-mail.';
            } elseif (!is_string($displayNameInput) || preg_match('/\A[^\p{Cc}]{0,50}\z/u', $displayName) !== 1) {
                $error = 'Nazwa wyświetlana może mieć maksymalnie 50 znaków i musi mieścić się w jednym wierszu.';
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
                    'displayName' => $displayName,
                ]);

                return;
            }

            $users->create($email, $password, $displayName === '' ? null : $displayName);
            $_SESSION['success'] = 'Konto zostało utworzone. Możesz się zalogować.';

            header('Location: /login', true, 303);
            exit;
        }

        $this->render('register', [
            'pageTitle' => 'Rejestracja',
        ]);
    }

    public function logout(): void
    {
        if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            header('Content-Type: text/plain; charset=UTF-8');
            echo self::CSRF_ERROR;
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $cookieOptions = session_get_cookie_params();
            unset($cookieOptions['lifetime']);
            $cookieOptions['expires'] = time() - 3600;
            setcookie(session_name(), '', $cookieOptions);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        header('Location: /login', true, 303);
        exit;
    }

    private function renderLogin(string $email = '', ?string $error = null): void
    {
        $this->render('login', [
            'pageTitle' => 'Logowanie',
            'formHeading' => 'Zaloguj się do SplitBill',
            'email' => $email,
            'error' => $error,
        ]);
    }
}
