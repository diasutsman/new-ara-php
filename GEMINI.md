# GEMINI.md

## Mandatory Agent Instructions and Skills Workflow

- Always read `GEMINI.md`, `AGENTS.md`, and `CONTEXT.md` before starting repository work and treat them as the primary repository instruction sources.
- Always proactively inspect `.agents/skills`, `.agents/rules`, and global skills before starting any task or implementation, and automatically load and follow every skill whose description or domain matches the task, WITHOUT waiting for the user to explicitly invoke it.
- **Knowledge Maintenance Rule**: For every feature, bugfix, or architectural update, automatically create a new focused skill or update existing skills in `.agents/skills`, `.agents/rules`, `AGENTS.md`, `CLAUDE.md`, `GEMINI.md`, and `CONTEXT.md` whenever new reusable domain knowledge, database patterns, UI rules, or testing workflows are discovered or modified.
- **Protective Inline Comments (Anti-Regression Guard)**: Add clear protective comments (`// IMPORTANT (DO NOT OVERWRITE - see .agents/skills/<skill>/SKILL.md): ...`) on critical CSS/JS/PHP architectural guards (such as `.ara-table-scroll-x` and `araPositionFloatingMenu`) so future edits never regress them.
- **Commit and Push Only When Explicitly Requested**: NEVER proactively run `git commit` or `git push` unless explicitly instructed by the user.
- **Mandatory 3-Layer Automated Verification (+ `.webm` Video) + Manual Testing Handover**:
  1. Always run `powershell -ExecutionPolicy Bypass -File "D:\xampp\htdocs\new_ara\scripts\verify\run_all_tests.ps1"` (covering `D:\xampp\php\php.exe -l` + `tests/unit/` + `tests/integration/` + **Playwright Python E2E with `.webm` video recording** saved under `playwright_videos/<YYYYMMDD_topic>/`) against local XAMPP (`http://localhost/new_ara/`), and link the generated `.webm` video in the completion response. Follow `.agents/rules/mandatory-3-layer-automated-testing-and-video.md` and `.agents/skills/ara-playwright-e2e-video/SKILL.md`.
  2. **ALWAYS** remind the user explicitly in Bahasa Indonesia to perform **Testing Manual** even after all 3 automated layers and Playwright E2E video tests pass 100%, and **ALWAYS** provide numbered step-by-step manual testing instructions starting from the exact Login URL (`/Admin` for Admin/Assessor vs `/Login` for Peserta) and verified test user credentials. Follow `.agents/skills/manual-testing-handover/SKILL.md`.

---

## Repository Knowledge Structure (`.agents/` & Root Docs)

| Path | Purpose |
|---|---|
| `AGENTS.md` / `CLAUDE.md` / `GEMINI.md` | Root agent instructions, architecture overview, UI/UX standards, and skill routing |
| `CONTEXT.md` | Canonical domain glossary, dual-login boundaries, proctoring rules, and resolved ambiguities |
| `skills-lock.json` | Lockfile tracking external open-source PHP/CodeIgniter/MySQL/Tailwind/Playwright skills and SHA-256 hashes |
| `.agents/rules/php-codeigniter-standards.md` | PHP 8.2 compatibility, CI3 MVC/Query Builder safety, XSS escaping, and asset hygiene rules |
| `.agents/rules/responsive-table-and-uiux.md` | `.ara-table-scroll-x` table scroll isolation, floating row dropdowns, and mobile/button design rules |
| `.agents/rules/testing-and-manual-handover.md` | 3-layer verification runner, Playwright E2E video, and mandatory step-by-step manual testing handover rules |
| `.agents/rules/mandatory-3-layer-automated-testing-and-video.md` | Standing rule enforcing `scripts/verify/run_all_tests.ps1` (`tests/unit/`, `tests/integration/`, `tests/e2e/` + `.webm` video in `playwright_videos/`) |
| `.agents/rules/test-maintenance-and-coverage.md` | Keep unit, integration, and Playwright E2E video tests synchronized with every feature or bugfix |

### Installed Workspace Skills (`.agents/skills/`)

