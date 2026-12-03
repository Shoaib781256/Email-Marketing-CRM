# Email Marketing Module — Step-by-Step Workflow

This guide explains how the **PulseCRM Email Marketing Module** works from start to finish in simple steps.

---

## Step 1: Sign Up / Log In
1. Open the app in your browser (`http://127.0.0.1:8000`).
2. If you are a new user, click **Create workspace** (`/register`):
   - Enter your **Company Name**, **Your Name**, **Email**, and **Password**.
   - The system creates your company and your **Admin** account in the database.
3. Next time, log in at `/login` using your email and password.

---

## Step 2: Add CRM Contacts, Leads & Suppressions
Before sending campaigns, make sure you have recipients in your CRM (or you can upload a CSV / type emails later):
1. **Contacts** (`/crm/contacts`):
   - Add contacts with Name, Email, Company Name, and Phone.
   - You can mark any contact as **Unsubscribed** at any time.
2. **Leads** (`/crm/leads`):
   - Add leads with Name, Email, Company Name, and Stage (`New`, `Contacted`, `Qualified`, `Converted`, `Lost`).
3. **Suppressions** (`/crm/suppressions`):
   - Add any email address that should **never** receive emails (e.g., bounced, complained, or manually blocked).

---

## Step 3: Create & Preview an Email Template
1. Go to **Email Templates** → **+ Create Email Template**.
2. Enter:
   - **Template Name** (e.g., *Monthly Newsletter*)
   - **Category** (e.g., *Newsletter*, *Promotion*, *Onboarding*)
   - **Email Subject** (supports variables like `{{contact_name}}`, `{{company_name}}`)
3. Design your email in the **HTML Editor**:
   - Use **Visual** mode for formatting (Bold, Italic, Headings, Lists, Links) or switch to **HTML Source** to paste custom HTML.
   - Click **Upload Image** to upload an image and insert it into the email.
   - Click variable buttons (`{{contact_name}}`, `{{contact_email}}`, `{{company_name}}`) to personalize each email.
4. Click **Save & Preview Template**:
   - Check how the email looks with sample data.
   - Use **Send Test Email** to send a test copy to your own inbox.
   - You can also **Edit**, **Archive**, **Restore**, or **Delete** templates anytime.

---

## Step 4: Create & Configure an Email Campaign
1. Go to **Email Campaigns** → **+ Create Campaign**.
2. **Campaign Details**:
   - Enter **Campaign Name**.
   - Optionally select an existing **Template** (this auto-fills the Subject and Email Content).
   - Confirm **Sender Name** and **Sender Email Address**.
3. **Select Recipients** (you can combine any of these):
   - Checkboxes for **CRM Contacts**
   - Checkboxes for **CRM Leads**
   - **Upload a CSV file** (`name,email,company_name`)
   - **Type email addresses manually** (comma or newline separated)
4. **Automatic Safety Checks**:
   - Invalid email addresses are skipped.
   - Duplicate email addresses are removed (each person gets only 1 email).
   - Unsubscribed or suppressed emails are automatically **excluded**.
5. **Choose Delivery Action**:
   - **Save as Draft** → Save now, preview, and send or schedule later.
   - **Send Immediately (Queue)** → Puts all emails into the background queue right away.
   - **Schedule for Future** → Pick a **Date**, **Time**, and **Timezone** to send automatically later.

---

## Step 5: Bulk Email Sending (Background Queue)
- Emails are **never** sent directly during a page load.
- When you click **Send Now**, Laravel creates a background job (`SendCampaignEmailJob`) for each valid recipient.
- Make sure the queue worker is running in your terminal:
  ```powershell
  php artisan queue:work
  ```
- While sending, you can:
  - **Pause** a running campaign (holds remaining queued emails).
  - **Resume** a paused campaign.
  - **Cancel Pending** sends.
  - **Retry Failed** recipients if any temporary error occurred.

---

## Step 6: Scheduled Campaigns (Laravel Scheduler)
1. Go to **Scheduled Campaigns** (`/scheduled-campaigns`).
2. View all upcoming scheduled campaigns with their local date, time, and timezone.
3. You can **Reschedule** to a new date/time/timezone or **Cancel Schedule**.
4. Make sure the Laravel Scheduler is running in your terminal:
   ```powershell
   php artisan schedule:work
   ```
   Every minute, it checks for due campaigns and automatically dispatches them to the queue. (You can also click **Run Due Scheduler Now** on the page to trigger it manually.)

---

## Step 7: View Campaign History & Reports
1. Go to **Campaign History & Reports** (`/reports`).
2. See summary cards (Total Campaigns, Targeted Recipients, Delivered, Failed) and a full history table.
3. Click **View Recipients** on any campaign to open **Campaign Details**:
   - Live progress bar (`Processed / Total`).
   - Individual recipient table showing **Name**, **Email**, **Source** (Contact / Lead / CSV / Manual), **Status** (`Delivered`, `Failed`, `Queued`, `Excluded`, `Cancelled`), **Attempts**, **Timestamps**, and any **Error / Exclusion Reason**.

---

## Quick Daily Commands to Run the App
Open 3 terminals in `d:\Practise\email-marketing-crm`:
1. **Web Server:** `php artisan serve`
2. **Queue Worker (for bulk sending):** `php artisan queue:work`
3. **Scheduler (for scheduled campaigns):** `php artisan schedule:work`
