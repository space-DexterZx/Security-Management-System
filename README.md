# NextGen Shield - Security Operations Monitoring System

**Complete Documentation**: See [docs/DETAILED_SYSTEM_DOCUMENTATION.md](docs/DETAILED_SYSTEM_DOCUMENTATION.md) for every technical detail, architecture, DB schema, UI components, usage, and code walkthrough.

**Tech Stack**: PHP (web UI & forms) + Java Spring Boot (services, reports, jobs) + MySQL + HTML/CSS/JS (Bootstrap 5 + custom professional styling)

This system digitizes the key paper registers used by NextGen Shield security personnel across multiple client sites (schools, factories, events, etc.).

## Quick Overview
- **MVP Focus**: Daily Occurrence logs, Mail/Parcel registers, Complaints system.
- **Multi-tenant**: Clients → Sites with row-level security.
- **Role-Based**: Field officers have limited views. Management roles (Chairman, Deputy Manager, HR Manager) have **full visibility** across everything.
- **Professional UI**: Custom styling, dark mode toggle, searchable/sortable tables, logo, responsive design.
- **Extensible**: Easy to add new management users and future modules (Visitors, full Incidents, etc.).

### Visual Previews
![Login](docs/screenshots/login.png)
![Management Dashboard](docs/screenshots/management-dashboard.png)
![Complaints Page](docs/screenshots/complaints.png)
![HR Dashboard](docs/screenshots/hr-dashboard.png)

## Key Features
- Digital logging with attachments (photos/PDFs)
- Global management dashboards with KPIs
- Live search + column sorting on data tables
- Role-specific experiences
- Dark mode (persistent + system-aware)
- Site filtering for non-management + "All Sites" for managers
- Auto serial generation for parcels/mail

See the detailed documentation linked above for full feature lists, screenshots descriptions, and implementation details.

## High-Level Architecture

```
Users (Browser - desktop/mobile)
         |
         v
   PHP Web Application (Apache/Nginx or php -S)
   - HTML/JS forms (Bootstrap)
   - Authentication + RBAC (Officer / Supervisor / Admin / Client)
   - CRUD for logs
   - Search & filters (by site, date, officer, keyword)
   - Photo uploads
   - Calls Java services for heavy operations
         |
         +-------------------+
         |                   |
         v                   v
   MySQL Database     Java Spring Boot Services (port 8080)
   - Central store     - REST APIs (e.g. /api/reports/generate)
   - Row-level site    - PDF generation (daily occurrence summary)
     scoping           - Scheduled jobs (Spring @Scheduled)
                       - Future: email/SMS triggers, analytics
```

### Component Integration Strategy
- **Shared DB**: Both apps read/write MySQL (simple and reliable starting point).
- **API Integration**: PHP uses cURL / Guzzle-lite to call Java REST endpoints when:
  - Generating PDF reports
  - Triggering daily summary jobs
  - Future complex processing
- **File attachments**: Stored in `php-app/uploads/` (or shared volume). Java can read them for PDF embedding.
- **Loose coupling**: Most operations work in PHP alone. Java adds value for polished outputs + automation.

## Project Structure

```
Security-Management-System/
├── README.md
├── CHANGELOG.md
├── CONTRIBUTING.md
├── docs/
│   ├── DETAILED_SYSTEM_DOCUMENTATION.md   # The complete guide
│   ├── USER_GUIDE.md
│   ├── architecture.md
│   ├── design-system.md
│   └── screenshots/                       # UI previews
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── update_dev_passwords.php
├── php-app/                               # Main web application
│   ├── public/
│   │   ├── assets/                        # CSS, logo, etc.
│   │   └── index.php
│   ├── src/
│   │   ├── includes/                      # Reusable layout & auth
│   │   └── views/                         # All pages & dashboards
│   └── config/db.php
├── java-services/                         # Spring Boot backend (stubs)
│   └── ...
├── shared/
└── .gitignore
```

## Getting Started (Development)

### Prerequisites
- PHP 8.1+
- MySQL 8+
- Java 17+ (you have JDK 25)
- Maven (for Java)
- Web server (or use `php -S localhost:8000 -t php-app/public`)

### 1. Database
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql   # sample clients, sites, users
```

### 2. PHP App
```bash
cd php-app/public
php -S localhost:8000
# Visit http://localhost:8000
# Default login (from seed): officer1 / officer123, chairman / chairman, deputy / deputy, hr_manager / hr_manager, admin / admin123
```

### 3. Java Services
```bash
cd java-services
./mvnw spring-boot:run     # or mvn spring-boot:run
# Runs on http://localhost:8080
```

PHP can be configured to point to `http://localhost:8080` for service calls.

