# CONTEXT.md — ARA Online Assessment Domain Glossary & Context

Defines the canonical domain language, user roles, authentication boundaries, assessment workflows, proctoring mechanisms, and responsive UI rules across the **ARA Online Assessment** platform.

---

## 1. User Roles & Dual Authentication Context

### Language

**Peserta (`POSITION_PESERTA` / `'Peserta'`)**:
An assessment candidate enrolled in an **Assessment Room** (`classroom`) and optionally affiliated with an **Organisasi** (`contract_master`). Authenticates exclusively via the default participant login page (`/Login` or `/` -> `Login::confirm()` -> `Login_model::check()`).
_Avoid_: Directing Peserta accounts to `/Admin`, or exposing Admin-only monitoring pages (`/Screenshot`, `/user`, `/Contract`) to Peserta sessions.

**Admin (`POSITION_ADMIN` / `'Admin'`)**:
System administrator managing organizations, assessment rooms, exams, psychometric dictionaries, users, proctoring screenshots, violation logs, and PDF/ZIP report exports. Authenticates exclusively via `/Admin` (`Admin::confirm()` -> `Login_model::checkNonPeserta()`).
_Avoid_: Attempting to log in with an Admin account on `/Login` (`Login_model::check()` restricts queries to `Position = 'Peserta'`, returning `"Wrong username or password."`).

**Assessor (`POSITION_ASSESSOR` / `'Assessor'`)**:
Evaluator authorized to access assigned Assessment Rooms, review candidate responses, score manual-scoring exams, and inspect violation logs. Authenticates via `/Admin` (`Login_model::checkNonPeserta()`).

**Bypass Indicator (`user_web.bypass`)**:
Boolean/integer flag (`0` or `1`) on a participant record allowing controlled bypass of specific pre-exam verification gates when authorized by an Admin. Rendered on `/user` (`User_view.php`) as a read-only status checkbox (`input.bypass-indicator`).

---

## 2. Assessment Room, Timeline & Exam Lifecycle Context

### Language

**Assessment Room (`classroom` / `classID`)**:
A scheduled testing room grouping enrolled **Peserta** (`classroom_member`) and a sequence of **Exams** (`classroom_exam`). Managed via `/classroom` (`Classroom_view.php` and `Classroom_detail_view.php`).

**Organisasi (`contract_master` / `contract_no` / `kode_organisasi`)**:
Client organization or institution master record linking participants (`user_web.kode_organisasi`) to a specific contract period and optional target Assessment Room. Managed via `/Contract` (`Contract_view.php`).

**StopGap (`classroom_exam.stopGap` & `proceed`)**:
Sequential exam gate in **Dashboard Timeline** (`/Timeline`). When `stopGap = 1`, subsequent exams remain locked until the Admin checks `Proceed` or prerequisite completion rules pass.

**Psychometric Master Dictionaries (`Master Data`)**:
Standardized scoring conversion and interpretation tables used by report generators (`Report_*_View.php`, Dompdf, mPDF):
- **Kamus Umum & Kategori Kamus** (`/dictionary`, `/dictionary/dictionary_category`)
- **LSQ** (`/lsq` — Learning Styles Questionnaire)
- **MBTI** (`/mbti` — Myers-Briggs Type Indicator)
- **TLS** (`/tls`), **TKD** (`/tkd` — Tes Kemampuan Dasar), **SPM** (`/spm` — Standard Progressive Matrices), **EPPS** (`/epps` — Edwards Personal Preference Schedule)
- **Rule Engine** (`/rule` — Multi-aspect potential/competency evaluation rules)

---

## 3. Proctoring, KYC & Monitoring Context

### Language

**KYC Identity & Face Verification (`ktp-ocr-accuracy`)**:
Pre-assessment identity verification matching candidate KTP NIK + KTP photo against live webcam selfie (`application/controllers/Kyc.php`), backed by server-side session enforcement.

