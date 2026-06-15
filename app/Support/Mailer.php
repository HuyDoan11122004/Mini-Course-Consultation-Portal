<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Simple Mailer — Lab04 demo.
 *
 * In a real project, swap send() body for:
 *   - PHP mail() — needs an SMTP relay configured
 *   - PHPMailer / Symfony Mailer for SMTP with auth
 *   - Mailgun / SendGrid HTTP API
 *
 * Here we write to storage/mail.log so the flow is fully testable
 * without an actual mail server — great for curl/Postman demos.
 */
class Mailer
{
    private static string $logFile = __DIR__ . '/../../storage/mail.log';

    // ── Public API ────────────────────────────────────────────────────────

    /**
     * Send confirmation email to the registrant.
     */
    public static function sendConfirmationToApplicant(array $lead): bool
    {
        $courseLabels = [
            'web-development'    => 'Web Development (PHP/Laravel)',
            'mobile-development' => 'Mobile Development (React Native)',
            'data-science'       => 'Data Science & Machine Learning',
            'ui-ux-design'       => 'UI/UX Design',
            'digital-marketing'  => 'Digital Marketing & SEO',
            'cloud-devops'       => 'Cloud & DevOps (AWS/Docker)',
        ];
        $timeLabels = [
            'morning'   => 'Morning (8:00 – 11:30)',
            'afternoon' => 'Afternoon (13:30 – 17:00)',
            'evening'   => 'Evening (18:00 – 21:00)',
        ];

        $courseName = $courseLabels[$lead['course']] ?? $lead['course'];
        $timeName   = $timeLabels[$lead['time']]   ?? $lead['time'];

        $subject = "[CourseHub] Consultation Request Received — {$lead['id']}";
        $body    = <<<TEXT
Dear {$lead['name']},

Thank you for your consultation request! We have received your details and
our team will contact you within 24 hours.

── Your Request Summary ─────────────────────────────────
  Reference ID   : {$lead['id']}
  Course         : {$courseName}
  Preferred Time : {$timeName}
  Submitted At   : {$lead['created_at']}
─────────────────────────────────────────────────────────

If you have any questions, reply to this email or call us at 1800-COURSE.

Best regards,
CourseHub Admissions Team
https://coursehub.edu
TEXT;

        return self::send(
            to:      $lead['email'],
            toName:  $lead['name'],
            subject: $subject,
            body:    $body
        );
    }

    /**
     * Notify admin/staff that a new lead has arrived.
     */
    public static function sendNewLeadNotificationToAdmin(array $lead): bool
    {
        $subject = "[CourseHub Admin] New Lead: {$lead['id']} — {$lead['name']}";
        $body    = <<<TEXT
A new consultation request has been submitted.

  ID      : {$lead['id']}
  Name    : {$lead['name']}
  Email   : {$lead['email']}
  Phone   : {$lead['phone']}
  Course  : {$lead['course']}
  Time    : {$lead['time']}
  Message : {$lead['message']}
  At      : {$lead['created_at']}

Login to the portal to manage this lead:
  http://localhost:8000/dashboard

TEXT;

        return self::send(
            to:      'admin@coursehub.edu',
            toName:  'CourseHub Admin',
            subject: $subject,
            body:    $body
        );
    }

    /**
     * Notify registrant when their status changes (confirmed / done).
     */
    public static function sendStatusUpdateEmail(array $lead): bool
    {
        $statusMessages = [
            'confirmed' => 'Your consultation has been CONFIRMED. Our advisor will reach out shortly.',
            'done'      => 'Your consultation is marked as COMPLETED. Thank you for choosing CourseHub!',
            'pending'   => 'Your request is back to PENDING review. We will update you soon.',
        ];

        $message = $statusMessages[$lead['status']] ?? 'Your consultation status has been updated.';
        $subject = "[CourseHub] Status Update for {$lead['id']}: " . strtoupper($lead['status']);
        $body    = <<<TEXT
Dear {$lead['name']},

Your consultation request ({$lead['id']}) has been updated.

  New Status : {$lead['status']}
  {$message}

  Updated At : {$lead['updated_at']}

If you have questions, reply to this email or call 1800-COURSE.

Best regards,
CourseHub Admissions Team
TEXT;

        return self::send(
            to:      $lead['email'],
            toName:  $lead['name'],
            subject: $subject,
            body:    $body
        );
    }

    // ── Core send (logs to file in demo; swap for real mailer) ────────────

    private static function send(
        string $to,
        string $toName,
        string $subject,
        string $body
    ): bool {
        $entry = implode("\n", [
            str_repeat('─', 70),
            'SENT AT   : ' . date('Y-m-d H:i:s'),
            'TO        : ' . $toName . ' <' . $to . '>',
            'FROM      : CourseHub Portal <noreply@coursehub.edu>',
            'SUBJECT   : ' . $subject,
            'BODY:',
            $body,
            '',
        ]);

        // Write to mail.log
        $result = file_put_contents(self::$logFile, $entry, FILE_APPEND | LOCK_EX);

        // In a real project, replace the above with:
        //
        // $headers  = "From: noreply@coursehub.edu\r\n";
        // $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        // return mail($to, $subject, $body, $headers);
        //
        // Or with PHPMailer:
        // $mail = new PHPMailer(true);
        // $mail->isSMTP(); $mail->Host = 'smtp.gmail.com'; ...

        return $result !== false;
    }
}
