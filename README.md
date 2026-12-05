<p align="center">
  <img src="moodle/public/theme/nisda/pix/logo.png" alt="Nigeria Immigration Service Crest" width="110" />
</p>

<h1 align="center">NIS Digital Academy (NIS-DA)</h1>

<p align="center">
  <strong>Official Enterprise Learning Management System for the Nigeria Immigration Service</strong><br/>
  <em>Excellence in Service Begins with Continuous Learning</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Moodle-5.1.10-207027?style=flat-square" alt="Moodle 5.1.10" />
  <img src="https://img.shields.io/badge/PHP-8.4-103E23?style=flat-square" alt="PHP 8.4" />
  <img src="https://img.shields.io/badge/PostgreSQL-18-207027?style=flat-square" alt="PostgreSQL 18" />
  <img src="https://img.shields.io/badge/Courses-10%20Full%20Programmes-103E23?style=flat-square" alt="10 Courses" />
  <img src="https://img.shields.io/badge/Security-OWASP%20Hardened-207027?style=flat-square" alt="OWASP Hardened" />
</p>

---

## Overview

**NIS Digital Academy (NIS-DA)** is the dedicated digital learning, rank-based training, examination, and certification platform for **Nigeria Immigration Service (NIS)** personnel across Service Headquarters, Zonal Commands, State Commands, Passport Offices, and Border Formations.

Built on **Moodle 5.1.10 (`MOODLE_501_STABLE`)** with **PostgreSQL 18** and a bespoke **`theme_nisda`** institutional theme (alongside a companion Laravel 13 enterprise portal in the root directory), NIS-DA delivers structured officer development, verifiable compliance tracking, downloadable PDF manuals, playable video briefings, practical assignments, and strict pass-to-progress assessments.

---

## Key Features

- **Custom `theme_nisda` Institutional Theme**:
  - Official NIS Green (`#207027` / `#103E23`) visual identity with responsive Desktop, Tablet, and Mobile layouts.
  - Full-bleed automatic 5-photo hero slideshow featuring official Nigeria Immigration Service Headquarters, Reception, Auditorium, and Training Complex photography.
  - Branded split-screen **Login** and **New Account Registration** pages with password visibility toggle and compact mobile header.
  - Dynamic Moodle-powered Course Catalogue, Live Virtual Classes, Training Statistics, and interactive FAQ accordion.
- **Officer Identity & Rank Structure**:
  - Strict **5-Digit Numeric Officer Service Number** username validation (`^[0-9]{5}$`, client-side + server-side) preserving leading zeroes.
  - Official **NIS Rank** profile dropdown and system cohorts covering all ranks from **Comptroller General of Immigration (CGI)** down to **Immigration Assistant III (IA-III)**, plus Command / Formation / Directorate mapping.
- **Comprehensive 4-Module Courses, PDFs & Strict Pass Gating**:
  - **10 complete courses** across **6 NIS Directorates**, each containing a structured Syllabus, Faculty Q&A Forum, **Comprehensive Downloadable PDF Study Manual** (generated via TCPDF), Playable HTML5 Video Briefing, Applied NIS Operational Case Study, Practical Assignment (`mod_assign`), **3 Section Topic Quizzes**, and a **6-Question Formal Certification Assessment** (`70%` Gradebook pass mark).
  - **Sequential Pass-to-Progress Gating**: Officers must pass each module's topic quiz (`>= 70%`) to unlock the next module, and satisfy course completion prerequisites to advance across training tracks.
- **Enterprise OWASP Security Hardening**:
  - Parameterized PostgreSQL queries (SQL injection protection), strict output escaping (XSS protection), CSRF `logintoken` enforcement, `HttpOnly` + `SameSite=Lax` cookies, 5-attempt Brute-Force Account Lockout, SSRF IP-range blocking, Profile Enumeration Protection, Web Cron DoS block, and full OWASP HTTP Security Headers (`X-Frame-Options`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, `CSP`).

---

## Provisioned NIS-DA Curriculum (10 Courses)

