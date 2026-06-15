<div class="auth-wrap">
    <div class="auth-logo">
        <div class="logo-icon">🔐</div>
        <h1>Admin Login</h1>
        <p>CourseHub Portal Staff Access</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <span class="alert-icon">✅</span>
            <?= h($success) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <span class="alert-icon">🚫</span>
            <?= h($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="/login" novalidate>

            <div class="form-group" style="margin-bottom:1rem">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= h($old['email'] ?? '') ?>"
                    placeholder="your@email.com"
                    class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                    autocomplete="email"
                >
                <?php if (!empty($errors['email'])): ?>
                    <div class="error-text"><?= h($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group" style="margin-bottom:1rem">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    class="<?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                    autocomplete="current-password"
                >
                <?php if (!empty($errors['password'])): ?>
                    <div class="error-text"><?= h($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group" style="margin-bottom:1.25rem">
                <label class="remember-row">
                    <input type="checkbox" name="remember_me" value="1">
                    Remember me
                </label>
                <small style="color:var(--gray-400);font-size:.78rem;margin-top:.3rem">
                    ⚠️ Lab04 demo only — passwords are <strong>never</strong> stored in cookies.
                    A real implementation requires a separate secure token.
                </small>
            </div>

            <button type="submit" class="btn primary" style="width:100%;justify-content:center">
                🔑 Login
            </button>
        </form>
    </div>

    <div class="card" style="background:var(--primary-light);border:1px solid var(--primary);margin-top:1rem">
        <h2 style="color:var(--primary);font-size:1rem">Demo Accounts</h2>
        <table class="table" style="margin-top:.75rem;font-size:.85rem">
            <thead><tr><th>Email</th><th>Password</th><th>Role</th></tr></thead>
            <tbody>
                <tr>
                    <td><code>admin@coursehub.edu</code></td>
                    <td><code>password123</code></td>
                    <td><span class="badge badge-primary">admin</span></td>
                </tr>
                <tr>
                    <td><code>staff@coursehub.edu</code></td>
                    <td><code>student2024</code></td>
                    <td><span class="badge badge-success">staff</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
