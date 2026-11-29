# DEVELOPMENT ROADMAP
## Bagde School Manager — Phased Milestone Roadmap

**Software Name:** Bagde School Manager (BSM)  
**Current Framework:** **Laravel Framework 12.70.1** (PHP 8.3.33)  
**Execution Strategy:** Incremental in-place modernization with safety gates  

---

## Milestone Matrix

```
[Phase A: Recovery & Audit]  === DONE ===> [Phase B: Modern Framework] === DONE ===> [Phase C: DB Architecture] === DONE ===> [Phase D: Auth & RBAC] (NEXT)
                                                                                                                                      |
[Phase F: Students & History] <------------ [Phase E: Academic Core] <----------------------------------------------------------------+
          |
          v
[Phase G: Exams & Tabulation] -----------> [Phase H: Promotions & TT] -----------> [Phase I: Fees & Ledger]
                                                                                                  |
                                                                                                  v
                                                                                     [Phase J: Communication & Deployment]
```

---

## Detailed Milestone Progress

| Phase | Milestone Name | Status | Key Deliverables & Evidence | Verification Gate |
| :---: | :--- | :---: | :--- | :--- |
| **A** | **Workspace Recovery & Audit** | **COMPLETE** | - Physical directory verification.<br>- Verified backup checkpoint.<br>- PHP 8.3 dependency diagnostics.<br>- `WORKSPACE_RECOVERY_REPORT.md`. | Backup verified; dependency incompatibilities documented; safety confirmed. |
| **B** | **Framework Modernization** | **COMPLETE** | - Modernized `composer.json` to Laravel 12 & PHP 8.3.<br>- `composer update` generated autoloader (6,900 classes).<br>- `php artisan --version` outputs **Laravel 12.70.1**.<br>- All **145 routes** registered cleanly.<br>- Automated tests: **5 tests, 27 assertions passing 100%**. | Framework bootstraps cleanly; autoloader generated; tests pass with 0 errors. |
| **C** | **Database Architecture** | **COMPLETE** | - Forward migrations for `academic_sessions`, `classes`, `sections`, `subjects`, `class_subjects`, `teachers`, `teacher_class_assignments`, `students`, `student_academic_records`, `audit_logs`.<br>- Seeder for Indian sessions, classes, sections, subjects, and settings.<br>- `DATABASE_ARCHITECTURE.md`.<br>- Automated tests: **15 tests, 58 assertions passing 100%**. | Migrations and seeds execute cleanly; duplicate constraints validated; tests pass. |
| **D** | **Auth, RBAC & Branding** | **COMPLETE** | - Modern session authentication with universal login, rate limiting, and password recovery.<br>- Public registration disabled (`Auth::routes(['register' => false])`).<br>- Role-Based Access Control policies and Anti-IDOR security (Teacher section scoping, Parent linked children, Student own records, Accountant financial boundaries).<br>- India-first school settings (State, District, PIN code, CBSE/Board, INR ₹, Asia/Kolkata).<br>- Responsive Blade + Tailwind UI with approved `BAGDE School Manager Logo.png`.<br>- Automated tests: **36 tests, 139 assertions passing 100%**. | Role authorization and anti-IDOR tests pass 100%; direct URL IDOR attempts blocked (403); settings persisted and audited. |
| **E** | **Academic Core** | **NEXT** | - Academic session management with active session scoping.<br>- Class & section hierarchy with capacity.<br>- Subject catalog and `class_subjects` allocation. | Academic CRUD tests pass; session switching updates active scope. |
| **F** | **Student Management** | Pending | - Permanent `students` profile management.<br>- Longitudinal `student_academic_records`.<br>- Multi-step admissions workflow. | Admissions create permanent identity + active session record; history preserved. |
| **G** | **Exams & Tabulation** | Pending | - Exam scheduling by term.<br>- Marks entry grid with CA + Exam weighting.<br>- Class averages and ranking positions.<br>- Tabulation sheet & PDF report cards. | Marks calculation formula matches legacy; report cards generate cleanly via DomPDF. |
| **H** | **Promotions & Timetables** | Pending | - Batch promotion selector (`P`, `D`, `G`).<br>- Promotion rollback mechanism.<br>- Weekly routine timetable grid (Mon–Fri).<br>- Exam timetable grid with conflict detection. | Promotions generate new academic year records without mutating previous records. |
| **I** | **Fees & Payments** | Pending | - Fee structures per class.<br>- Student fee accounts with running balances.<br>- Partial payment collection.<br>- Sequential PDF fee receipts. | Payment ledger accurately updates balance; receipts print with dynamic branding. |
| **J** | **Communication & Release** | Pending | - `SmsGatewayInterface` with MSG91 DLT and mock drivers.<br>- Audit logging engine for admin actions.<br>- cPanel shared hosting deployment readiness checklist. | Mock SMS logs message attempts; test suite passes 100%; zero credentials exposed. |

---
*Roadmap updated following verified completion of Phase D.*
