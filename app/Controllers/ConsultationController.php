<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Mailer;

class ConsultationController
{
    private const ALLOWED_COURSES = [
        'web-development'     => 'Web Development (PHP/Laravel)',
        'mobile-development'  => 'Mobile Development (React Native)',
        'data-science'        => 'Data Science & Machine Learning',
        'ui-ux-design'        => 'UI/UX Design',
        'digital-marketing'   => 'Digital Marketing & SEO',
        'cloud-devops'        => 'Cloud & DevOps (AWS/Docker)',
    ];

    private const ALLOWED_TIMES = [
        'morning'   => 'Morning (8:00 – 11:30)',
        'afternoon' => 'Afternoon (13:30 – 17:00)',
        'evening'   => 'Evening (18:00 – 21:00)',
    ];

    private const ALLOWED_STATUSES = ['pending', 'confirmed', 'done'];
    private const RATE_LIMIT_SECONDS = 5;

    // ── GET /consultations ─────────────────────────────────────────────────
    public function index(): void
    {
        view('consultations/index', [
            'view'    => 'consultations/index',
            'items'   => $this->loadConsultations(),
            'success' => flash_get('success'),
            'error'   => flash_get('error'),
            'courses' => self::ALLOWED_COURSES,
        ]);
    }

    // ── GET /consultations/create ──────────────────────────────────────────
    public function create(): void
    {
        view('consultations/create', [
            'view'    => 'consultations/create',
            'old'     => flash_get('old', []),
            'errors'  => flash_get('errors', []),
            'error'   => flash_get('error'),
            'courses' => self::ALLOWED_COURSES,
            'times'   => self::ALLOWED_TIMES,
        ]);
    }

    // ── POST /consultations ────────────────────────────────────────────────
    public function store(): void
    {
        $data = [
            'name'    => trim($_POST['name']    ?? ''),
            'email'   => trim($_POST['email']   ?? ''),
            'phone'   => trim($_POST['phone']   ?? ''),
            'course'  => trim($_POST['course']  ?? ''),
            'time'    => trim($_POST['time']    ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ];
        $honeypot = $_POST['website'] ?? '';

        // Anti-spam: Honeypot
        if ($honeypot !== '') {
            flash_set('error', 'Suspicious activity detected. Your request was blocked.');
            flash_set('old', $data);
            redirect('/consultations/create');
        }

        // Anti-spam: Rate limit
        $lastSubmit = $_SESSION['last_consultation_submit'] ?? 0;
        if ((time() - $lastSubmit) < self::RATE_LIMIT_SECONDS) {
            flash_set('error', 'You are submitting too fast. Please wait ' . self::RATE_LIMIT_SECONDS . ' seconds.');
            flash_set('old', $data);
            redirect('/consultations/create');
        }

        // Server-side validation
        $errors = $this->validate($data);
        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', $data);
            redirect('/consultations/create');
        }

        // Save + PRG
        $_SESSION['last_consultation_submit'] = time();
        $lead = $this->saveConsultation($data);

        // Send emails (non-blocking: failure doesn't stop the flow)
        Mailer::sendConfirmationToApplicant($lead);
        Mailer::sendNewLeadNotificationToAdmin($lead);

        flash_set('success', "Request submitted! Confirmation email sent to {$lead['email']}. Reference: {$lead['id']}.");
        redirect('/consultations');
    }

    // ── POST /consultations/{id}/status ────────────────────────────────────
    public function updateStatus(): void
    {
        require_login();

        $id     = trim($_POST['id']     ?? '');
        $status = trim($_POST['status'] ?? '');

        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            flash_set('error', 'Invalid status value.');
            redirect('/consultations');
        }

        $items   = $this->loadConsultations();
        $updated = null;

        foreach ($items as &$item) {
            if ($item['id'] === $id) {
                $item['status']     = $status;
                $item['updated_at'] = date('Y-m-d H:i:s');
                $updated = $item;
                break;
            }
        }
        unset($item);

        if ($updated === null) {
            flash_set('error', "Lead ID {$id} not found.");
            redirect('/consultations');
        }

        file_put_contents(
            $this->storageFile(),
            json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        // Send status-update email when confirmed or done
        if (in_array($status, ['confirmed', 'done'], true)) {
            Mailer::sendStatusUpdateEmail($updated);
        }

        flash_set('success', "Lead {$id} updated to \"{$status}\". Email notification sent.");
        redirect('/consultations');
    }

    // ── Private helpers ───────────────────────────────────────────────────
    private function validate(array $data): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Full name is required.';
        } elseif (mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Full name must be at least 2 characters.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Full name must not exceed 100 characters.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($data['phone'] === '') {
            $errors['phone'] = 'Phone number is required.';
        } elseif (!preg_match('/^(\+84|0)[0-9]{9,10}$/', $data['phone'])) {
            $errors['phone'] = 'Please enter a valid Vietnamese phone number (e.g. 0901234567).';
        }

        if ($data['course'] === '') {
            $errors['course'] = 'Please select a course you are interested in.';
        } elseif (!array_key_exists($data['course'], self::ALLOWED_COURSES)) {
            $errors['course'] = 'Selected course is not available.';
        }

        if ($data['time'] === '') {
            $errors['time'] = 'Please select a preferred consultation time.';
        } elseif (!array_key_exists($data['time'], self::ALLOWED_TIMES)) {
            $errors['time'] = 'Selected time slot is not valid.';
        }

        if ($data['message'] !== '' && mb_strlen($data['message']) > 500) {
            $errors['message'] = 'Message must not exceed 500 characters.';
        }

        return $errors;
    }

    private function storageFile(): string
    {
        return __DIR__ . '/../../storage/consultations.json';
    }

    private function loadConsultations(): array
    {
        $json = file_get_contents($this->storageFile());
        return json_decode($json, true) ?: [];
    }

    private function saveConsultation(array $data): array
    {
        $items = $this->loadConsultations();
        $lead  = [
            'id'         => 'C' . str_pad((string)(count($items) + 1), 4, '0', STR_PAD_LEFT),
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'course'     => $data['course'],
            'time'       => $data['time'],
            'message'    => $data['message'],
            'status'     => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $items[] = $lead;

        file_put_contents(
            $this->storageFile(),
            json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return $lead;
    }
}
