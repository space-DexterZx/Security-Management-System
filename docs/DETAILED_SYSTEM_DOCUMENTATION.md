# NextGen Shield - Security Operations Monitoring System
## Complete Technical and User Documentation

**Version**: MVP v1.0 (as of latest commit)  
**Repository**: https://github.com/space-DexterZx/Security-Management-System  
**Purpose**: Digitize and centralize security operations registers, logs, complaints, and management oversight for NextGen Shield (Private) Limited.

## Screenshots

### Login Page
![Login Screen](screenshots/login.png)

### Management Dashboard (Chairman/Deputy/HR unified view)
![Management Dashboard](screenshots/management-dashboard.png)

### Complaints Management
![Complaints Page](screenshots/complaints.png)

### HR Manager Dashboard
![HR Dashboard](screenshots/hr-dashboard.png)

---

## 1. Executive Summary / Business Context

This system replaces traditional paper-based registers used by security personnel at client sites (schools, factories, events, etc.).

### Core Problems Addressed (from original operational documents)
- Daily Occurrence Registers (DOR): Recording shift activities, observations, and incidents.
- Mail / Parcel Registers: Tracking incoming/outgoing correspondence and packages with security checks.
- Visitor logs, Gate passes, Duty Handovers, Incident Reports (partially covered).
- Need for multi-site, multi-client visibility for HQ/management.

**Key Innovation**: Role-based access where field officers have limited site view, while **Chairman, Deputy Manager, and HR Manager** have **full visibility** across all data for oversight, compliance, and decision-making.

The system supports:
- Real-time digital logging
- Attachments (photos/PDFs for evidence)
- Searchable history
- Management dashboards tailored per role
- Extensible user management for future management personnel

---

## 2. Features (Implemented in Current MVP)

### Core Modules
1. **Daily Occurrence Logging** (`daily_occurrence_logs`)
   - Log date, shift (morning/evening/night/day), weather
   - Free-text observations
   - Incident flag + summary
   - Sign-off support (future)
   - Photo/PDF attachments

2. **Mail & Parcel Register** (`mail_parcel_logs`)
   - Type: mail or parcel
   - Direction: in/out
   - Auto-generated monthly serial numbers
   - Sender/Recipient, phone, description, tracking
   - Security check result, disposition

3. **Complaints Module** (`complaints`)
   - Reported by internal user or external (name/phone/email)
   - Category, priority (low/medium/high/critical), description
   - Status workflow (open → investigating → resolved/closed)
   - Assignment to users
   - Full visibility to all management roles

4. **Attachments System**
   - Linked to daily logs or mail/parcel via `related_type` + `related_id`
   - Stored in `php-app/uploads/`

### User Management & Roles
- **Roles** (ENUM in DB):
  - `officer`: Site-limited data entry
  - `supervisor`: Site oversight
  - `chairman`, `deputy_manager`, `hr_manager`: Full global visibility + dedicated dashboards
  - `admin`: Full access + user management
  - `client_viewer`, `management`: Extensible

- **Access Control** (in `auth.php`):
  - `is_management()`: Full access to all sites/data
  - `get_allowed_sites()`: Role-based site filtering
  - Simple session-based auth with dev password fallbacks

- **Add Users**: Management-only page to create new management personnel instantly.

### Dashboards (Role-Specific)
- **Officer/Supervisor Dashboard**: Site-specific recent logs, quick entry.
- **Unified Management Dashboard**: KPIs (sites, open complaints, incidents, logs), recent flagged items, global activity.
- **Chairman Dashboard**: Strategic overview (includes management view).
- **Deputy Manager Dashboard**: Operational focus.
- **HR Manager Dashboard**: People-focused (guard behaviour, complaints).

### UI/UX Features (Professional Overhaul)
- Custom CSS with CSS variables for theming.
- **Dark Mode**: Toggle in navbar, persistent, system-aware.
- **Logo**: Custom SVG shield in navbar and login.
- **Tables**: Search/filter inputs + column sorting (JS).
- Responsive Bootstrap 5 + custom polish (cards with shadows/hover, professional navbar, badges).
- Consistent navigation with icons (Bootstrap Icons).
- Reusable layout includes (`head.php`, `navbar.php`, `footer.php`).

### Other
- Multi-site switching (officers limited; management can view "All Sites").
- Basic audit potential via `activity_logs` table (not fully wired).
- Dev logins pre-seeded.

**Not Yet Implemented** (MVP scope):
- Real PDF generation (Java stubs ready).
- Formal full Incident workflow.
- Visitor/Gate Pass/Key registers.
- SMS/Email notifications.
- Advanced RBAC, CSRF, production auth.
- Client self-service portal.

---

## 3. Technology Stack & Architecture

