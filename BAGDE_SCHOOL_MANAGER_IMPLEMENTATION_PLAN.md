# BAGDE SCHOOL MANAGER — IMPLEMENTATION PLAN
## Master Architectural Blueprint for In-Place Modernization

**Project:** Bagde School Manager (BSM)  
**Workspace:** `H:\PROJECTS\Bagde School Manager (BSM)`  
**Current Framework:** **Laravel Framework 12.70.1** (PHP 8.3.33)  
**License:** MIT License (© 2026 Bagde School Manager)  
**Date:** October 2026  

---

## 1. Architectural Philosophy & Safety Standards

1. **In-Place Evolution:** Modernized the codebase inside `H:\PROJECTS\Bagde School Manager (BSM)` with safety checkpoints (`_backup_checkpoint` and `_checkpoint_phase_b_pre`).
2. **Permanent Identity vs. Longitudinal History:**
   * Permanent profile data lives in `students` (Bio, Admission No, DOB, Gender, Blood Group, Guardian Information).
   * Historical session enrollments live in `student_academic_records` (`student_id`, `academic_session_id`, `class_id`, `section_id`, `roll_no`, `status`).
   * Promotions never overwrite past academic records.
3. **Strict Teacher Scoping:** Teachers are authorized strictly to their assigned classes, sections, and subjects via `teacher_class_assignments`.
4. **Offline First with DLT-Compliant Communication:** Fee collections and report cards work natively offline; SMS alerts operate via an abstract `SmsGatewayInterface` supporting MSG91 (DLT approved) and a local mock driver for development.
5. **No Harm to User Data:** All migrations are forward-compatible and tested against an isolated SQLite test database.

---

## 2. Phase-by-Phase Implementation Status

### Phase A: Workspace Audit & Dependency Diagnostics
- **Status:** **COMPLETED.** Verified workspace files, preserved legacy domain code, and confirmed backup integrity.

### Phase B: Framework & Dependency Modernization
- **Status:** **COMPLETED.**
- Upgraded framework from uninstalled Laravel 8 to **Laravel Framework 12.70.1**.
- Cleanly resolved all Composer dependencies on PHP 8.3.33 (`vendor/autoload.php` generated with 6,900 classes).
- Configured safe `.env` pointing to local SQLite development database.
- Fixed middleware, namespaces, and TrustProxies constants for Symfony 7 / Laravel 12 compatibility.
- Verified route registration: **All 145 routes registered cleanly.**
- Verified automated tests: **5 tests, 27 assertions passing 100%.**

### Phase C: Database Architecture & Migration Normalization
- **Status:** **COMPLETED.**
- Executed all 29 legacy migrations + 7 Phase C forward migrations cleanly.
- Implemented India-First normalized schema:
  - `academic_sessions` (Indian years e.g. 2026-2027, start/end dates, is_current, status).
  - `classes` (stages from Pre-Primary through Higher Secondary, order_index, stream, and legacy bridge).
  - `sections` (enhanced with `class_id`, `capacity`, and `room_number`).
  - `subjects` and `class_subjects` (decoupled subject catalog with theory/practical and marks allocations).
  - `teachers` and `teacher_class_assignments` (employee codes, qualifications, and section authorization scoping).
  - `students` and `student_academic_records` (permanent identity + longitudinal session enrollment history).
  - `audit_logs` (tracking admin operations with automated secret sanitization).
- Seeded India-first structures: 2 Academic Sessions, 17 Classes, 34 Sections, 13 Subjects, and Indian localization settings.
- Documented in `DATABASE_ARCHITECTURE.md`.
- Automated tests: **15 tests, 58 assertions passing 100%**.

