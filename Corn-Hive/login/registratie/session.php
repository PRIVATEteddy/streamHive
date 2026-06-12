<?php

function startUserSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function loginUser(array $user): void {
    startUserSession();

    // Makes a fresh session id after login, which is safer than reusing the old one.
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int)$user['Id'];
    $_SESSION['user_email'] = $user['Email'];
}

function currentUserId(): ?int {
    startUserSession();

    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    return (int)$_SESSION['user_id'];
}

function isLoggedIn(): bool {
    return currentUserId() !== null;
}

function requireLogin(string $loginPage): void {
    if (!isLoggedIn()) {
        header('Location: ' . $loginPage);
        exit;
    }
}

function logoutUser(): void {
    startUserSession();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

?>