### Stack
- **Frontend/Web**: PHP 8+ (vanilla, no heavy framework), Bootstrap 5 + custom CSS, Vanilla JS.
- **Backend Services**: Java 17+ / Spring Boot 3 (Maven).
- **Database**: MySQL 8+ (utf8mb4).
- **Assets**: SVG logo, custom CSS/JS in `php-app/public/assets/`.

### Architecture Overview
```
Browser (Desktop/Mobile)
    ↓
PHP Web App (public/index.php as router)
    ├── Layout: head + navbar + views
    ├── Auth: session-based (auth.php)
    ├── CRUD: direct PDO to MySQL
    └── Calls Java (future cURL for reports)
            ↓
      MySQL (single DB, site_id scoping)
            ↑
Java Spring Boot (port 8080)
    ├── REST Controllers (/api/reports)
    ├── Scheduled Jobs (@Scheduled)
    └── (Planned: PDF gen with OpenPDF, JPA)
```

**Integration**:
- Shared MySQL is primary.
- PHP does most work.
- Java for heavy/reporting tasks (currently stubbed).

**Site Scoping**:
- Most tables have `site_id`.
- Management bypasses filters.
- `user_sites` join table for assignments.

### Database Schema (Detailed)

See `database/schema.sql` for exact DDL.

**Core Tables**:

1. **clients** & **sites** (multi-tenant hierarchy)
   - Clients own sites.
   - Sites have short codes (e.g., LNNB).

2. **users** + **user_sites**
   - Rich roles enum.
   - `default_site_id`, assignments.

3. **daily_occurrence_logs**
   - Shift-based logging.
   - `has_incident` flag for quick highlighting.

4. **mail_parcel_logs**
   - Serial auto-generation in app (monthly reset).

5. **attachments**
   - Polymorphic linking (`related_type`, `related_id`).

6. **complaints**
   - Full workflow fields + assignment.

7. **activity_logs** (future audit trail).

**Indexes**: Optimized for site+date queries and status.

**Seed Data**: Sample clients (Lyceum, Ariya Foods), sites, users, sample logs/complaints.

---

## 4. Code Structure & Key Components

### PHP App (`php-app/`)
- `public/index.php`: Central router + auth gate + site context.
- `src/includes/`:
  - `auth.php`: All auth functions (`require_login`, `is_management`, `get_allowed_sites`, etc.).
  - `head.php`: Common `<head>` + Bootstrap + custom CSS + icons.
  - `navbar.php`: Professional responsive nav with role-aware links, dark toggle, user dropdown, logo.
  - `footer.php`: Bootstrap JS + theme toggle JS + table filter/sort helpers.
- `src/views/`:
  - `login.php`: Styled login with demo accounts.
  - `dashboard.php`: Officer view.
  - `dashboards/management.php`: Core full-visibility dashboard (KPIs + tables).
  - Role-specific wrappers (chairman.php etc.).
  - `daily_occurrence.php`, `mail_parcel.php`, `complaints.php`, `manage_users.php`.
- `config/db.php`: PDO connection (update credentials).
- `public/assets/`: `css/custom.css` (full theme + dark mode), `img/logo.svg`.

**Styling Highlights** (custom.css):
- CSS custom properties for easy theming.
- Dark mode via `[data-theme="dark"]`.
- Professional cards, tables, forms.
- Responsive utilities.

### Java Services (`java-services/`)
- `pom.xml`: Spring Boot + JPA + MySQL + OpenPDF.
- `NgsSecurityServicesApplication.java`: Main + `@EnableScheduling`.
- Controllers:
  - `HealthController`: `/api/health`
  - `ReportController`: `/api/reports/daily-occurrence` (POST/GET stubs).
- Services:
  - `ReportService.java` (stub for PDF logic).
  - `ScheduledJobs.java` (cron examples for summaries).
- `application.properties`: DB config, report storage path.

**Current Status of Java**: Stubs ready for implementation. PHP does not yet actively call them in production flows.

### Database Scripts
- `schema.sql`: Full DDL with comments.
- `seed.sql`: Demo data + users (passwords: officer123 etc.).
- `update_dev_passwords.php`: Helper to hash real passwords.

---

## 5. UI/UX Details & Design System

See `docs/design-system.md` for full spec.

**Key Screens**:
- **Login**: Clean centered card, demo accounts listed.
- **Dashboards**: KPI cards (sites, complaints, incidents, logs), recent tables.
- **Data Entry**: Modals with forms for logs/complaints/parcels.
- **Management Views**: Global tables with filters.
- **Navigation**: Icon-rich, role-conditional, "All Sites" button for managers.
- **Dark Mode**: Complete theme switch.

**Technical UX Features**:
- Client-side table filtering and sorting (reusable JS).
- Responsive (mobile-friendly tables/forms).
- Professional feedback (alerts, badges for priority/status/incident).

