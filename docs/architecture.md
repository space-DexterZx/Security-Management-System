# Architecture & Integration Details

## Goals
- Digitize paper-based security operations registers for NextGen Shield.
- Support multiple clients and sites with clear data isolation.
- PHP-centric UI (easy for field officers to use on browsers).
- Java services for reporting, PDF output, background automation.
- Clean integration points between the two.

## Technology Decisions
- **Database**: Single MySQL database. Row-level security via `site_id` filtering + user_sites assignments. Simple and sufficient for start.
- **PHP Application**:
  - No heavy framework for MVP (fast to iterate).
  - Bootstrap 5 via CDN for responsive UI.
  - Vanilla JS + minimal jQuery if needed.
  - File uploads stored on disk under php-app/uploads/ with DB metadata.
- **Java Spring Boot**:
  - Standalone service (port 8080 recommended).
  - Exposes REST endpoints.
  - Uses Spring Data JPA + MySQL connector to read data when needed.
  - PDF generation using iText, OpenPDF or Apache PDFBox.
  - @Scheduled jobs for nightly reports.
- **Communication**:
  1. Primary: Shared MySQL (fast for CRUD).
  2. Service calls: PHP → Java via HTTP POST/GET when triggering report generation or future heavy work.
  3. Future: Could add RabbitMQ or simple queue if async needed.

## Data Flow Example (Daily Occurrence)
1. Officer logs into PHP web app (selects site).
2. Fills "New Daily Occurrence" form → PHP inserts into daily_occurrence_logs + handles uploads.
3. Officer clicks "Generate Shift Report (PDF)" → PHP calls Java endpoint `/api/reports/daily-occurrence?logId=123`.
4. Java queries the log + attachments, builds nice PDF, stores it, returns download link or streams it.
5. PHP shows the generated PDF to the user.

## Security Considerations (MVP)
- Passwords: password_hash() in PHP.
- All data entry filtered by user's allowed sites.
- Simple session-based login.
- Uploads validated (type + size).
- Later: CSRF, rate limiting, HTTPS, proper password reset.

## Extending Later
- Add Visitor register (very similar table).
- Formal incidents as separate workflow table linked to occurrences.
- Equipment handover module.
- SMS alerts (use Java or a PHP library + gateway; store phone numbers already in schema).
- Mobile PWA or separate React Native (talks to same APIs).
- Client portal views.

See README.md for folder layout and quick start.
