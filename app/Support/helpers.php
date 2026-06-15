<?php

declare(strict_types=1);

// ─── Output Escaping ────────────────────────────────────────────────────────

/**
 * Escape HTML output to prevent XSS.
 */
function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ─── Redirect ───────────────────────────────────────────────────────────────

/**
 * Redirect to a URL and exit.
 */
function redirect(string $url): never
{
    header('Location: ' . $url, true, 302);
    exit;
}

// ─── Flash Messages ─────────────────────────────────────────────────────────

/**
 * Store a flash value into session.
 */
function flash_set(string $key, mixed $value): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['_flash'][$key] = $value;
}

/**
 * Read and remove a flash value from session.
 */
function flash_get(string $key, mixed $default = null): mixed
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $value = $_SESSION['_flash'][$key] ?? $default;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

// ─── Old Input ──────────────────────────────────────────────────────────────

/**
 * Get old input value (for repopulating form fields after validation error).
 */
function old(string $key, array $old = [], string $default = ''): string
{
    return h($old[$key] ?? $default);
}

/**
 * Get errors array from flash.
 */
function errors(): array
{
    return flash_get('errors', []);
}

// ─── View Renderer ──────────────────────────────────────────────────────────

/**
 * Render a view inside the layout.
 */
function view(string $viewName, array $data = []): void
{
    extract($data);
    $viewFile = __DIR__ . '/../../views/' . $viewName . '.php';
    $contentFile = $viewFile; // used inside layout
    require __DIR__ . '/../../views/layout.php';
}

// ─── Auth Helpers ────────────────────────────────────────────────────────────

/**
 * Check if the user is logged in (session has user_id).
 */
function is_logged_in(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return isset($_SESSION['user_id']);
}

/**
 * Require login or redirect to /login with a flash message.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('error', 'You must log in to access this page.');
        redirect('/login');
    }
    // Idle timeout check (15 minutes = 900s; use 60s for demo)
    $idleLimit = 900;
    if (isset($_SESSION['last_activity_at']) && (time() - $_SESSION['last_activity_at']) > $idleLimit) {
        logout_clean();
        session_start();
        flash_set('error', 'Your session has expired. Please log in again.');
        redirect('/login');
    }
    $_SESSION['last_activity_at'] = time();
}

/**
 * Clean logout: clear session data, destroy session, clear session cookie.
 */
function logout_clean(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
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