---

## 6. Security & Access Control

- Session-based (no JWT yet).
- Password hashing (`password_hash` + verify).
- Role checks on routes and data queries.
- Site filtering enforced in PHP (bypassed only for management).
- Upload validation (basic).
- **Recommendations for Production**: Add HTTPS, CSRF tokens, rate limiting, proper password reset, input sanitization, prepared statements (already using PDO).

---

## 7. Setup & Installation (Complete Guide)

### Prerequisites
- PHP ≥ 8.1, MySQL ≥ 8, Java ≥ 17, Maven.
- Git (for repo).

### Step-by-Step

1. Clone repo:
   ```bash
   git clone git@github.com:space-DexterZx/Security-Management-System.git
   cd Security-Management-System
   ```

2. Database:
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```

3. Configure DB:
   - Edit `php-app/config/db.php`
   - Edit `java-services/src/main/resources/application.properties`

4. Run PHP (from project root):
   ```bash
   cd php-app/public
   php -S localhost:8000
   ```
   Visit http://localhost:8000

5. Run Java (separate terminal):
   ```bash
   cd java-services
   mvn spring-boot:run
   ```

6. Login examples:
   - officer1 / officer123 (limited)
   - chairman / chairman (full access + dark mode toggle)

**Note on Passwords**: Seed uses placeholder hashes. Use `database/update_dev_passwords.php` to set proper bcrypt hashes.

---

## 8. Usage Guide by Role

**Officer**:
- Select site (if multiple).
- Log daily observations via form (with optional photo).
- View own site's recent entries.

**Management (Chairman/Deputy/HR)**:
- See global KPIs and all recent data.
- Filter/sort/search tables.
- Log complaints.
- Add new management users.
- Switch to "All Sites" view.
- Toggle dark mode for preference.

**Admin**:
- Same as management + full user creation.

---

## 9. Java Integration & Future Backend

Java is designed for:
- Heavy reporting/PDF generation.
- Scheduled tasks (daily summaries).
- Potential analytics or notifications.

Current endpoints are placeholders. To implement real PDF:
- Add Spring Data JPA repositories.
- Use OpenPDF to generate from DB data + attachments.
- Return file path or byte stream.

PHP can call via cURL when ready.

---

## 10. Known Limitations & Roadmap

**Current Limitations**:
- No production-grade authentication (use dev helper).
- Java reporting is stub (no real PDFs).
- Limited validation and error handling.
- No audit logging wired in UI.
- Single server assumption (no clustering).

**Planned / Easy Extensions**:
- Full Visitor register.
- Formal incident investigation workflow.
- PDF generation + download buttons.
- Scheduled email reports.
- Better RBAC and permissions matrix.
- Client portal views.
- Mobile PWA or native app.
- Integration with existing tools.

---

## 11. Development Notes

- **No heavy frameworks**: Fast iteration for MVP.
- **Shared DB strategy**: Simple but effective.
- **Custom CSS approach**: Themeable via variables (easy dark mode).
- **Table JS**: Pure vanilla for zero dependencies.
- Git history shows evolution from basic Bootstrap to polished professional UI.

---

## 12. Code Structure Deep Dive

### PHP Application (`php-app/`)
- **public/index.php**: Single entry point router. Handles login/logout, site context, role-based view routing.
- **src/includes/**:
  - `auth.php`: Session management, role checks (`is_management()`, `get_allowed_sites()`), login helpers.
  - `head.php`: Common HTML head with Bootstrap 5, Icons, custom CSS.
  - `navbar.php`: Dynamic nav with role-aware links, logo (SVG), dark mode toggle, user dropdown.
  - `footer.php`: JS bundle + theme toggle logic + reusable table filter/sort functions.
- **src/views/**: All UI pages. Use modern Bootstrap + custom classes. Many include search inputs and modals.
- **public/assets/**: `css/custom.css` (full design system with dark mode vars), `img/logo.svg`.
- **config/db.php**: PDO connection (update for production).

### Java Backend (`java-services/`)
- Spring Boot app with REST controllers.
- Currently provides stub endpoints for future report generation.
- `ScheduledJobs.java` demonstrates cron-based tasks.
- Designed for loose coupling: PHP can call via HTTP when needed.

### Key Design Patterns
- Role-based access control (RBAC) via PHP functions.
- Multi-tenancy via site_id scoping.
- Component-based UI with reusable includes.
- CSS custom properties for theming.

## 13. Credits & Original Requirements

Built based on operational documents from NextGen Shield (Daily Occurrence procedures, registers, incident examples, etc.).

For questions or contributions, open issues on GitHub.

**This document reflects the system as of the latest professional UI/UX overhaul commit.**