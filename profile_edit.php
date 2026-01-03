<?php
require_once __DIR__ . '/init.php';

class ProfileEdit
{
    private UserRepository $repo;
    private array $user;
    private string $error = '';
    private string $success = '';

    public function __construct()
    {
        if (empty($_SESSION['username'])) {
            header('Location: login.php');
            exit;
        }

        $db = Database::getInstance();
        $this->repo = new UserRepository($db);

        $this->user = $this->repo->findByEmail($_SESSION['username'])
            ?? throw new RuntimeException('User not found');
    }

    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (($_POST['csrf_token'] ?? '') !== ($_SESSION['csrf_token'] ?? '')) {
                    throw new Exception('Invalid CSRF token');
                }

                $updates = [
                    'email' => trim($_POST['email'] ?? ''),
                    'password_enc' =>trim($_POST['password_enc'] ?? ''),
                    'firstName' => trim($_POST['firstName'] ?? ''),
                    'lastName' => trim($_POST['lastName'] ?? ''),
                    'address' => trim($_POST['address'] ?? ''),
                    'phone' => preg_replace('/\D/', '', $_POST['phone'] ?? ''),
                    'salary' => (float) ($_POST['salary'] ?? 0),
                    'ssn' => preg_replace('/\D/', '', $_POST['ssn'] ?? '')
                ];

                $rows = $this->repo->updateProfile($_SESSION['username'], $updates);

                $didChangeEmail = $updates['email'] !== $_SESSION['username'];
                $didChangePassword = !empty($updates['password_enc']) &&
                    !password_verify($updates['password_enc'], $this->user['password']);

                if ($didChangeEmail || $didChangePassword) {
                    session_unset();
                    session_destroy();
                    header('Location: login.php');
                    exit;
                }

                if ($updates['email'] !== $_SESSION['username']) {
                    $_SESSION['username'] = $updates['email'];
                }

                $this->success = "{$rows} field(s) updated";
                $this->user = $this->repo->findByEmail($_SESSION['username']);
            } catch (Exception $e) {
                $this->error = $e->getMessage();
            }
        }
    }

    public function getUser(): array
    {
        return $this->user;
    }

    public function getError(): string
    {
        return $this->error;
    }

    public function getSuccess(): string
    {
        return $this->success;
    }
}
