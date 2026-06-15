<?php

declare(strict_types=1);

namespace App\Controllers;

class AuthController
{
    /**
     * Demo users — in production, load from database.
     * Password: "password123" for admin, "student2024" for staff.
     */
    private array $users = [
        'admin@coursehub.edu' => [
            'id'            => 1,
            'name'          => 'Admin User',
            'role'          => 'admin',
            'password_hash' => '', // set in constructor
        ],
        'staff@coursehub.edu' => [
            'id'            => 2,
            'name'          => 'Course Advisor',
            'role'          => 'staff',
            'password_hash' => '', // set in constructor
        ],
    ];

    public function __construct()
    {
        $this->users['admin@coursehub.edu']['password_hash'] = password_hash('password123', PASSWORD_DEFAULT);
        $this->users['staff@coursehub.edu']['password_hash']  = password_hash('student2024', PASSWORD_DEFAULT);
    }

    // ── GET /login ─────────────────────────────────────────────────────────

    public function login(): void
    {
        if (is_logged_in()) {
            redirect('/dashboard');
        }

        view('auth/login', [
            'view'    => 'auth/login',
            'old'     => flash_get('old', []),
            'errors'  => flash_get('errors', []),
            'success' => flash_get('success'),
            'error'   => flash_get('error'),
        ]);
    }

    // ── POST /login ────────────────────────────────────────────────────────

    public function handleLogin(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';

        $errors = [];

        // Validate input
        if ($email === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        // Verify credentials
        $user = $this->users[$email] ?? null;
        if (empty($errors) && (!$user || !password_verify($password, $user['password_hash']))) {
            $errors['password'] = 'Invalid email or password. Please try again.';
        }

        // If errors — flash and redirect back
        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', ['email' => $email]);
            redirect('/login');
        }

        // ── Login success ──────────────────────────────────────────────────
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        $_SESSION['user_id']          = $user['id'];
        $_SESSION['user_name']        = $user['name'];
        $_SESSION['user_email']       = $email;
        $_SESSION['role']             = $user['role'];
        $_SESSION['login_at']         = time();
        $_SESSION['last_activity_at'] = time();
        $_SESSION['user_agent']       = $_SERVER['HTTP_USER_AGENT'] ?? '';

        flash_set('success', 'Welcome back, ' . $user['name'] . '! Session ID has been regenerated for security.');
        redirect('/dashboard');
    }

    // ── POST /logout ───────────────────────────────────────────────────────

    public function logout(): void
    {
        logout_clean();

        // Start a fresh session only to carry the flash message
        session_start();
        flash_set('success', 'You have been logged out successfully. Your session has been cleared.');
        redirect('/login');
    }
}
