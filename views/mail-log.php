<div class="page-header">
    <div>
        <h1>📧 Email Log</h1>
        <p class="page-subtitle">All emails sent by CourseHub Portal (simulated — written to <code>storage/mail.log</code>)</p>
    </div>
    <a href="/dashboard" class="btn secondary">← Dashboard</a>
</div>

<div class="card" style="background:var(--primary-light);border:1px solid var(--primary);margin-bottom:1.5rem">
    <h2 style="color:var(--primary);font-size:1rem">📌 About Email in Lab04</h2>
    <p style="font-size:.875rem;margin-top:.5rem">
        In this demo, emails are <strong>not sent via SMTP</strong>. Instead, each email is appended to
        <code>storage/mail.log</code> so you can inspect the full content without a mail server.
        In a real project, replace <code>Mailer::send()</code> with:
    </p>
    <ul style="font-size:.875rem;margin:.5rem 0 0 1.25rem;line-height:2">
        <li><code>mail()</code> — PHP built-in, needs SMTP relay configured in php.ini</li>
        <li><strong>PHPMailer</strong> / <strong>Symfony Mailer</strong> — SMTP with auth, TLS</li>
        <li><strong>Mailgun</strong> / <strong>SendGrid</strong> — HTTP API, no server setup</li>
    </ul>
</div>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem">
        <h2>Mail Log Contents</h2>
        <span style="font-size:.8rem;color:var(--gray-400)">File: <code>storage/mail.log</code></span>
    </div>
    <?php if (trim($content) === '(no emails sent yet)' || trim($content) === ''): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <p>No emails have been sent yet.</p>
            <p style="font-size:.875rem;color:var(--gray-400);margin-top:.5rem">
                Submit a consultation form or update a lead status to trigger email notifications.
            </p>
        </div>
    <?php else: ?>
        <pre style="background:var(--gray-800);color:#d1fae5;padding:1.25rem;border-radius:var(--radius);overflow-x:auto;font-size:.8rem;line-height:1.7;white-space:pre-wrap;word-break:break-word"><?= h($content) ?></pre>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Testing via curl</h2>
    <pre style="background:var(--gray-800);color:#a3e635;padding:1.25rem;border-radius:var(--radius);font-size:.8rem;line-height:1.8;overflow-x:auto"># 1. Submit a valid consultation (triggers 2 emails: applicant + admin)
curl -s -X POST http://localhost:8000/consultations \
  -d "name=Test+User" \
  -d "email=test@example.com" \
  -d "phone=0901234567" \
  -d "course=web-development" \
  -d "time=evening" \
  -d "message=Testing+email+flow" \
  -d "website=" \
  -c /tmp/cookie.txt -b /tmp/cookie.txt -L

# 2. Check the mail log
cat storage/mail.log

# 3. Login as admin then update a lead status (triggers status email)
curl -s -X POST http://localhost:8000/login \
  -d "email=admin@coursehub.edu" \
  -d "password=password123" \
  -c /tmp/cookie.txt -b /tmp/cookie.txt -L

curl -s -X POST http://localhost:8000/consultations/status \
  -d "id=C0001" \
  -d "status=confirmed" \
  -c /tmp/cookie.txt -b /tmp/cookie.txt -L

# Check email log again — should show status-update email
cat storage/mail.log</pre>
</div>