#### Project-Specific ARA Skills
1. **`.agents/skills/ara-codeigniter3-architecture/SKILL.md`** — ARA CodeIgniter 3 MVC architecture, `Custom_CI_Controller`, dual login (`/Admin` vs `/Login`), `CI_Encryption`, mPDF/Dompdf, proctoring, and module map.
2. **`.agents/skills/ara-responsive-tables/SKILL.md`** — Mandatory `.ara-table-scroll-x` horizontal scroll wrapper, DataTables toolbar/footer isolation, `window.araPositionFloatingMenu` fixed-viewport row dropdowns, modal table scrolling, and mobile accordion card coexistence.
3. **`.agents/skills/mobile-uiux/SKILL.md`** — Mobile UI/UX standards (`Take_assessment_view.php` fixed bottom nav bar, collapsible Daftar Isi, draggable camera PiP, stacked answer cards, Alpine.js off-canvas sidebar drawer, button gradients).
4. **`.agents/skills/ktp-ocr-accuracy/SKILL.md`** — KYC identity verification (KTP NIK OCR & KTP-vs-selfie face matching, PHP proxy, Tesseract/face-api fallbacks, session enforcement).
5. **`.agents/skills/ara-proctoring-zip-export/SKILL.md`** — Per-Room & Per-User-Folder ZIP archive export standards for Screenshot Ujian `/Screenshot` (`Ara_zip_builder`, `ZipArchive` + `CI_Zip` fallback, cross-OS sanitization, Rekap Per Room tab, Admin-only RBAC).
6. **`.agents/skills/ara-playwright-e2e-video/SKILL.md`** — Mandatory 3-layer verification gate (`scripts/verify/run_all_tests.ps1`: PHP Lint + Unit + Integration + Playwright Python E2E with `.webm` video saved under `playwright_videos/<YYYYMMDD_topic>/`).
7. **`.agents/skills/manual-testing-handover/SKILL.md`** — Mandatory post-E2E user reminder and step-by-step login-to-verification manual testing template.

#### External PHP, CodeIgniter, Database, Security & Frontend Skills (`skills-lock.json`)
6. **`.agents/skills/codeigniter/SKILL.md`** (+ `references/ci3.md`, `references/deployment.md`) — CodeIgniter 3 vs 4 patterns, controllers, models, Query Builder, uploads, sessions, and deployment checklists.
7. **`.agents/skills/php-development/SKILL.md`** — PHP 8.x development, XAMPP configuration, database integration, authentication, and error handling.
8. **`.agents/skills/php-pro/SKILL.md`** — Senior PHP 8.x engineering patterns, clean architecture, and static safety.
9. **`.agents/skills/php-best-practices/SKILL.md`** — Modern PHP coding standards, null/type handling, and maintainability guardrails.
10. **`.agents/skills/php-modernization/SKILL.md`** (+ `references/type-safety.md`, `references/psr-per-compliance.md`) — PHP 8.2+ modernization and deprecation-free patterns.
11. **`.agents/skills/mysql/SKILL.md`** — MySQL/InnoDB schema design, composite indexing, slow query diagnosis, and transaction safety.
12. **`.agents/skills/sql-development/SKILL.md`** — MySQL/MariaDB query optimization, pagination, joins, and aggregation patterns.
13. **`.agents/skills/security-best-practices/SKILL.md`** — Defense against SQL injection, XSS, CSRF, insecure file uploads, and broken access control.
14. **`.agents/skills/tailwind-best-practices/SKILL.md`** — Responsive Tailwind CSS layout, flex/grid `min-w-0` containment, spacing, and component consistency.
15. **`.agents/skills/e2e-playwright-testing/SKILL.md`** — End-to-end Playwright browser automation, multi-viewport assertions, and resilient selectors.

---

## Project Overview & Running Locally

- **Platform**: ARA Online Assessment — online psychometric & competency testing platform built with **CodeIgniter 3.x** (PHP 8.2) and **Bahasa Indonesia** UI.
- **Local Stack (Windows XAMPP)**:
  - Root path: `D:\xampp\htdocs\new_ara`
  - Base URL: `http://localhost/new_ara/` (or `https://localhost/new_ara/`)
  - PHP CLI: `D:\xampp\php\php.exe`
  - MySQL CLI: `D:\xampp\mysql\bin\mysql.exe -u root onlinetestdb2`
  - Default DB (`application/config/database.php`): `onlinetestdb2` (`localhost`, user `root`, empty password).
