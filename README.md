# Polimore — Public HTML Portal

![PHP](https://img.shields.io/badge/PHP-7%2B%20%2F%208%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%20%2F%20MySQLi-4479A1?logo=mysql&logoColor=white)
![Multilingual](https://img.shields.io/badge/i18n-Multilingual-2ea44f)
![Status](https://img.shields.io/badge/Active%20Since-2003-blue)

A **central web hub and multilingual portal** built on a custom PHP core framework.  
The primary purpose of this repository (`public_html`) is to **connect, showcase, and provide unified access to all of Ferdi Tekin's independent software, web, and engineering projects** from a single entry point.

---

## Table of Contents

- [Overview](#overview)
- [Connected Projects](#connected-projects)
- [Key Features](#key-features)
- [Screenshots](#screenshots)
- [Repository Structure](#repository-structure)
- [Tech Stack & Libraries](#tech-stack--libraries)
- [Configuration & Setup](#configuration--setup)
- [Deployment & Engagement Models](#deployment--engagement-models)
- [Platform Note (Windows)](#platform-note-windows)
- [Author & Contact](#author--contact)

---

## Overview

`public_html` serves as the gateway to a broader ecosystem of interdisciplinary platforms developed continuously since **2003**. Rather than operating as a standalone application, this site links together specialized web applications, calculation engines, and visual/geospatial workspaces—all powered by a shared, self-developed core architecture with multilingual publishing support.

---

## Connected Projects

| # | Project | Directory / Scope | Status | Description |
| :- | :--- | :--- | :---: | :--- |
| 1 | **Hyper Plane Development Studio** | `~/Hyper Plane Development Studio` *(DOWNLINK, UPLINK, Global)* | — | External workspace linked from the portal ecosystem |
| 2 | **Geospatial Space Graphics** | `~/Geospatial Space Graphics` *(DOWNLINK, UPLINK, Global)* | — | External geospatial and graphics workspace linked from the portal ecosystem |
| 3 | **Multilingual Web Platforms / Frameworks** | `./` *(root `public_html`)* | Complete | Core portal hub connecting all projects with multi-format publishing |
| 4 | **MTBF Reliability Calculation Systems** | `./mtbf/` | Active | MTBF, FIT, COST, Fault Tree, Event Tree, and PFTA analysis system (includes `MTBFCalc.exe` Windows client) |
| 5 | **REFUND Tax Redemption** | `./refund/` | Complete | Airport invoice, customs, field operations, and dealer tax-refund control system |
| 6 | **TRANSPORT Contracted Transportations Agreement** | `./transport/` | Pending | Contracted student, public/private staff, tour, and fleet transportation management system |
| 7 | **SHOPPING Basket** | `./shopping/` | Complete | E-commerce catalog, shopping cart, search, and admin management module |

> **Database files:** Please contact the author directly to request the SQL/database schema files required to run the database-backed modules.

---

## Key Features

- **Centralized Project Hub:** Single landing portal linking together all sub-platforms, documentation PDFs, and desktop utilities.
- **Multilingual Publishing Infrastructure:** Built-in language switching across modules (e.g., `tr`, `en`, `us` at the root and in `transport/`; expanded locales `de`, `es`, `fr`, `it`, `jp` in `mtbf/`; `tr`/`xen` in `refund/`).
- **Multi-Format Content Export:** Dynamic rendering in multiple output formats via URL parameters (`?P=...`):
  - Standard **HTML**
  - **PDF** generation (via **Dompdf**)
  - **RSS / XML** feeds
  - **Print-friendly** views
  - **XHTML** downloads
- **Custom Visualization & Utilities:** Includes the custom `primeVectorClass` library for prime number vector graphing (2D/3D, color & monochrome), barcode image scripts, and PHPMailer integration for email workflows.
- **Included Documentation & Binaries:**
  - `Base Protocol of The Space.pdf`
  - `mtbf/MTBF Calculator (Business).pdf` & `mtbf/MTBF.Calculator.pdf`
  - `refund/REFUND (Business).pdf`
  - `MTBFCalc.exe` (Windows access interface for the MTBF system)

---

## Screenshots

> Replace the text placeholders below with your screenshot file paths and descriptions.

### 1. Main Portal (`public_html`)
- `[SCREENSHOT PLACEHOLDER — Portal Home Page: Insert image path and description here]`
- `[SCREENSHOT PLACEHOLDER — Portal Navigation / Project Links: Insert image path and description here]`

### 2. MTBF Reliability Calculation Systems (`/mtbf`)
- `[SCREENSHOT PLACEHOLDER — MTBF Interface: Insert image path and description here]`

### 3. REFUND Tax Redemption (`/refund`)
- `[SCREENSHOT PLACEHOLDER — REFUND Interface: Insert image path and description here]`

### 4. TRANSPORT Contracted Transportations (`/transport`)
- `[SCREENSHOT PLACEHOLDER — TRANSPORT Interface: Insert image path and description here]`

### 5. SHOPPING Basket (`/shopping`)
- `[SCREENSHOT PLACEHOLDER — SHOPPING Interface: Insert image path and description here]`

---

## Repository Structure

```text
public_html/
├── index.php                  # Main portal router (HTML / PDF / RSS / Print / XHTML)
├── sitemap.php / sitemap.xml  # SEO sitemap generator & feeds
├── MTBFCalc.exe               # Windows client interface for MTBF
├── Base Protocol of The Space.pdf
├── img/                       # Templates, CSS stylesheets, fonts, sponsor assets
├── include/                   # Core framework libraries
│   ├── libpage.php            # Portal config ($template, $HOSTNAME) & menu engine
│   ├── liburl.php             # URL parameter encoding/decoding
│   ├── pages.php              # Multilingual page definitions
│   ├── dompdf/                # PDF rendering library
│   └── primeVectorClass/      # Custom vector graphing classes (2D / 3D)
├── lang/                      # Language packs (tr.php, en.php, us.php)
├── mtbf/                      # MTBF Reliability Calculation Systems
├── refund/                    # REFUND Tax Redemption System
├── shopping/                  # SHOPPING Basket & admin panel
└── transport/                 # TRANSPORT Contracted Transportations System
```

---

## Tech Stack & Libraries

- **Backend:** PHP (custom core framework, strict typing in `index.php`)
- **Database:** MySQL / MariaDB via `mysqli`
- **Frontend:** HTML, XHTML, CSS, JavaScript
- **Bundled Libraries:**
  - [Dompdf](https://github.com/dompdf/dompdf) (HTML-to-PDF rendering)
  - [PHPMailer](https://github.com/PHPMailer/PHPMailer) (SMTP/email support in `refund/`, `shopping/`, `transport/`)
- **SEO & Web Standards:** Sitemap XML/XSL, W3C XHTML validation support, custom HTTP error pages (`400`–`500`)

---

## Configuration & Setup

1. **Clone the repository** into your web server's document root (e.g., Apache/PHP `public_html`). *(See the [Windows note](#platform-note-windows) if cloning on Windows.)*
2. **Import the database schemas** *(contact the author for database files)*.
3. **Update the configuration files** for your environment:
   - `include/libpage.php`
   - `shopping/connect.php`
   - `mtbf/include/libpage.php`
   - `refund/include/libpage.php`
   - `transport/include/libpage.php`
4. **Configure the core environment variables** in each module as applicable:

```php
$template = "img/template/design1/";
$HOSTNAME = "https://your-domain.example/";
$DOCROOT  = "/path/to/public_html/module/";
$BASENAME = "https://your-domain.example/";
```

5. **Configure database credentials** in `shopping/connect.php` and the corresponding database config files inside each sub-module. Avoid committing production credentials to public repositories.
6. Ensure any hardcoded server paths (such as `$basePath` in `index.php`) match your deployment directory.

---

## Deployment & Engagement Models

- **Annual 1-Year Rental**
  - Installation and setup are handled by the author (no self-installation required).
  - Domain name and hosting are provided and managed by the author.
- **Annual 1-Year Sponsorship**
  - Server and domain name belong to the client (installation required).
  - Remote connection method for installation is chosen by the client.

---

## Platform Note (Windows)

The `mtbf/` directory contains six PDF files whose names include the `|` character, which is disallowed on Windows NTFS filesystems:

```text
mtbf/MTBF Calculator | KEL1001L.pdf
mtbf/MTBF Calculator | LT8410.pdf
mtbf/MTBF Calculator | MAX803L.pdf
mtbf/MTBF Calculator | OPR2800.pdf
mtbf/MTBF Calculator | REDBACK-EYES-100S.pdf
mtbf/MTBF Calculator | TSL250R.pdf
```

If cloning on Windows, you can exclude these files using sparse checkout:

```bash
git clone --no-checkout https://github.com/ferditekin/public_html.git
cd public_html
git sparse-checkout init --no-cone
git sparse-checkout set --no-cone '/*' '!/mtbf/MTBF Calculator | *'
git -c core.protectNTFS=false read-tree -mu HEAD
```

---

## Author & Contact

**Ferdi Tekin**  
Computer Engineer, BSc, MSc.  
Active development: **2003 – Present**

For database files, project inquiries, rental, or sponsorship details, please contact the author directly via GitHub.
