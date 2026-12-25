# Assessment & AI Proctoring Portal (PHP / MySQLi / CodeIgniter 3)

Sanitized showcase snapshot of a production PHP and MySQL online assessment and proctoring portal. Database credentials, production hostnames, API keys, and uploaded participant files have been removed and replaced with environment variable placeholders.

## Technical Scope
- PHP 8 + `mysqli` database layer (CodeIgniter 3 MVC) backed by MySQL/MariaDB.
- OpenAI KTP OCR identity verification, MediaPipe BlazeFace client-side proctoring (4 FPS with GPU/CPU fallback), composited webcam exam screenshots, and per-room ZIP exports.
- Server-side DataTables optimization over 11,156+ exam rows, security hardening (`.htaccess` protection on admin endpoints, prepared queries), and automated unit/integration/Playwright E2E tests.
- Paired with the open-source cross-platform lockdown desktop client: https://github.com/diasutsman/ara_desktop

## Configuration
Set `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` environment variables before running under Apache or PHP built-in server. Copy `application/config/openai.example.php` to `application/config/openai.php` to enable OCR locally.
