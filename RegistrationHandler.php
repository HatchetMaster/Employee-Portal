<?php
require_once __DIR__ . '/init.php';


class RegistrationHandler
{
    private UserRepository $repo;
    private string $csrf;

    public function __construct()
    {
        // Pass the Database instance:
        $db = Database::getInstance();
        $this->repo = new UserRepository($db);

        $this->csrf = $_SESSION['csrf_token'] ?? '';
    }

    public function handle(): array
    {
        $message = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (($_POST['csrf_token'] ?? '') !== $this->csrf) {
                    throw new Exception('Invalid CSRF token');
                }

                $rows = $this->repo->register($_POST);
                $message = '<p class="success-message">'
                    . $rows . ' user(s) registered successfully.'
                    . '</p>';

                unset($_SESSION['csrf_token']);

            } catch (Exception $e) {
                error_log($e->getMessage());
                $error = '<p class="error-message">Oops! '
                    . htmlspecialchars($e->getMessage())
                    . '</p>';
            }
        }

        return [$message, $error];
    }

    public function getCsrfToken(): string
    {
        return $this->csrf;
    }
}