- **Dual Login Endpoints**:
  - **Admin & Assessor Login**: `http://localhost/new_ara/Admin` (`Admin.php` -> `Login_model::checkNonPeserta()`)
  - **Peserta Login**: `http://localhost/new_ara/` or `http://localhost/new_ara/Login` (`Login.php` -> `Login_model::check()`)

---

## Architecture & Conventions

- **Controllers** (`application/controllers/`): Require `Custom_CI_Controller.php` (`require_once "Custom_CI_Controller.php";`) and extend `Custom_CI_Controller`. Public controllers pass `false` to `parent::__construct(false);`.
- **Models** (`application/models/`): `{Entity}_model.php` using CodeIgniter Query Builder / bound parameters.
- **Views** (`application/views/`):
  - Shared header & global DataTables/table-scroll enhancer: `application/views/includes/new_header.php`
  - Shared sidebar drawer: `application/views/includes/new_sidebar.php`
  - Shared CSS/JS bundle: `application/views/includes/include_js_css.php`
  - Printable PDF report views: `Report_*_View.php`, `Pdf_*_report.php`, `forms/`, `forms2/`
- **Frontend & Media API Standard**:
  - Prefer native browser Web APIs (`<canvas>`, `MediaDevices`, `fetch`) and bundled libraries (Alpine.js 3, Tailwind CSS, MediaPipe, jQuery/DataTables). Do not inject unrequested external CDN libraries.
  - Use a single clean `x-data` scope per logical Alpine component; avoid deeply nested scopes.
- **Button Gradient Design Tokens**:
  - **Primary Action Button**: `background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%); color: #ffffff; border-radius: 12px-16px; font-weight: 700;`
  - **Inactive / Secondary Button**: `background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%); color: #71717a; border-radius: 12px-16px; font-weight: 700;`

---

## Responsive Tables, Mobile UI/UX & Exam Room Standards

1. **Project-Wide Table Horizontal Scroll (`.ara-table-scroll-x`)**:
   - Every DataTable and wide HTML/modal table must be wrapped inside `.ara-table-scroll-x` (`overflow-x: auto !important; max-width: 100%; min-width: 0; -webkit-overflow-scrolling: touch;`), keeping DataTables search/length controls and `.ara-dt-footer` pagination pinned full-width outside the scroll wrapper.
   - Never set `overflow: visible !important` on `.dataTables_wrapper` / `.user-table-container` or `overflow-x: hidden !important` on `.modal-body`.
   - Row dropdown menus (`Manage`, `.dropdown-menu`) inside tables must use `.ara-floating-dropdown-menu` (`position: fixed` via `window.araPositionFloatingMenu`) so they never get clipped. See `.agents/skills/ara-responsive-tables/SKILL.md`.
2. **Sidebar / Off-Canvas Drawer (`new_sidebar.php`)**:
   - Initialize `sidebarOpen: window.innerWidth >= 1024`. On `< 1024px`, render as an off-canvas drawer with dark backdrop overlay (`z-40 lg:hidden`) and close button. On `>= 1024px`, `main.lg\:ml-\[250px\]` is bounded to `max-width: calc(100vw - 250px)` so wide content never pushes past the viewport.
3. **Top Header (`new_header.php`)**:
   - Responsive height `h-[72px] sm:h-[80px]`, compact avatar & truncated username on mobile, viewport-safe notification & search dropdowns.
4. **Exam Room (`Take_assessment_view.php`)**:
   - Fixed bottom app navigation bar (`.control-box`) on `< 768px` with `padding-bottom: 110px` on `main`.
   - Collapsible **Daftar Isi** (`col-nav`) directly below `#btnToggleQuestionNav` on mobile; 340px right sidebar on desktop.
   - Draggable proctoring camera PiP (`#cameraFloat`, `1:1` square, non-closable when webcam is connected, and automatically hidden via `.is-hidden-no-webcam` / `window.__araNoWebcamConnected` when no webcam hardware is connected).
   - Vertical full-width stacked multiple-choice answer cards on `< 768px`. See `.agents/skills/mobile-uiux/SKILL.md`.