## Roles & Access
- **Officer**: Enter data for their assigned site(s), view own logs
- **Supervisor / OIC**: View + approve across assigned sites, search history
- **Chairman / Deputy Manager / HR Manager**: Dedicated dashboards with **full visibility** across ALL sites, incidents, complaints, and logs
- **Management (General)**: Same full access as above (for future roles)
- **Admin**: Full system access + user management

### Professional UI/UX
- Modern custom styling with professional navy/blue theme
- Full **dark mode** support (toggle in top navbar)
- Searchable & sortable tables on Complaints, Daily Logs, Mail/Parcel, and dashboards
- Consistent navigation with logo, icons, and user menu
- Responsive design with polished cards, forms, and status badges

### Adding New Management Users
Go to **Manage Users** (only visible to management roles) from the nav. You can add:
- Chairman, Deputy Manager, HR Manager, or a generic "Management" role.
- New users instantly get company-wide visibility of incidents, complaints, daily logs, etc.

### Key Management Features
- Different dashboards per management level
- All incidents (flagged daily logs) visible globally
- Dedicated Complaints module visible to management
- "View All Sites" mode (no site filtering)

## Current Status (as of latest build)

✅ Fully functional PHP web application with professional UI/UX
✅ Multi-role dashboards (Chairman, Deputy Manager, HR Manager + unified)
✅ Searchable and sortable tables across key modules
✅ Dark mode + custom professional styling
✅ Complete multi-site, multi-client support
✅ MySQL schema + rich seed data
✅ Java Spring Boot services skeleton (health + report endpoints + scheduled jobs ready)
✅ Comprehensive documentation (see docs/ folder)

**Note**: This is a solid MVP. Java PDF/report generation and some advanced workflows are stubbed for future implementation.

## Documentation
- **[DETAILED_SYSTEM_DOCUMENTATION.md](docs/DETAILED_SYSTEM_DOCUMENTATION.md)** — Complete technical reference covering every detail (architecture, full DB schema explanation, code walkthroughs, UI/UX implementation, roles, security, etc.)
- [docs/USER_GUIDE.md](docs/USER_GUIDE.md) — Practical end-user guide by role
- [docs/architecture.md](docs/architecture.md) — System architecture and integration
- [docs/design-system.md](docs/design-system.md) — UI design system, colors, components
- [CHANGELOG.md](CHANGELOG.md) — Version history
- [CONTRIBUTING.md](CONTRIBUTING.md) — How to contribute

### Visual Previews
![Login](docs/screenshots/login.png)
![Management Dashboard](docs/screenshots/management-dashboard.png)
![Complaints Page](docs/screenshots/complaints.png)
![HR Dashboard](docs/screenshots/hr-dashboard.png)

## How to Run (Development)

### 1. Database (one time)
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

### 2. Start PHP App
```bash
cd "Desktop/My project/NextGenShield-Security-Ops/php-app/public"
php -S localhost:8000
# Open http://localhost:8000
```

### 3. Start Java Services (in another terminal)
```bash
cd "Desktop/My project/NextGenShield-Security-Ops/java-services"
# First time: mvn clean install   (or ./mvnw if wrapper exists)
mvn spring-boot:run
# Java API available at http://localhost:8080/api/health
```

### PHP ↔ Java Integration
- Currently PHP does all data entry.
- Java endpoints are prepared at `/api/reports/*`
- To call from PHP (example in future controller):
  ```php
  $ch = curl_init('http://localhost:8080/api/reports/daily-occurrence');
  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['logId' => $id]));
  ...
  ```

Update DB credentials in:
- php-app/config/db.php
- java-services/src/main/resources/application.properties

## Extending the System
- Add more registers (Visitors is almost identical to mail_parcel)
- Implement real PDF in Java ReportService using OpenPDF
- Add role-based UI restrictions
- Add SMS (use phone numbers already captured) via Java or PHP
- Full incident workflow

See docs/architecture.md for more.

## Notes from Original Processes
- Daily Occurrence: Date/time, weather, observations, incident flag, sign-off/handover notes
- Mail/Parcel: Serial (monthly reset), in/out, sender/recipient, description, tracking, security check result, signatures
- All entries are site-specific and need good audit (who entered, when)

For any questions or to change scope, reply in this chat.
