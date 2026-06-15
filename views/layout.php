<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CourseHub Portal — Mini Course Consultation</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<nav>
    <div class="nav-inner">
        <a class="nav-brand" href="/">
            <span>🎓</span> CourseHub Portal
        </a>
        <div class="nav-links">
            <a href="/" <?= (($view ?? '') === 'home') ? 'class="active"' : '' ?>>Home</a>
            <a href="/consultations" <?= str_starts_with($view ?? '', 'consultations') ? 'class="active"' : '' ?>>Consultations</a>
            <a href="/consultations/create">Register</a>
            <?php if (is_logged_in()): ?>
                <a href="/dashboard" <?= (($view ?? '') === 'dashboard') ? 'class="active"' : '' ?>>Dashboard</a>
                <form method="POST" action="/logout" style="display:inline">
                    <button type="submit" class="nav-logout-btn">Logout</button>
                </form>
            <?php else: ?>
                <a href="/login" <?= (($view ?? '') === 'auth/login') ? 'class="active"' : '' ?>>Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main>
    <div class="wrapper">
        <?php require $contentFile; ?>
    </div>
</main>

<footer>
    <p>CourseHub Portal &copy; <?= date('Y') ?> — Lab04: PHP Secure Forms, PRG, Anti-spam &amp; Session Login Flow</p>
</footer>

</body>
</html>