| Code | Course Title | Directorate / Category | Modules & Assessments |
| :--- | :--- | :--- | :--- |
| `NIS-CRS-001` | Institutional Border Control & Passports Procedure | Border Management & Operations | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-002` | Institutional Cybersecurity & Data Privacy Awareness | Cybersecurity & Data Governance | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-003` | Anti-Human Trafficking & Smuggling Enforcement | Counter-Trafficking & Investigation | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-004` | Immigration Officers Ethics & Code of Conduct | Ethics & Professional Conduct | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-005` | AI + Blockchain Integration: Strategic Modernization for NIS *(ASI-2 GW Dagogo)* | Cybersecurity & Data Governance | 4 Modules · 2 PDFs (Manual + Slides) · Assignment · 4 Quizzes |
| `NIS-CRS-006` | Enhanced e-Passport Issuance, Biometrics & Document Forensics | Passport & Visa Administration | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-007` | Nigerian Visa Policy (NVP) & e-Visa Adjudication Protocols | Passport & Visa Administration | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-008` | Border Intelligence, Risk Profiling & Watchlist Operations | Counter-Trafficking & Investigation | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-009` | ECOWAS Protocol on Free Movement & Regional Border Cooperation | Border Management & Operations | 4 Modules · PDF Manual · Assignment · 4 Quizzes |
| `NIS-CRS-010` | Command Leadership, Discipline & Strategic Resource Management | Leadership & Command Management | 4 Modules · PDF Manual · Assignment · 4 Quizzes |

---

## Repository Structure

```text
nis-lms/
├── moodle/                                      # Primary Moodle 5.1.10 NIS-DA Platform
│   ├── config-example.php                       # Hardened configuration template (copy to config.php)
│   ├── admin/cli/
│   │   ├── seed_nisda.php                       # Theme activation, profile fields, NIS rank cohorts & accounts
│   │   ├── seed_10_courses.php                  # 10 NIS courses, study notes, video briefings & quizzes
│   │   ├── upgrade_courses_robust.php           # 4-module syllabi, Q&A forums, case studies, assignments & exams
│   │   ├── add_pdfs_section_quizzes_gating.php  # TCPDF study manuals, section quizzes & >=70% pass gating
│   │   └── harden_security.php                  # Enterprise OWASP / Moodle security hardening
│   └── public/
│       ├── .htaccess                            # Production Apache security rules & OWASP headers
│       ├── login/signup_form.php                # 5-digit numeric Officer Service Number validation
│       └── theme/nisda/                         # Custom NIS Digital Academy Boost child theme
│           ├── classes/frontpage_data.php       # Live Moodle API data provider
│           ├── layout/                          # Custom frontpage.php & login.php layouts
│           ├── templates/                       # Mustache templates (landing, login, navbar)
│           ├── scss/                            # NIS Green (#207027 / #103E23) stylesheets
│           └── pix/                             # Official NIS crest logo & building photographs
├── app/, database/, resources/, routes/, tests/ # Companion Laravel 13 NIS-DA Enterprise Portal
└── README.md
```

---

## Local Setup & Deployment

### Prerequisites
- **PHP 8.4+** with `pgsql`, `pdo_pgsql`, `intl`, `soap`, `sodium`, `gd`, `zip`, `mbstring`, `xml`, `exif` (`max_input_vars >= 5000`, `memory_limit >= 512M`)
- **PostgreSQL 15+** (tested on PostgreSQL 18)

### 1. Configure Database & Moodle
```bash
# 1. Create PostgreSQL database
psql -U postgres -c "CREATE DATABASE nisda_moodle WITH ENCODING 'UTF8';"

# 2. Copy config template and set your PostgreSQL password & dataroot path
cp moodle/config-example.php moodle/config.php

# 3. Create moodledata directory outside webroot
mkdir moodledata
```

### 2. Provision NIS-DA Curriculum, PDFs & Security Hardening
```bash
php -d max_input_vars=5000 moodle/admin/cli/seed_nisda.php
php -d max_input_vars=5000 moodle/admin/cli/seed_10_courses.php
php -d max_input_vars=5000 moodle/admin/cli/upgrade_courses_robust.php
php -d max_input_vars=5000 moodle/admin/cli/add_pdfs_section_quizzes_gating.php
php -d max_input_vars=5000 moodle/admin/cli/harden_security.php
php -d max_input_vars=5000 moodle/admin/cli/build_theme_css.php --themes=nisda
```

### 3. Run Locally
```bash
php -d max_input_vars=5000 -d memory_limit=512M -S 127.0.0.1:8080 -t moodle/public
```
Open `http://127.0.0.1:8080/` in your browser.

> **Production Note**: Configure Apache/Nginx with `moodle/public` as the document root over **HTTPS (TLS 1.2/1.3)**, set `$CFG->cookiesecure = true` in `moodle/config.php`, rotate all default passwords, and restrict PostgreSQL to `localhost` or a private VLAN.

---

## Institutional Attribution

- **Institution**: Nigeria Immigration Service (NIS) — [https://immigration.gov.ng/](https://immigration.gov.ng/)
- **Directorate**: ICT & Training Directorate — NIS Digital Academy (NIS-DA)
- **Headquarters**: Umar Musa Yar'Adua Expressway, Airport Road, Sauka, Abuja, FCT, Nigeria
