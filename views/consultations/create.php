<div class="page-header">
    <div>
        <h1>📝 Course Consultation Request</h1>
        <p class="page-subtitle">Fill in your details and we'll contact you within 24 hours.</p>
    </div>
    <a href="/consultations" class="btn secondary">← Back to List</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <span class="alert-icon">🚫</span>
        <?= h($error) ?>
    </div>
<?php endif; ?>

<div class="card">
    <form method="POST" action="/consultations" novalidate>

        <!-- ── Honeypot (hidden from real users) ─────────────────────────── -->
        <div class="honeypot-field" aria-hidden="true">
            <label for="website">Leave this field empty</label>
            <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-grid">

            <!-- Full Name -->
            <div class="form-group">
                <label for="name">Full Name <span class="req">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= h($old['name'] ?? '') ?>"
                    placeholder="e.g. Nguyen Van An"
                    class="<?= !empty($errors['name']) ? 'is-invalid' : '' ?>"
                    maxlength="100"
                >
                <?php if (!empty($errors['name'])): ?>
                    <div class="error-text"><?= h($errors['name']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email Address <span class="req">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= h($old['email'] ?? '') ?>"
                    placeholder="e.g. van.an@email.com"
                    class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                >
                <?php if (!empty($errors['email'])): ?>
                    <div class="error-text"><?= h($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label for="phone">Phone Number <span class="req">*</span></label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="<?= h($old['phone'] ?? '') ?>"
                    placeholder="e.g. 0901234567"
                    class="<?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                >
                <?php if (!empty($errors['phone'])): ?>
                    <div class="error-text"><?= h($errors['phone']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Course -->
            <div class="form-group">
                <label for="course">Interested Course <span class="req">*</span></label>
                <select
                    id="course"
                    name="course"
                    class="<?= !empty($errors['course']) ? 'is-invalid' : '' ?>"
                >
                    <option value="">— Select a course —</option>
                    <?php foreach ($courses as $key => $label): ?>
                        <option value="<?= h($key) ?>" <?= ($old['course'] ?? '') === $key ? 'selected' : '' ?>>
                            <?= h($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['course'])): ?>
                    <div class="error-text"><?= h($errors['course']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Preferred Time -->
            <div class="form-group">
                <label for="time">Preferred Consultation Time <span class="req">*</span></label>
                <select
                    id="time"
                    name="time"
                    class="<?= !empty($errors['time']) ? 'is-invalid' : '' ?>"
                >
                    <option value="">— Select a time —</option>
                    <?php foreach ($times as $key => $label): ?>
                        <option value="<?= h($key) ?>" <?= ($old['time'] ?? '') === $key ? 'selected' : '' ?>>
                            <?= h($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['time'])): ?>
                    <div class="error-text"><?= h($errors['time']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Message -->
            <div class="form-group full">
                <label for="message">Your Questions / Notes <span style="color:var(--gray-400);font-weight:400">(optional, max 500 chars)</span></label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Tell us about your goals, background, or any questions you have..."
                    class="<?= !empty($errors['message']) ? 'is-invalid' : '' ?>"
                    maxlength="500"
                    oninput="updateCount(this)"
                ><?= h($old['message'] ?? '') ?></textarea>
                <?php if (!empty($errors['message'])): ?>
                    <div class="error-text"><?= h($errors['message']) ?></div>
                <?php endif; ?>
                <div class="char-count" id="charCount">0 / 500 characters</div>
            </div>

        </div><!-- /.form-grid -->

        <hr class="divider">

        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;">
            <p style="font-size:.8rem;color:var(--gray-400);">
                <span style="color:var(--error)">*</span> Required fields &nbsp;|&nbsp;
                All data is handled securely. We do not share your information.
            </p>
            <button type="submit" class="btn primary">
                🚀 Submit Consultation Request
            </button>
        </div>

    </form>
</div>

<div class="card" style="background:var(--primary-light);border:1px solid var(--primary);">
    <h2 style="color:var(--primary)">🔍 Security Features Active</h2>
    <div class="feature-grid" style="margin-top:1rem">
        <div style="font-size:.875rem">
            <strong>🤖 Honeypot</strong><br>
            Hidden <code>website</code> field — if filled, request is blocked as bot behavior.
        </div>
        <div style="font-size:.875rem">
            <strong>⏱ Rate Limit</strong><br>
            Cannot submit again within 5 seconds. Tracked per session.
        </div>
        <div style="font-size:.875rem">
            <strong>🛡 Server Validation</strong><br>
            Client-side HTML <code>required</code> is bypassed-able; server always re-validates.
        </div>
        <div style="font-size:.875rem">
            <strong>🔄 PRG Pattern</strong><br>
            POST redirects to GET after success — refresh won't duplicate your submission.
        </div>
    </div>
</div>

<script>
function updateCount(el) {
    document.getElementById('charCount').textContent = el.value.length + ' / 500 characters';
}
// Initialize on page load (for old input repopulation)
document.addEventListener('DOMContentLoaded', () => {
    const ta = document.getElementById('message');
    if (ta) updateCount(ta);
});
</script>
