<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;

class DashboardController
{
    public function index(): void
    {
        require_login();

        $storageFile = __DIR__ . '/../../storage/consultations.json';
        $items       = json_decode(file_get_contents($storageFile), true) ?: [];

        $byStatus = ['pending' => 0, 'confirmed' => 0, 'done' => 0];
        foreach ($items as $item) {
            $s = $item['status'] ?? 'pending';
            if (isset($byStatus[$s])) $byStatus[$s]++;
        }

        view('dashboard', [
            'view'         => 'dashboard',
            'success'      => flash_get('success'),
            'total_leads'  => count($items),
            'by_status'    => $byStatus,
            'recent_leads' => array_slice(array_reverse($items), 0, 5),
        ]);
    }

    public function sessionDemo(): void
    {
        require_login();
        Response::json([
            'session_info' => [
                'user_id'          => $_SESSION['user_id']    ?? null,
                'user_name'        => $_SESSION['user_name']  ?? null,
                'user_email'       => $_SESSION['user_email'] ?? null,
                'role'             => $_SESSION['role']       ?? null,
                'login_at'         => isset($_SESSION['login_at'])
                    ? date('Y-m-d H:i:s', $_SESSION['login_at']) : null,
                'last_activity_at' => isset($_SESSION['last_activity_at'])
                    ? date('Y-m-d H:i:s', $_SESSION['last_activity_at']) : null,
                'session_name'     => session_name(),
                'session_id_length'=> strlen(session_id()),
            ],
            'cookie_flags' => [
                'HttpOnly'  => 'enabled — JS cannot read this cookie',
                'SameSite'  => 'Lax — protects against CSRF via cross-site requests',
                'Secure'    => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                    ? 'enabled (HTTPS only)' : 'disabled (HTTP environment)',
                'Lifetime'  => '0 — session cookie, expires when browser closes',
            ],
            'idle_timeout' => [
                'limit_seconds'   => 900,
                'elapsed_seconds' => time() - ($_SESSION['last_activity_at'] ?? time()),
            ],
        ]);
    }

    public function mailLog(): void
    {
        require_login();
        $logFile = __DIR__ . '/../../storage/mail.log';
        $content = file_exists($logFile) ? file_get_contents($logFile) : '(no emails sent yet)';

        view('mail-log', [
            'view'    => 'mail-log',
            'content' => $content,
        ]);
    }
}