### Phase D: Authentication, Authorization & School Settings
- **Status:** **COMPLETED.**
- Modernized authentication with universal username/email login, session invalidation on logout, rate limiting (5 attempts lockout), and password recovery flow.
- Restricted public self-registration (`Auth::routes(['register' => false])`), enforcing administrative account provisioning.
- Implemented robust Role-Based Access Control (RBAC) and Anti-IDOR protections across:
  - Super Admin (full system settings, user management, and auditing).
  - School Admin (operations, student records, academic structures).
  - Teacher (strictly scoped to assigned classes, sections, and subjects; denied access to other teacher's students or unassigned subjects).
  - Accountant (scoped to payment collections, invoices, and financial reports; denied sensitive academic and user management routes).
  - Parent (strictly limited to linked children's records; denied access to other parents' children).
  - Student (strictly limited to own academic dossiers and report cards).
- Implemented custom role middleware returning HTTP 403 Forbidden for unauthorized requests and redirecting unauthenticated users to `/login`.
- Modernized School Settings with India-first configuration:
  - School name, acronym, phone, email, and logo management (using `BAGDE School Manager Logo.png`).
  - Indian Address: Street address, State, District, PIN code.
  - Academic Session selection with live `AcademicSession::makeCurrent()` syncing.
  - Timezone default `Asia/Kolkata` (IST), Currency `INR` (`₹`), Date format `DD-MM-YYYY`.
  - Configurable board affiliation (CBSE, ICSE, State Board, IB, Cambridge) and working days.
  - Audit logging for sensitive school settings changes and authentication events.
- Created modern, responsive Blade and Tailwind UI for:
  - Login page (`resources/views/auth/login.blade.php`)
  - Password recovery and reset screens (`resources/views/auth/passwords/email.blade.php`, `reset.blade.php`)
  - Role-appropriate dashboard entry points (`resources/views/pages/support_team/dashboard.blade.php`)
  - School settings management interface (`resources/views/pages/super_admin/settings.blade.php`)
- Verified automated tests: **36 tests, 139 assertions passing 100%**.

### Communication Integration Foundation (SMS & Email)
- **Status:** **FOUNDATION COMPLETED.**
- Implemented administrator-only Communication Settings area (`/super_admin/communication`) with tabbed configuration for providers, templates, test connections, and delivery logs.
- Pluggable SMS architecture with `SmsProviderInterface`, `SmsResponse`, and adapters:
  - `LogSmsProvider`: Dispatches to application logs for local development.
  - `MockSmsProvider`: In-memory provider for isolated automated testing and assertions.
  - `Msg91SmsProvider`: Adapter adhering to TRAI Indian DLT regulations (Entity ID, 6-character Header, DLT Template ID, Auth Key). Does not claim live delivery until verified with valid credentials.
  - `SmsManager`: Dynamic resolver based on school-specific settings.
- Pluggable Email subsystem using dynamic runtime SMTP configuration (`EmailService`) with host, port, encryption, username, password, sender name, and sender address.
- Credential masking: Passwords and API keys masked (`••••••••`) across UI and API responses.
- Safe rate-limited test connection endpoints with explicit user confirmation.
- `NotificationTemplate` model and migration with `{variable}` substitution and Indian DLT Template ID support.
- Notification event classes: `AttendanceMarkedAbsent`, `FeeReminderTriggered`, `PaymentReceiptGenerated`, `AdmissionConfirmed`, `SchoolAnnouncementPublished`, `PasswordResetRequested`.
- Delivery tracking via `CommunicationLog` table recording timestamps, recipient, provider response codes, and errors without storing credentials or unnecessary personal data.
- Queued execution with `SendCommunicationJob` (bounded retries: 3 attempts with exponential backoff) and synchronous fallback for shared hosting (`sync` queue connection).
- Automated tests: **46 tests, 191 assertions passing 100%**.

### Phase E: Academic Core Modules (Next Phase)
- Academic Sessions, Classes, Sections, and Subject Catalog.

### Phase F: Student Management & Academic History
- Permanent Student Profile + Session Enrollment Record (`student_academic_records`).

### Phase G: Examinations, Marks Entry, Grades & Tabulation
- Exams management, Marks entry grid with authorization guard, Tabulation sheet & Marksheets via DomPDF 3.1.

### Phase H: Promotions & Timetables
- Multi-student promotion with rollback safety, routine class timetable, and exam timetables.

### Phase I: Fee Management, Payments & Receipts
- Fee structures, student fee accounts, partial payment collection, and sequential PDF receipts.

### Phase J: Communication Gateway, Audit Logs & Deployment
- `SmsGatewayInterface` with MSG91 DLT and mock drivers, audit logging, and cPanel deployment verification.

---
*Implementation plan updated following successful Phase B completion.*
