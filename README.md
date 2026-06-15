# CourseHub Portal

**Mini Course Consultation Portal** — Lab04: PHP Secure Forms, PRG, Anti-spam & Session Login Flow

A secure PHP web portal for collecting course consultation leads, built with:
- Front Controller + PSR-4 Autoloading
- Server-side validation with field-level errors and old input retention
- PRG (Post/Redirect/Get) pattern to prevent duplicate submissions
- Anti-spam: honeypot field + session-based rate limiting
- Secure session management: HttpOnly, SameSite, Secure cookie flags
- Login/logout flow with `session_regenerate_id(true)` and idle timeout

---

## Requirements

| Tool | Version |
|------|---------|
| PHP  | 8.0 or higher |
| Composer | 2.x |

---

## Installation

```bash
# 1. Clone or extract the project
cd lab04-course-portal

# 2. Install Composer autoloader
composer dump-autoload

# 3. Make the storage directory writable
chmod 755 storage/
chmod 644 storage/consultations.json

# 4. Start the PHP development server
php -S localhost:8000 -t public
```

Then open **http://localhost:8000** in your browser.

---

## Project Structure

```
lab04-course-portal/
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php          # GET /
│   │   ├── ConsultationController.php  # /consultations routes
│   │   ├── AuthController.php          # /login, /logout
│   │   └── DashboardController.php     # /dashboard, /session-demo
│   ├── Core/
│   │   ├── Router.php                  # Routes dispatch, 404/405
│   │   └── Response.php                # JSON response helper
│   └── Support/
│       └── helpers.php                 # h(), redirect(), flash_set/get, is_logged_in(), etc.
├── public/
│   ├── index.php                       # Front Controller (entry point)
│   └── assets/
│       └── style.css                   # Responsive CSS
├── storage/
│   └── consultations.json              # Lead data (no database required)
├── views/
│   ├── layout.php                      # Shared HTML layout with nav
│   ├── home.php                        # Homepage overview
│   ├── consultations/
│   │   ├── index.php                   # Lead list
│   │   └── create.php                  # Registration form
│   ├── auth/
│   │   └── login.php                   # Login form
│   ├── dashboard.php                   # Protected dashboard
│   └── errors/
│       ├── 404.php
│       └── 405.php
├── composer.json
└── README.md
```

---

## Routes

| Method | URL | Controller@Action | Description |
|--------|-----|-------------------|-------------|
| GET | `/` | HomeController@index | Overview page |
| GET | `/consultations` | ConsultationController@index | Lead list + flash |
| GET | `/consultations/create` | ConsultationController@create | Registration form |
| POST | `/consultations` | ConsultationController@store | Validate + anti-spam + save + PRG |
| GET | `/login` | AuthController@login | Login form |
| POST | `/login` | AuthController@handleLogin | Validate + verify + regenerate |
| POST | `/logout` | AuthController@logout | Clean logout |
| GET | `/dashboard` | DashboardController@index | Protected — login required |
| GET | `/session-demo` | DashboardController@sessionDemo | Session debug JSON |
| ANY | `/*` | Router | 404 Not Found |
| wrong method | any route | Router | 405 Method Not Allowed |

---

## Demo Accounts

| Email | Password | Role |
|-------|----------|------|
| `admin@coursehub.edu` | `password123` | admin |
| `staff@coursehub.edu` | `student2024` | staff |

---

## Testing with curl

### Submit a valid consultation (POST)
```bash
curl -s -X POST http://localhost:8000/consultations \
  -d "name=Test+User" \
  -d "email=test@example.com" \
  -d "phone=0901234567" \
  -d "course=web-development" \
  -d "time=evening" \
  -d "message=I+want+to+learn+PHP" \
  -d "website=" \
  -c cookie.txt -b cookie.txt \
  -L -v 2>&1 | grep -E "< HTTP|Location:"
```

