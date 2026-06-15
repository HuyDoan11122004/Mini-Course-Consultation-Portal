<div class="page-header">
    <div>
        <h1>📊 Dashboard</h1>
        <p class="page-subtitle">Welcome back, <strong><?= h($_SESSION['user_name'] ?? '') ?></strong>
            <span class="badge badge-primary" style="margin-left:.5rem"><?= h($_SESSION['role'] ?? '') ?></span>
        </p>
    </div>
    <div style="display:flex;gap:.5rem">
        <a href="/mail-log" class="btn secondary">📧 Mail Log</a>
        <a href="/session-demo" class="btn secondary" target="_blank">🔍 Session JSON</a>
    </div>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><span class="alert-icon">✅</span><?= h($success) ?></div>
<?php endif; ?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value"><?= $total_leads ?></div>
        <div class="stat-label">Total Leads</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:var(--warning)"><?= $by_status['pending'] ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:var(--primary)"><?= $by_status['confirmed'] ?></div>
        <div class="stat-label">Confirmed</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:var(--success)"><?= $by_status['done'] ?></div>
        <div class="stat-label">Done</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= date('H:i', $_SESSION['login_at'] ?? time()) ?></div>
        <div class="stat-label">Login Time</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem">

    <!-- Session info -->
    <div class="card">
        <h2>🔐 Session Info</h2>
        <div class="session-info" style="margin-top:1rem">
            <div class="session-row"><span class="session-key">user_id</span><span class="session-val"><?= h($_SESSION['user_id'] ?? '') ?></span></div>
            <div class="session-row"><span class="session-key">user_name</span><span class="session-val"><?= h($_SESSION['user_name'] ?? '') ?></span></div>
            <div class="session-row"><span class="session-key">role</span><span class="session-val"><?= h($_SESSION['role'] ?? '') ?></span></div>
            <div class="session-row"><span class="session-key">login_at</span><span class="session-val"><?= h(date('Y-m-d H:i:s', $_SESSION['login_at'] ?? time())) ?></span></div>
            <div class="session-row"><span class="session-key">last_activity</span><span class="session-val"><?= h(date('Y-m-d H:i:s', $_SESSION['last_activity_at'] ?? time())) ?></span></div>
            <div class="session-row"><span class="session-key">session_name</span><span class="session-val"><?= h(session_name()) ?></span></div>
            <div class="session-row"><span class="session-key">idle_timeout</span><span class="session-val">900s (15 min)</span></div>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="card">
        <h2>⚡ Quick Actions</h2>
        <div style="display:flex;flex-direction:column;gap:.75rem;margin-top:1rem">
            <a href="/consultations" class="btn secondary">📋 Manage All Leads</a>
            <a href="/consultations/create" class="btn secondary">📝 New Consultation</a>
            <a href="/mail-log" class="btn secondary">📧 View Email Log</a>
            <a href="/session-demo" class="btn secondary" target="_blank">🔍 Session Debug JSON</a>
        </div>
    </div>

</div>

<!-- Recent leads -->
<div class="card">
    <div class="page-header" style="margin-bottom:1rem">
        <h2>📋 Recent Leads</h2>
        <a href="/consultations" class="btn secondary btn sm">View All →</a>
    </div>
    <?php
    $statusBadge = ['pending'=>'badge-warning','confirmed'=>'badge-primary','done'=>'badge-success'];
    $statusIcon  = ['pending'=>'⏳','confirmed'=>'📅','done'=>'✅'];
    ?>
    <?php if (empty($recent_leads)): ?>
        <div class="empty-state" style="padding:1.5rem">
            <div class="empty-icon">📭</div>
            <p>No leads yet. <a href="/consultations/create">Submit the first one!</a></p>
        </div>
    <?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>ID</th><th>Name</th><th>Course</th><th>Status</th><th>Submitted</th></tr></thead>
            <tbody>
            <?php foreach ($recent_leads as $lead):
                $s = $lead['status'] ?? 'pending'; ?>
                <tr>
                    <td><span class="badge badge-primary"><?= h($lead['id']) ?></span></td>
                    <td><?= h($lead['name']) ?></td>
                    <td><?= h($lead['course']) ?></td>
                    <td><span class="badge <?= $statusBadge[$s] ?? 'badge-primary' ?>"><?= ($statusIcon[$s] ?? '') . ' ' . h(ucfirst($s)) ?></span></td>
                    <td style="font-size:.78rem;color:var(--gray-400)"><?= h($lead['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<div class="card" style="background:var(--warning-bg);border:1px solid #fcd34d">
    <h2 style="color:var(--warning)">🔒 Security Notes</h2>
    <ul style="margin-top:.75rem;padding-left:1.25rem;font-size:.875rem;line-height:2">
        <li><code>session_regenerate_id(true)</code> called after login — prevents session fixation.</li>
        <li>Cookie: <code>HttpOnly</code> + <code>SameSite=Lax</code> + <code>Secure</code> on HTTPS.</li>
        <li>Idle timeout: 900 seconds. Clean logout via <code>POST /logout</code>.</li>
        <li>Status updates send email notifications via <code>Mailer</code> class (logged to <code>storage/mail.log</code>).</li>
    </ul>
</div>

@media (max-width:640px) { div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns:1fr !important; } }