**Automated 2x Exam Screenshot (`uploads/screenshot/`)**:
Silent proctoring capture executed automatically twice per exam session in `Take_assessment_view.php` (`dist/js/take.js`):
1. `awal` — triggered automatically after `#assessmentQuestionPage` opens and webcam is live (or immediately after 1.8s if no webcam is connected).
2. `tengah` — triggered at 50% of exam duration (or 50% answered questions for untimed exams).
Composites `html2canvas` page state + live mirrored `<video id="cameraPreview">` + MediaPipe face overlay (when a webcam is connected and `#cameraFloat` is visible; cleanly omitted when no webcam is connected) onto a timestamped PNG stored in `.htaccess`-protected `uploads/screenshot/` and viewable strictly by **Admin** on `/Screenshot`. Supports per-Room (`classID`), All-Rooms, and per-Session ZIP exports via `Screenshot/download_zip` (`Ara_zip_builder`), automatically grouping files into sanitized per-user folders (`{Nama Peserta} ({Username})/`) with `Rekap_Screenshot.csv` and a dedicated **Rekap Per Room** tab.

**Exam Camera Auto-Hide When No Webcam Is Connected (`#cameraFloat.is-hidden-no-webcam` / `window.__araNoWebcamConnected`)**:
In `Take_assessment_view.php`, `#cameraFloat` remains hidden (`display: none !important`) whenever no webcam hardware is connected (`NotFoundError` / `DevicesNotFoundError` / zero `videoinput` devices in `enumerateDevices()`), preventing empty black camera windows, blocking permission modals (`#modalFaceAlert`), and false camera violation logs on desktop PCs without webcams, while dynamically showing/hiding on USB webcam `devicechange` hot-plug/unplug events.

**Log Pelanggaran (`/Violation` / `assessment_violation_log`)**:
Real-time proctoring violation ledger recording camera obstructions, missing face, multiple faces, tab switching, fullscreen exit, and shortcut attempts, complete with webcam JPEG snapshots and ZIP/PDF/Excel/CSV export (`Violation.php`).

---

## 4. Responsive Table & UI Design System Context

### Language

**Table-Only Horizontal Scroll Wrapper (`.ara-table-scroll-x`)**:
The dedicated scroll container (`overflow-x: auto !important; max-width: 100%; min-width: 0;`) wrapping `<table>` elements across all DataTables, standalone tables, and Bootstrap modal tables. Keeps DataTables length/search headers and `.ara-dt-footer` pagination bars pinned to 100% of the card width while preventing wide tables from overflowing off-screen.

**Fixed-Viewport Floating Row Dropdown (`.ara-floating-dropdown-menu` / `window.araPositionFloatingMenu`)**:
Viewport-anchored positioning (`position: fixed; z-index: 999999;`) applied to row action menus (`Manage` on `/user`, `.dropdown-menu` inside tables) so menus escape `.ara-table-scroll-x` without vertical or horizontal clipping—even on 1-row filtered tables—and without using `x-teleport="body"` inside DataTables-managed `<tbody>` elements.

**ARA Button Gradient Tokens**:
- **Primary Action**: `background: linear-gradient(90deg, #53D0FF 0%, #01A7E6 100%); color: #ffffff;`
- **Secondary / Inactive**: `background: linear-gradient(90deg, #FCFCFC 0%, #E0E0E0 100%); color: #71717a;`

---

## 5. Flagged Ambiguities (Resolved)

- **"Admin login fails on `/` or `/Login`"** — Resolved: `/Login` only authenticates `Position = 'Peserta'`. Admin and Assessor accounts MUST log in at `/Admin`.
- **"`overflow: visible` vs `overflow-x: auto` on `User_view.php`"** — Resolved: Never set `overflow: visible !important` on `.user-table-container` or `.dataTables_wrapper` (causes 12-column table to spill outside card on 1366px laptops). Use `.ara-table-scroll-x` around `#userTable` + `window.araPositionFloatingMenu` (`position: fixed`) on the `Manage` dropdown.
- **"Modal wide tables clipped horizontally"** — Resolved: `includes/include_js_css.php` sets `.modal-body { overflow-x: auto !important; }` (replacing legacy `overflow-x: hidden !important`) and wraps modal tables in `.ara-table-scroll-x`.
- **"Automated Playwright E2E vs Manual Testing"** — Resolved: Automated Playwright E2E is mandatory before completion, AND the agent must **always** remind the user to perform **Testing Manual** with step-by-step instructions starting from exact login URL and credentials.
