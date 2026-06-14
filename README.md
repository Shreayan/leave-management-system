# Leave Management System

A leave management web app built with **Laravel 12 + MySQL**. Employees submit leave requests and track their balances; a manager approves/rejects requests and manages employees. Balances are **ledger-based** — every allocation and deduction is a row in `leave_transactions`, and an employee's balance is always derived by summing the ledger, never stored.

It ships with both a **web UI** (Blade, no build step required) and a **JSON REST API** (Sanctum token auth).

---

## 1. What you need installed

| Requirement | Version | Check with |
|---|---|---|
| PHP | 8.2+ | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL | 8.x (5.7+ works) | `mysql --version` |

> **Tip (Windows):** [XAMPP](https://www.apachefriends.org/) gives you PHP + MySQL in one install. Make sure the **MySQL** service is running before continuing. PHP needs the `pdo_mysql` extension enabled (it is by default in XAMPP).

---

## 2. Setup (5 steps)

Open a terminal **inside the project folder** (the one containing `artisan`) and run:

### Step 1 — Install PHP dependencies

```bash
composer install
```

*(If the zip already contains a `vendor/` folder, you can skip this.)*

### Step 2 — Create your environment file

```bash
# Windows (PowerShell / CMD)
copy .env.example .env

# macOS / Linux
cp .env.example .env
```

Then generate the app key:

```bash
php artisan key:generate
```

### Step 3 — Point it at your MySQL

Open `.env` and check the database block. The defaults assume a local MySQL with user `root` and **no password** (standard XAMPP setup):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=leave_management_system
DB_USERNAME=root
DB_PASSWORD=
```

If your MySQL has a password or a different user, change `DB_USERNAME` / `DB_PASSWORD` here.

### Step 4 — Create the database, then build & seed it

Create an empty database named `leave_management_system` (via phpMyAdmin, or):

```bash
mysql -u root -e "CREATE DATABASE leave_management_system"
```

Then let Laravel create all tables and fill them with demo data:

```bash
php artisan migrate:fresh --seed
```

### Step 5 — Run it

```bash
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser — you'll land on the login page.

---

## 3. Demo accounts

All seeded accounts use the password **`password`** and are forced to choose a new password on first login (that's a feature, not a bug — new accounts always start with a temporary password).

| Role | Email | Notes |
|---|---|---|
| **Manager** | `admin@admin.com` | Dashboard stats, approve/reject, add employees, company-wide history |
| Employee | `diya.kapoor@company.test` | Has a pending request waiting for the manager |
| Employee | `rohan.verma@company.test` | Has a pending request waiting for the manager |
| Employee | `sneha.iyer@company.test` | Has an approved request — 5 days already deducted |
| Employee | `kabir.nair@company.test` | Has a rejected request with a manager comment |
| Employee | `ananya.reddy@company.test` | Fresh account, no requests yet |

**Seeded data:** 4 departments, 3 leave types (Annual 20 days, Sick 10, Unpaid 15), 6 employees with full opening balances, and 4 historical leave requests so every screen has something to show.

> Need a clean slate at any point? Re-run `php artisan migrate:fresh --seed` — it wipes and rebuilds everything.

---

## 4. A quick tour (suggested demo flow)

1. **Log in as the manager** (`admin@admin.com` / `password`) → you're forced to set a new password → you land on the manager dashboard with live stats.
2. Open **Pending Requests** → approve one (confirm dialog), reject the other (a comment is required — the form appears inline).
3. Open **Employees → Add Employee** → create someone. A **temporary password is shown exactly once** in an amber alert — copy it before navigating away; it is never shown or stored again.
4. **Log out**, log in as that new employee with the temp password → forced password change → employee dashboard with balance cards.
5. **Submit a leave request** — working days are computed automatically (weekends excluded), and the app blocks overlapping dates, past dates, and requests exceeding the available balance. Note that *pending* requests already lock balance.
6. Cancel it from **My History** if you like — only pending requests can be cancelled.

There's also a **light/dark theme toggle** in the top bar.

---

## 5. The REST API (optional)

The same business logic is exposed at `/api/*` with Bearer-token auth. Quick taste:

```bash
# 1. Log in — returns a token
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@admin.com","password":"password"}'

# 2. Use the token
curl http://127.0.0.1:8000/api/dashboard \
  -H "Authorization: Bearer <token-from-step-1>"
```

Routes overview (`php artisan route:list` shows everything):

| Area | Endpoints |
|---|---|
| Auth | `POST /api/auth/login`, `POST /api/auth/logout`, `POST /api/auth/change-password` |
| Leave (employee) | `POST /api/leave-requests`, `GET /api/leave-requests/mine`, `GET /api/leave-requests/balances`, `POST /api/leave-requests/{id}/cancel` |
| Leave (manager) | `GET /api/leave-requests/pending`, `POST /api/leave-requests/{id}/approve`, `POST /api/leave-requests/{id}/reject` |
| Employees (manager) | `POST /api/employees`, `GET /api/employees`, `GET /api/employees/{id}`, `POST /api/employees/{id}/deactivate`, `POST /api/employees/{id}/reset-password` |
| Dashboard (manager) | `GET /api/dashboard` |

All errors come back in one uniform envelope:

```json
{ "error": { "code": "INSUFFICIENT_BALANCE", "message": "..." } }
```

Until a user changes their temporary password, every endpoint except login/logout/change-password returns `403 PASSWORD_CHANGE_REQUIRED`.

---

## 6. Project layout (where to look)

```
app/
├── Exceptions/BusinessException.php   # one exception type for every business-rule violation
├── Http/
│   ├── Controllers/                   # thin API controllers + WebController (Blade UI)
│   ├── Middleware/                    # token/role/password gates (API) + session gates (web)
│   └── Requests/                      # form validation with JSON error responses
├── Models/                            # Employee, User, LeaveRequest, LeaveTransaction, ...
├── Services/                          # ALL business logic lives here
│   ├── AuthService.php
│   ├── EmployeeService.php
│   ├── LeaveRequestService.php        # submit / approve / reject / cancel / balances
│   └── DashboardService.php
└── Utils/WorkingDays.php              # inclusive day count, weekends excluded

database/
├── migrations/                        # schema incl. CHECK constraints & indexes
└── seeders/                           # the demo data described above

resources/views/                       # Blade UI (self-contained CSS, no npm build needed)
routes/web.php                         # browser routes
routes/api.php                         # JSON API routes
```

**Design notes worth knowing:**

- **Ledger balances** — `available = SUM(delta) − pending days`. Approving writes a `DEDUCTION` row; nothing ever updates a stored "balance" column.
- **Race-safe approval** — approving locks the request row (`lockForUpdate`) and re-checks the balance inside a transaction, so two managers can't double-approve past zero. Managers also can't approve their own requests.
- **Soft deactivation** — employees are never deleted (FKs are `RESTRICT`); deactivating flips `is_active` on both the employee and their login.

---

## 7. Troubleshooting

| Problem | Fix |
|---|---|
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL isn't running — start it (e.g., in the XAMPP control panel). |
| `Unknown database 'leave_management_system'` | You skipped creating the database — see Step 4. |
| `Access denied for user 'root'@'localhost'` | Your MySQL root has a password — set `DB_PASSWORD` in `.env`. |
| `Class ... not found` / autoload errors | Run `composer install` (and `composer dump-autoload`). |
| "No application encryption key" | Run `php artisan key:generate`. |
| Login says invalid but credentials look right | The DB may be stale — `php artisan migrate:fresh --seed` resets everything. |
| Port 8000 already in use | `php artisan serve --port=8080` and use that URL instead. |
