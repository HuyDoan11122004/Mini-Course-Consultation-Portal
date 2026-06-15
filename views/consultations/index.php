<div class="page-header">
    <div>
        <h1>📋 Consultation Leads</h1>
        <p class="page-subtitle">All submitted course consultation requests</p>
    </div>
    <a href="/consultations/create" class="btn primary">+ New Request</a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><span class="alert-icon">✅</span><?= h($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-error"><span class="alert-icon">🚫</span><?= h($error) ?></div>
<?php endif; ?>

<!-- Stats -->
<?php
$all      = $items;
$pending  = array_filter($all, fn($i) => ($i['status'] ?? 'pending') === 'pending');
$confirmed= array_filter($all, fn($i) => ($i['status'] ?? '') === 'confirmed');
$done     = array_filter($all, fn($i) => ($i['status'] ?? '') === 'done');
$today    = array_filter($all, fn($i) => date('Y-m-d', strtotime($i['created_at'])) === date('Y-m-d'));
?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value"><?= count($all) ?></div>
        <div class="stat-label">Total Leads</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:var(--warning)"><?= count($pending) ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:var(--primary)"><?= count($confirmed) ?></div>
        <div class="stat-label">Confirmed</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:var(--success)"><?= count($done) ?></div>
        <div class="stat-label">Done</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= count($today) ?></div>
        <div class="stat-label">Today</div>
    </div>
</div>

<?php if (empty($items)): ?>
<div class="card">
    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>No consultation requests yet</h3>
        <p style="margin:.5rem 0 1.25rem">Be the first to register!</p>
        <a href="/consultations/create" class="btn primary">Register Now</a>
    </div>
</div>
<?php else: ?>

<!-- Status filter tabs -->
<div class="filter-tabs" style="display:flex;gap:.5rem;margin-bottom:1rem;flex-wrap:wrap">
    <button class="tab-btn active" onclick="filterTable('all')">All (<?= count($all) ?>)</button>
    <button class="tab-btn" onclick="filterTable('pending')">⏳ Pending (<?= count($pending) ?>)</button>
    <button class="tab-btn" onclick="filterTable('confirmed')">📅 Confirmed (<?= count($confirmed) ?>)</button>
    <button class="tab-btn" onclick="filterTable('done')">✅ Done (<?= count($done) ?>)</button>
</div>

<div class="table-wrap">
    <table class="table" id="leadsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Time</th>
                <th>Status</th>
                <?php if (is_logged_in()): ?><th>Actions</th><?php endif; ?>
                <th>Submitted</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $courseShort = [
            'web-development'    => 'Web Dev',
            'mobile-development' => 'Mobile Dev',
            'data-science'       => 'Data Science',
            'ui-ux-design'       => 'UI/UX',
            'digital-marketing'  => 'Marketing',
            'cloud-devops'       => 'Cloud/DevOps',
        ];
        $statusBadge = [
            'pending'   => 'badge-warning',
            'confirmed' => 'badge-primary',
            'done'      => 'badge-success',
        ];
        $statusIcon = ['pending' => '⏳', 'confirmed' => '📅', 'done' => '✅'];
        foreach (array_reverse($items) as $item):
            $s = $item['status'] ?? 'pending';
        ?>
            <tr data-status="<?= h($s) ?>">
                <td><span class="badge badge-primary"><?= h($item['id']) ?></span></td>
                <td><?= h($item['name']) ?></td>
                <td><?= h($item['email']) ?></td>
                <td><?= h($item['phone']) ?></td>
                <td><?= h($courseShort[$item['course']] ?? $item['course']) ?></td>
                <td><?= h(ucfirst($item['time'] ?? '')) ?></td>
                <td>
                    <span class="badge <?= $statusBadge[$s] ?? 'badge-primary' ?>">
                        <?= ($statusIcon[$s] ?? '') . ' ' . h(ucfirst($s)) ?>
                    </span>
                </td>
                <?php if (is_logged_in()): ?>
                <td>
                    <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                        <?php foreach (['pending','confirmed','done'] as $st): if ($st === $s) continue; ?>
                        <form method="POST" action="/consultations/status" style="display:inline">
                            <input type="hidden" name="id" value="<?= h($item['id']) ?>">
                            <input type="hidden" name="status" value="<?= h($st) ?>">
                            <button type="submit" class="btn sm secondary" title="Mark as <?= h($st) ?>">
                                <?= ($statusIcon[$st] ?? '') . ' ' . ucfirst($st) ?>
                            </button>
                        </form>
                        <?php endforeach; ?>
                    </div>
                </td>
                <?php endif; ?>
                <td style="font-size:.78rem;color:var(--gray-400)"><?= h($item['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (is_logged_in()): ?>
<p style="margin-top:.75rem;font-size:.8rem;color:var(--gray-400)">
    🔐 Logged in as <strong><?= h($_SESSION['user_name'] ?? '') ?></strong> — you can update lead statuses.
    Status changes trigger email notifications. <a href="/mail-log">View mail log →</a>
</p>
<?php else: ?>
<p style="margin-top:.75rem;font-size:.8rem;color:var(--gray-400)">
    <a href="/login">Log in</a> to manage lead statuses and see action buttons.
</p>
<?php endif; ?>

<?php endif; ?>

<style>
.filter-tabs .tab-btn {
    padding:.4rem .9rem;border:1.5px solid var(--gray-200);background:var(--white);
    border-radius:999px;cursor:pointer;font-size:.85rem;transition:all .2s;
}
.filter-tabs .tab-btn.active,
.filter-tabs .tab-btn:hover { background:var(--primary);color:var(--white);border-color:var(--primary); }
</style>
<script>
function filterTable(status) {
    document.querySelectorAll('#leadsTable tbody tr').forEach(row => {
        row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
    });
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}
</script>