### Test honeypot (bot detection)
```bash
curl -s -X POST http://localhost:8000/consultations \
  -d "name=Bot+User" \
  -d "email=bot@example.com" \
  -d "phone=0901234567" \
  -d "course=web-development" \
  -d "time=evening" \
  -d "website=http://spam.com" \
  -c cookie.txt -b cookie.txt \
  -L 2>&1 | grep -i "blocked\|bot\|suspicious"
```

### Test validation errors
```bash
# Submit with empty name and invalid email
curl -s -X POST http://localhost:8000/consultations \
  -d "name=" \
  -d "email=not-an-email" \
  -d "phone=abc" \
  -d "course=hacking" \
  -d "time=midnight" \
  -d "website=" \
  -c cookie.txt -b cookie.txt \
  -L | grep -i "error\|invalid\|required"
```

### Test login
```bash
# Correct credentials
curl -s -X POST http://localhost:8000/login \
  -d "email=admin@coursehub.edu" \
  -d "password=password123" \
  -c cookie.txt -b cookie.txt \
  -L -v 2>&1 | grep -E "< HTTP|Location:"

# Wrong password
curl -s -X POST http://localhost:8000/login \
  -d "email=admin@coursehub.edu" \
  -d "password=wrongpass" \
  -c cookie.txt -b cookie.txt \
  -L | grep -i "invalid\|error"
```

### View session JSON (must be logged in first)
```bash
curl -s http://localhost:8000/session-demo \
  -c cookie.txt -b cookie.txt
```

### Test 404 and 405
```bash
# 404 - URL does not exist
curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/nonexistent

# 405 - GET on POST-only /logout
curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/logout
```

### Logout (POST)
```bash
curl -s -X POST http://localhost:8000/logout \
  -c cookie.txt -b cookie.txt \
  -L -v 2>&1 | grep -E "< HTTP|Location:"
```

### Test dashboard protection (after logout)
```bash
curl -s -o /dev/null -w "%{http_code}" \
  http://localhost:8000/dashboard \
  -c cookie.txt -b cookie.txt
# Expected: 302 redirect to /login
```

---

## Security Features

### Input Safety
- All `$_POST` values read with `?? ''` and `trim()`
- Output always escaped with `h()` = `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`

### Server-Side Validation
| Field | Rules |
|-------|-------|
| name | required, min 2 chars, max 100 chars |
| email | required, valid email format |
| phone | required, regex `^(\+84\|0)[0-9]{9,10}$` |
| course | required, must be in allowed list |
| time | required, must be in allowed list |
| message | optional, max 500 chars |

### Anti-Spam
- **Honeypot**: hidden `website` field — if filled, request rejected
- **Rate limit**: session tracks `last_consultation_submit`; blocks resubmit within 5 seconds

### PRG Pattern
- POST `/consultations` → validates → saves → **redirects** to GET `/consultations`
- Flash messages (success/error) read once and deleted from session
- Refreshing the list page never re-submits the POST

### Session Security
```php
session_set_cookie_params([
    'lifetime' => 0,        // Browser session cookie
    'path'     => '/',
    'secure'   => $isHttps, // HTTPS only in production
    'httponly' => true,      // JS cannot read cookie
    'samesite' => 'Lax',    // CSRF mitigation
]);
```

### Login Flow
1. Validate email format + non-empty password
2. Verify with `password_verify()` against stored hash
3. Call `session_regenerate_id(true)` — prevents session fixation
4. Store `user_id`, `role`, `login_at`, `last_activity_at`, `user_agent`
5. Flash success message and redirect to dashboard

### Logout (Clean)
1. Clear `$_SESSION = []`
2. Delete session cookie via `setcookie(..., '', time() - 42000, ...)`
3. Call `session_destroy()`
4. Start fresh session for flash message only

### Idle Timeout
- Default: 900 seconds (15 minutes)
- Checked on every `require_login()` call
- On expiry: clean logout + redirect to `/login` with flash

---

## Sample Data

`storage/consultations.json` ships with 6 sample leads (no encoding issues, all English).  
The file is appended to on each valid form submission.

---

## Bonus Checklist (Extra Credit)

