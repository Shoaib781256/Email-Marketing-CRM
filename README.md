# PulseCRM — Email Marketing Module (Laravel 13)

A CRM-integrated **Email Marketing Module** built with **Laravel 13**, supporting multi-company workspaces, role-based permissions, reusable HTML email templates, bulk queue-based email sending, timezone-aware scheduled campaigns, and detailed recipient delivery reports.

---

## Features

- **CRM Integration & Permissions**
  - Multi-company isolation (`companies`, `users`, `contacts`, `leads`, `email_suppressions`)
  - Role-based access control: **Admin**, **Marketer**, and **Viewer** (reports-only)
  - Admin **Team Users** management (`/team-users`)

- **Email Template Management**
  - Create, edit, archive/restore, delete, and preview templates
  - Visual & HTML Source editor with image uploads and dynamic variables (`{{contact_name}}`, `{{contact_email}}`, `{{company_name}}`)
  - Send test emails directly from template preview

- **Email Campaign Management**
  - Select recipients from CRM Contacts, CRM Leads, CSV upload (`name,email,company_name`), or manual entry
  - Automatic email validation, deduplication, and exclusion of unsubscribed/suppressed recipients
  - Save as draft, send immediately, or schedule for future delivery

- **Bulk Email Sending (Laravel Queues)**
  - Background processing via `SendCampaignEmailJob` with retries and idempotency
  - Pause, resume, cancel pending sends, and retry failed recipients

- **Scheduled Campaigns (Laravel Scheduler)**
  - Schedule, reschedule, and cancel campaigns with timezone-to-UTC conversion
  - Automated `campaigns:process-scheduled` command running every minute

- **Campaign History & Reports**
  - Summary KPIs, campaign history table, progress tracking, and per-recipient status breakdown

---

## Requirements

- PHP 8.3+
- Composer
- MySQL / MariaDB or SQLite

---

## Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/Shoaib781256/email-marketing-crm.git
   cd email-marketing-crm
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan storage:link
   ```

4. **Configure Database & Mail in `.env`**
   - Update `DB_*` for MySQL (or use SQLite).
   - Update `MAIL_*` for SMTP (e.g., Gmail App Password with `MAIL_SCHEME=smtp`, `MAIL_PORT=587`).

5. **Set up the Database**
   - **Option A (Migrations):**
     ```bash
     php artisan migrate
     ```
   - **Option B (Import included MySQL dump):**
     Create an empty MySQL database named `em_crm` and import `database/em_crm.sql` via phpMyAdmin (**Import** tab).

---

## Running Locally

Open 3 terminals in the project directory:

```bash
# 1. Web server
php artisan serve

# 2. Queue worker (for bulk email sending)
php artisan queue:work

# 3. Scheduler (for scheduled campaigns)
php artisan schedule:work
```

---

## Admin Login Credentials

Use the following credentials to log in to the application as an administrator:

| Field | Credentials |
|---|---|
| **Email Address** | `mohammed@gmail.com` |
| **Password** | `Shoaib@456` |
| **Role** | Admin |

**Note:** These are the default admin login credentials provided for testing and demonstration purposes. Please change the password after your first login in a production environment.

---

## Testing

```bash
php artisan test
```
