<div class="hero">
    <h1>🎓 Mini Course Consultation Portal</h1>
    <p>A secure web portal for registering course consultation requests — built with PHP, PRG pattern, anti-spam protection, and session management.</p>
    <div class="hero-actions">
        <a href="/consultations/create" class="btn outline">📝 Register Consultation</a>
        <a href="/consultations" class="btn secondary">📋 View All Leads</a>
        <a href="/login" class="btn outline">🔐 Admin Login</a>
    </div>
</div>

<div class="feature-grid">
    <div class="feature-card">
        <div class="icon">🔒</div>
        <h3>Secure Form Input</h3>
        <p>All data read via <code>$_POST</code> with <code>trim()</code>. Output escaped with <code>h()</code>/<code>htmlspecialchars()</code> to prevent XSS.</p>
    </div>
    <div class="feature-card">
        <div class="icon">✅</div>
        <h3>Server-Side Validation</h3>
        <p>Required fields, email format, phone pattern (Vietnamese), length limits, and in-list validation for course and time slot.</p>
    </div>
    <div class="feature-card">
        <div class="icon">🔄</div>
        <h3>PRG Pattern</h3>
        <p>Post/Redirect/Get prevents duplicate submissions on browser refresh. Flash messages appear exactly once after redirect.</p>
    </div>
    <div class="feature-card">
        <div class="icon">🤖</div>
        <h3>Anti-Spam Protection</h3>
        <p>Honeypot hidden field traps bots. Rate limiting (session-based) blocks submissions made within 5 seconds of each other.</p>
    </div>
    <div class="feature-card">
        <div class="icon">🍪</div>
        <h3>Secure Session Cookies</h3>
        <p>Session configured with <code>HttpOnly</code>, <code>SameSite=Lax</code>, and <code>Secure</code> flags. Session name: <code>COURSEHUB_SESSID</code>.</p>
    </div>
    <div class="feature-card">
        <div class="icon">🔑</div>
        <h3>Login / Session Flow</h3>
        <p><code>session_regenerate_id(true)</code> after login. Idle timeout at 15 min. Clean logout clears all session data and cookie.</p>
    </div>
</div>

<div class="card">
    <h2>📌 Available Routes</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Method</th>
                    <th>URL</th>
                    <th>Controller@Action</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><span class="badge badge-success">GET</span></td><td><code>/</code></td><td>HomeController@index</td><td>This overview page</td></tr>
                <tr><td><span class="badge badge-success">GET</span></td><td><code>/consultations</code></td><td>ConsultationController@index</td><td>List all consultation leads</td></tr>
                <tr><td><span class="badge badge-success">GET</span></td><td><code>/consultations/create</code></td><td>ConsultationController@create</td><td>Registration form</td></tr>
                <tr><td><span class="badge badge-warning">POST</span></td><td><code>/consultations</code></td><td>ConsultationController@store</td><td>Validate + anti-spam + save JSON + PRG redirect</td></tr>
                <tr><td><span class="badge badge-success">GET</span></td><td><code>/login</code></td><td>AuthController@login</td><td>Login form</td></tr>
                <tr><td><span class="badge badge-warning">POST</span></td><td><code>/login</code></td><td>AuthController@handleLogin</td><td>Validate + verify + regenerate + redirect</td></tr>
                <tr><td><span class="badge badge-warning">POST</span></td><td><code>/logout</code></td><td>AuthController@logout</td><td>Clean logout + redirect</td></tr>
                <tr><td><span class="badge badge-success">GET</span></td><td><code>/dashboard</code></td><td>DashboardController@index</td><td>Protected — logged-in users only</td></tr>
                <tr><td><span class="badge badge-success">GET</span></td><td><code>/session-demo</code></td><td>DashboardController@sessionDemo</td><td>Session debug info (JSON)</td></tr>
            </tbody>
        </table>
    </div>
    <p style="margin-top:1rem;font-size:.85rem;color:var(--gray-400);">
        ⚠️ Any unknown URL returns <strong>404 Not Found</strong>. Correct URL with wrong HTTP method returns <strong>405 Method Not Allowed</strong>.
    </p>
</div>

<div class="card">
    <h2>👤 Demo Credentials</h2>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Email</th><th>Password</th><th>Role</th></tr></thead>
            <tbody>
                <tr><td><code>admin@coursehub.edu</code></td><td><code>password123</code></td><td><span class="badge badge-primary">admin</span></td></tr>
                <tr><td><code>staff@coursehub.edu</code></td><td><code>student2024</code></td><td><span class="badge badge-success">staff</span></td></tr>
            </tbody>
        </table>
    </div>
</div>