- [x] README with clear run instructions
- [x] Sample JSON with clean, realistic data (no encoding errors)
- [x] curl test commands documented above
- [x] Responsive CSS (mobile-first grid, nav wraps on small screens)
- [x] Consistent UI: cards, badges, color system, typography

---

## Lab04 — Test Cases Quick Reference

| Code | Test | How |
|------|------|-----|
| T01 | GET/POST flow | Open form (GET), submit (POST), check route |
| T02 | Validation empty | Submit empty form |
| T03 | Format validation | Bad email, phone, invalid course |
| T04 | Old input | Mix valid/invalid fields, check repopulation |
| T05 | PRG no duplicate | Submit valid, refresh list — count stays same |
| T06 | Flash once | Refresh list after success — no repeat |
| T07 | Honeypot | DevTools/Postman: add `website=spam` |
| T08 | Rate limit | Submit twice in < 5 seconds |
| T09 | XSS escape | Input `<script>alert(1)</script>` in message |
| T10 | Login fail | Wrong password |
| T11 | Login regenerate | Login, check `/session-demo` |
| T12 | Dashboard protect | Open `/dashboard` without login |
| T13 | Logout clean | Logout then try dashboard |
| T14 | GET /logout | `curl` GET /logout → 405 |
| T15 | Idle timeout | Lower limit to 60s, wait, access dashboard |
| T16 | 404/405 | Bad URL = 404, bad method = 405 |

---

## Bonus Features Added (Extra Credit)

### Status Tracking (pending / confirmed / done)

Each consultation lead has a `status` field. Staff/admin can update it from the `/consultations` list.

| Status | Meaning |
|--------|---------|
| `pending` | Just submitted, awaiting review |
| `confirmed` | Advisor has confirmed the appointment |
| `done` | Consultation completed |

Route: `POST /consultations/status` (requires login, in-list validated)

### Email Notification System

`app/Support/Mailer.php` sends 3 types of emails:

| Trigger | Recipients | Email Type |
|---------|-----------|-----------|
| New consultation submitted | Applicant + Admin | Confirmation + New Lead Alert |
| Status changed to `confirmed` | Applicant | Status Update |
| Status changed to `done` | Applicant | Completion Notice |

Emails are **logged to `storage/mail.log`** in this demo (no SMTP needed).
View them at `GET /mail-log` (login required) or with `cat storage/mail.log`.

To use real email, replace `file_put_contents(...)` in `Mailer::send()` with:
- `mail()` for basic SMTP relay
- PHPMailer/Symfony Mailer for SMTP with TLS/auth
- Mailgun/SendGrid HTTP API for production

### Testing Email + Status via curl

```bash
# Start fresh session
rm -f /tmp/lab04cookie.txt

# Submit consultation (triggers confirmation + admin notification emails)
curl -s -X POST http://localhost:8000/consultations \
  -d "name=curl+Test+User" \
  -d "email=curl@example.com" \
  -d "phone=0901234567" \
  -d "course=data-science" \
  -d "time=morning" \
  -d "message=Testing+full+email+flow+via+curl" \
  -d "website=" \
  -c /tmp/lab04cookie.txt -b /tmp/lab04cookie.txt -L -o /dev/null -w "HTTP %{http_code}\n"

# View the 2 emails that were sent
cat storage/mail.log

# Login as admin
curl -s -X POST http://localhost:8000/login \
  -d "email=admin@coursehub.edu" \
  -d "password=password123" \
  -c /tmp/lab04cookie.txt -b /tmp/lab04cookie.txt -L -o /dev/null -w "HTTP %{http_code}\n"

# Update lead C0001 to "confirmed" (triggers status-update email)
curl -s -X POST http://localhost:8000/consultations/status \
  -d "id=C0001" \
  -d "status=confirmed" \
  -c /tmp/lab04cookie.txt -b /tmp/lab04cookie.txt -L -o /dev/null -w "HTTP %{http_code}\n"

# View all 3 emails now in log
cat storage/mail.log
```
