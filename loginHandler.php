<?php
require_once __DIR__ . '/init.php';

class LoginHandler
{
    private UserRepository $repo;
    private string $csrf;
    private ?string $redirect = null;
    private string $successMsg = '';
    private string $errorMsg = '';

    public function __construct()
    {
        // Pass the Database instance:
        $db = Database::getInstance();
        $this->repo = new UserRepository($db);

        $this->csrf = $_SESSION['csrf_token'] ?? '';
    }

        public function handle(): array
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {

                if (($_POST['csrf_token'] ?? '') !== $this->csrf) {
                    throw new Exception('Invalid CSRF token');
                }

                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                if ($email === '' || $password === '') {
                    throw new Exception('Email and password are required');
                }

                $user = $this->repo->findByEmail($email);
                if (!$user) {
                    throw new Exception('No account found for that email');
                }
                if (!password_verify($password, $user['password'])) {
                    throw new Exception('Incorrect password');
                }

                $_SESSION['username'] = $email;
                $_SESSION['role']     = $user['role'];
                unset($_SESSION['csrf_token']);
                $this->successMsg = '<div class="text-success text-center mb-3">'
                    . 'Login successful!'
                    . '</div>';
                $this->redirect = 'profile.php';

            } catch (Exception $e) {
                error_log($e->getMessage());
                $this->errorMsg = '<div class="text-danger text-center mb-3">'
                    . htmlspecialchars($e->getMessage())
                    . '</div>';
            }
        }

        return [$this->redirect, $this->successMsg, $this->errorMsg];
    }

    public function getCsrfToken(): string
    {
        return $this->csrf;
    }
}
