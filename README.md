# Laboratory Information System (LIS)

**Version 1.0.0** — July 2026

A comprehensive Laboratory Information System built with **Laravel 12**, **Livewire 3**, **Tailwind CSS v4**, and **DaisyUI** for managing lab workflows, sample tracking, test results, and patient administration.

---

## Table of Contents

1. [System Overview](#1-system-overview)
2. [Features](#2-features)
3. [Modules](#3-modules)
4. [Tech Stack](#4-tech-stack)
5. [Architecture](#5-architecture)
6. [Data Model](#6-data-model)
7. [Installation & Deployment](#7-installation--deployment)
8. [Algorithms & Data Structures](#8-algorithms--data-structures)
9. [Validation System](#9-validation-system)
10. [UI/UX Design System](#10-uiux-design-system)
11. [Changelog](#11-changelog)
12. [Project Status](#12-project-status)

---

## 1. System Overview

The Laboratory Information System (LIS) is a full-stack web application designed to digitize and streamline laboratory operations in a hospital or diagnostic center. It covers the complete lab workflow from patient registration and billing through sample collection, test result entry, verification, and report dispatch.

### Core Workflow

```
Patient Registration → Billing & Test Ordering → Sample Collection
    → Findings Entry → Verification → Report Dispatch
```

### Key Design Decisions

- **Livewire 3 + Alpine.js** for reactive UI without building a full SPA
- **SPA-style navigation** via `wire:navigate` for smooth page transitions
- **CSS-only theme switching** — dark/light themes toggle without JavaScript flicker
- **Database-driven modules** — modules, navigation, and permissions are configurable at runtime
- **Heroicons Mini (20×20)** — consistent icon system using `blade-ui-kit/blade-heroicons`

---

## 2. Features

### Core Modules

| Module | Purpose |
|--------|---------|
| **Investigation** | Pathology dashboard with tab-based workflow (Collection → Entry → Verification → Dispatch) |
| **Patient Administration** | Patient registration, UHID generation, billing, demographic analytics |
| **User Management** | User CRUD, role-based permissions, privilege tree mapping |
| **Reports** | Tabular lab order reports with status tracking |
| **Billing** | Invoice generation, payment tracking (coming soon) |
| **Settings** | Dynamic module, test, department, and parameter configuration |

### UI/UX Features

- Dark/Light theme support (CSS-only, no JS flicker)
- Poppins font family with full weight range (100–900)
- Module switcher modal (Ctrl+E keyboard shortcut)
- Full-text search across modules
- Responsive sidebar navigation per module
- Real-time toast notifications
- Chart.js dashboards with age/gender distributions
- Barcode generation for sample stickers (Code 128 font)
- Printable lab report previews with department-grouped results
- Loading states on all async actions (spinners, disabled buttons)
- SPA navigation with `wire:navigate` (no full page reloads)

---

## 3. Modules

### 3.1 Investigation Module

The investigation module is the core of the system. It provides a tab-based workflow interface:

| Tab | Purpose | Status Filter |
|-----|---------|---------------|
| Sample Collection | Mark samples as collected, print barcode stickers | Pending / Collected |
| Findings Entry | Enter test results per parameter | Collected / Finding Entered |
| Verification | Verify entered findings | Finding Entered / Verified |
| Dispatch | Dispatch verified reports | Verified / Dispatched |

**Key Components:**
- `App\Livewire\Investigation\PathologyMain` — Main dashboard with pill filters, tab switching
- `App\Livewire\Investigation\PatientModals` — Collection, findings, verification, dispatch modals
- `App\Http\Controllers\Investigation\PatientDataController` — Data API endpoints for dashboard

### 3.2 Patient Administration

Handles patient registration, test ordering, and billing:

- Patient registration with UHID generation (`UHID{YYMM}{XXXX}`)
- Demographic analytics (age distribution, gender ratio, doctor-wise load)
- Scheme-driven pricing (Insurance, Government, General)
- Billing with test selection and net payable calculation
- Lab order and bill number generation

**Key Component:** `App\Livewire\PatientAdmin\PatientManager`

### 3.3 User Management

- User CRUD with password hashing (bcrypt)
- Role-based access control via Spatie `laravel-permission`
- Hierarchical privilege tree mapping (Module → Submodule → Leaf → Actions)
- 4 actions per permission: create, read, update, delete

**Key Components:**
- `App\Livewire\Setup\UserSetup` — User creation/editing
- `App\Livewire\Setup\RoleSetup` — Role permission mapping
- `App\Livewire\UserManagement\UserSetup` — Alternative user management UI

### 3.4 Settings

- Module management (enable/disable, order)
- Test department configuration
- Test definition with parameters, reference ranges, pricing
- Navigation item configuration

**Key Components:**
- `App\Livewire\Setup\ModuleSetup` — Module CRUD
- `App\Livewire\PatientAdmin\Setup\TestSetup` — Test definition
- `App\Livewire\PatientAdmin\Setup\DepartmentSetup` — Department management

---

## 4. Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 12 (PHP 8.4) |
| **Frontend Framework** | Livewire 3 + Alpine.js |
| **CSS Framework** | Tailwind CSS v4 + DaisyUI |
| **Typography** | Poppins (local woff2, weights 100–900) |
| **Charts** | Chart.js 4 (CDN) |
| **Authentication** | Laravel Auth + Spatie `laravel-permission` |
| **Database** | PostgreSQL (production) / SQLite (development) |
| **Icons** | Blade Heroicons v2 (Mini 20×20 set) |
| **Build Tool** | Vite 7 + `laravel-vite-plugin` |
| **Containerization** | Docker (Nginx, PHP-FPM, Node, PostgreSQL) |

---

## 5. Architecture

### Directory Structure

```
app/
├── Livewire/                    # Livewire 3 components
│   ├── Auth/                    # Login / Logout
│   ├── Investigation/           # Pathology workflow components
│   │   ├── PathologyMain.php    # Main dashboard with filters
│   │   └── PatientModals.php    # All workflow modals
│   ├── Navigation/              # Dynamic sidebar component
│   ├── PatientAdmin/            # Patient registration, billing
│   │   ├── PatientManager.php   # Core patient + billing logic
│   │   └── Setup/               # Test, department, group setup
│   ├── Setup/                   # System configuration
│   │   ├── UserSetup.php        # User CRUD
│   │   ├── RoleSetup.php        # Role-permission mapping
│   │   └── ModuleSetup.php      # Module management
│   └── UserManagement/          # User management (alt UI)
├── Http/
│   ├── Controllers/
│   │   ├── ModuleController.php         # Module routing hub
│   │   ├── PatientAdminController.php   # Dashboard data API
│   │   ├── Investigation/              # Investigation data APIs
│   │   └── Auth/                        # Login controller
│   └── Middleware/                       # Auth, validation middleware
├── Models/                              # 13 Eloquent models
├── Services/
│   ├── ModuleNavigationProvider.php     # Navigation resolution
│   └── NavigationService.php            # Sidebar menu builder
├── Rules/                               # Custom validation rules
│   ├── ValidAgeFormat.php
│   └── ValidPhoneFormat.php
└── Validation/                          # Form request validators
    └── TestSetupRules.php

resources/
├── css/
│   ├── app.css                   # Tailwind + custom styles
│   ├── themes/                   # lis-light, lis-dark themes
│   └── fonts/                    # Poppins font faces
├── js/                           # Bootstrap + Axios
└── views/
    ├── layouts/                  # base, app, module, guest
    ├── components/               # Reusable Blade components
    ├── livewire/                 # Livewire component views
    └── modules/                  # Module page views

config/
├── navigation.php                # Sidebar menu definitions
├── app.php                       # App name, version, config
├── permission.php                # Spatie permission config
└── database.php                  # DB connection settings
```

### Request Flow

```
Browser Request → Nginx → PHP-FPM → Laravel Router
    → ModuleController::show($module, $submodule)
        → Fetches Module model
        → Routes to specific view/data provider
        → Returns Blade/Livewire view
    → Livewire handles AJAX interactions
    → PostgreSQL queries via Eloquent
```

### Module Routing Pattern

`/modules/{module}/{submodule?}` is handled by `ModuleController::show()`, which:
1. Looks up the `Module` model by ID
2. Routes to module-specific views
3. Passes module-specific data (counts, lists, config)
4. Falls back to `modules.generic-dashboard` for modules without custom handling

---

## 6. Data Model

### Core Entities

```
Patient (1) ──────< LabOrder (N) ──────< Sample (N) ──────< Finding (N)
  │                    │                    │
  │                    │                    └── Test (1) ──< TestParameter (N)
  │                    │                    │
  │                    │                    └── User (collected_by)
  │                    │
  │                    └── Invoice (1)
  │
  └── User (created_by)

User (N) ──────< Role (N) ──────< Permission (N)   [via Spatie]

Module (N) ────< NavigationItem (N) ───< NavigationItem (parent-children)
```

### Models (13 total)

| Model | Table | Key Relationships |
|-------|-------|-------------------|
| `User` | `users` | roles, permissions |
| `Patient` | `patients` | labOrders |
| `LabOrder` | `lab_orders` | patient, samples, invoice, dispatches |
| `Sample` | `samples` | labOrder, test, findings, collectedBy |
| `Test` | `tests` | department, group, parameters, samples |
| `TestParameter` | `test_parameters` | test, findings |
| `TestDepartment` | `test_departments` | tests |
| `TestGroup` | `test_groups` | tests |
| `Finding` | `findings` | sample, parameter, enteredBy |
| `Invoice` | `invoices` | labOrder |
| `Module` | `modules` | (standalone) |
| `NavigationItem` | `navigation_items` | children (self-referencing) |
| `GeneralSetting` | `general_settings` | (key-value) |

---

## 7. Installation & Deployment

### Prerequisites

- PHP 8.2+
- Composer 2
- Node.js 20+
- PostgreSQL / MySQL / SQLite
- Docker (optional, for containerized deployment)

### Standard Installation

```bash
# Clone the repository
git clone <repo-url>
cd lis

# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Configure database in .env, then:
php artisan migrate --seed

# Build production assets
npm run build

# Start development servers
php artisan serve
npm run dev
```

### Docker Deployment

```bash
# Build and start containers
docker compose build
docker compose up -d

# Run migrations
docker compose exec app php artisan migrate --seed

# Build assets
docker compose exec node npm run build

# Clear caches
docker compose exec app php artisan optimize:clear
```

---

## 8. Algorithms & Data Structures

This section documents every algorithmic pattern implemented in the LIS codebase. Each entry includes pseudocode, complexity analysis, and file location.

### 8.1 Lab Order Status Progression Algorithm

**File:** `App\Livewire\Investigation\PathologyMain::getPatientsProperty()`

Determines the current status of each lab order by evaluating its samples, findings, and dispatches.

```
FUNCTION determineStatus(labOrder):
    totalSamples   = labOrder.samples.count()
    collectedCount = count samples WHERE status == "Collected"
    hasFindings    = ANY sample has findings OR status = "Finding Entered" OR "Verified"
    allVerified    = EVERY sample status = "Verified" OR "Dispatched"
    hasDispatches  = dispatch count > 0 OR any sample = "Dispatched"

    IF hasDispatches   → "Dispatched"
    IF allVerified     → "Verified"
    IF hasFindings     → "Finding Entered"
    IF collectedCount == totalSamples AND totalSamples > 0 → "Sample Collected"
    DEFAULT: "Pending"
```

**Status Flow:** `Pending → Sample Collected → Finding Entered → Verified → Dispatched`

**Complexity:** O(s) per order where s = number of samples; O(n) total for n orders

---

### 8.2 Workflow State Machine (Investigation Pipeline)

**File:** `App\Livewire\Investigation\PatientModals`

Manages individual sample transitions through 4 workflow stages.

```
States:        Pending → Collected → Finding Entered → Verified → Dispatched
Reversible:    Pending <-> Collected (collect/uncollect)
Irreversible:  Finding Entered → Verified → Dispatched

Transitions:
  markMultipleAsCollected(sampleIds)     : Pending → Collected
  unmarkMultipleAsCollected(sampleIds)   : Collected → Pending
  saveFindingsEntry()                    : Collected → Finding Entered
  verifyFindings()                       : Finding Entered → Verified
  dispatchTest(testId)                   : Verified → Dispatched
  dispatchSelected()                     : Verified → Dispatched (batch)
```

**Side Effects:** Sets `collected_by`, `collected_at` timestamps; creates/updates `Finding` records; validates constraints before each transition.

**Complexity:** O(1) per transition

---

### 8.3 UHID Generation Algorithm

**File:** `App\Livewire\PatientAdmin\PatientManager`

Generates unique patient identifier `UHID{YYMM}{XXXX}`.

```
nextId = MAX(patients.id) + 1  (default 1000 if no patients)
uhid   = "UHID" + currentYearMonth(2-digit) + zeroPad(nextId, 4)

Example: Max patient ID 1042, March 2026 → "UHID26031043"
```

**Complexity:** O(1)

---

### 8.4 Lab & Bill Number Generation

**File:** `App\Livewire\PatientAdmin\PatientManager`

```
labNo  = "L" + (26000000 + MAX(lab_orders.id) + 1)
billNo = "BL-" + (10000 + MAX(lab_orders.id) + 1)
```

Wrapped in database transactions for collision safety.

**Complexity:** O(1)

---

### 8.5 Scheme-Driven Pricing Algorithm

**File:** `App\Livewire\PatientAdmin\PatientManager::updatedScheme()`

| Scheme | Registration Fee | OPD Charge |
|--------|-----------------|------------|
| INS (Insurance) | Rs. 0 | Rs. 0 |
| GOVT (Government) | Rs. 100 | Rs. 50 |
| Default (General) | Rs. 300 | Rs. 200 |

```
netPayable = registrationFee + opdCharge
```

Auto-recalculates on any billing field change via Livewire `updated*` hooks.

**Complexity:** O(1)

---

### 8.6 Age Distribution Bucketing Algorithm

**File:** `App\Http\Controllers\PatientAdminController::dashboard()`

Categorizes patients into 5 age buckets for chart visualization.

```
ageGroups = {"0-12y": 0, "13-19y": 0, "20-39y": 0, "40-59y": 0, "60+": 0}

FOR EACH patient:
    age = INT(patient.age)
    IF age <= 12:  ageGroups["0-12y"]++
    ELSE IF age <= 19: ageGroups["13-19y"]++
    ELSE IF age <= 39: ageGroups["20-39y"]++
    ELSE IF age <= 59: ageGroups["40-59y"]++
    ELSE:             ageGroups["60+"]++
```

**Complexity:** O(n) time, O(1) space (fixed 5 buckets)

---

### 8.7 Gender Distribution Aggregation

**File:** `App\Http\Controllers\PatientAdminController::dashboard()`

```sql
SELECT gender, COUNT(*) AS count FROM patients GROUP BY gender
```

**Complexity:** O(n) — handled by database engine

---

### 8.8 Sample Collection Grouping Algorithm

**File:** `App\Http\Controllers\Investigation\PatientDataController::sampleCollection()`

Groups samples into "Pending" (by department) and "Complete" (by specimen type).

```
pending  = {}   // key: department name
complete = {}   // key: specimen type

FOR EACH sample IN order.samples:
    IF sample.status == "Pending":
        pending[sample.department].APPEND(sample)
    ELSE:
        complete[sample.specimen].APPEND(sample)
```

**Complexity:** O(s) per order where s = number of samples

---

### 8.9 Findings Entry Grouping & Status Elevation

**File:** `App\Http\Controllers\Investigation\PatientDataController::findingsEntry()`

Groups test parameters by test group name, merges duplicates, elevates status.

**Status Mapping:** `Verified → "Verified"`, `Finding Entered → "Entered"`, `Collected → "DR"`, Default → `"Pending"`

**Merge Logic:**
```
FOR EACH sample:
    groupName = sample.test.group.name
    IF existingGroup with same name exists:
        MERGE tests, elevate status if new > old (Verified > Entered > DR > Pending)
    ELSE:
        CREATE new group
```

**Complexity:** O(s × p) per order where s = samples, p = parameters

---

### 8.10 Pill Toggle & Multi-Filter Algorithm

**File:** `App\Livewire\Investigation\PathologyMain::togglePill()`

Multi-select filter with "All" reset behavior.

```
FUNCTION togglePill(clickedPill):
    IF clickedPill == "All": activePills = ["All"]
    ELSE:
        REMOVE "All" from activePills
        IF clickedPill IN activePills:
            REMOVE clickedPill
            IF activePills is EMPTY: activePills = ["All"]
        ELSE: APPEND clickedPill
```

**Complexity:** O(p × n) where p = pills, n = items to filter

---

### 8.11 Password Hashing & Unique Validation

**File:** `App\Livewire\Setup\UserSetup`, `App\Livewire\UserManagement\UserSetup`

| Operation | Rule |
|-----------|------|
| Create | Password: required, min 8 chars; Hashed via `Hash::make()` (bcrypt) |
| Update | Password: optional, only hashes when non-empty |
| Uniqueness | `username: unique:users,username,{ignoreId}`; same for email |

**Role sync:** `syncRoles([selectedRole])` on edit, `assignRole(selectedRole)` on create.

**Complexity:** O(1)

---

### 8.12 Role Privilege Permission Mapping

**File:** `App\Livewire\Setup\RoleSetup`

Maps hierarchical privilege tree into Spatie permission strings.

**Tree Structure:**
```
{
  "Investigation": {
    "Dashboard": ["Outsourced", "Refund", "Revenue", ...],
    "Setup": ["Antibiotic Group", "Analyzer", "Endnote", ...]
  },
  "Pharmacy": []
}
```

**Permission Name Generation:**
```
slug(Module) + {separator} + slug(Submodule) + {separator} + slug(Leaf) + {separator} + action
Example: "create_investigation_dashboard_outsourced"
```

**Actions:** `create`, `read`, `update`, `delete`

**Persistence:** Collect checked boxes → `Permission::findOrCreate(name)` → `Role::syncPermissions()`

**Complexity:** O(p × a) where p = privileges, a = actions per privilege

---

### 8.13 Module Navigation Resolution Algorithm

**File:** `App\Services\ModuleNavigationProvider`

Resolves sidebar navigation per module, including active-state detection.

```
SWITCH moduleName:
    "investigation"          → getInvestigationNav(submodule)
    "patient-administration" → getPatientAdminNav(submodule)
    "user-management"        → getUserManagementNav(submodule)
    "reports"                → getReportsNav(submodule)
    "billing"                → getBillingNav(submodule)
    "settings"               → getSettingsNav(submodule)
```

**Active state:** No submodule → Dashboard active; with submodule → matching item active.

**Complexity:** O(1)

---

### 8.14 Report HTML Generation Algorithm

**File:** `App\Livewire\Investigation\PatientModals::generateReportData()`

Generates HTML report string from lab order data.

```
1. LOAD lab order with eager-loaded: patient, samples.test.department,
   samples.test.parameters, samples.findings, samples.collectedBy

2. BUILD groups hash: key = department name, value = [{test_name, param_name,
   is_header, result, unit, ref_range}]

3. RENDER: FOR EACH department → title + HTML table
   (columns: Test | Result | Units | Reference Range)

4. RETURN: { patientName, ageGender, uhid, labNo, testGroupsHtml, ... }
```

**Edge cases:** Falls back to "MISC" department; empty results show dash; null dates handled.

**Complexity:** O(s × p) per order where s = samples, p = parameters

---

### 8.15 Barcode Generation (Frontend)

**File:** `resources/views/livewire/investigation/patient-modals.blade.php` (JS)

Generates printable Code 128 barcode stickers.

**Sticker Layout (50mm × 25mm):**
```
┌────────────────────────────────────┐
│ PATIENT NAME (uppercase)  Age/G   │
│         *{LabNo}*                  │  ← Libre Barcode 128 font
│ ID: {LabNo}          {Date}       │
└────────────────────────────────────┘
```

**Flow:** Click → Livewire event → JS opens window (400×300) → writes HTML with barcode font → `window.print()` after 800ms → auto-close.

**Complexity:** O(1)

---

### 8.16 SQL LIKE Text Search

**Files:** `PatientManager`, `UserSetup`, `PathologyMain`, `DepartmentSetup`, `TestSetup`

Implemented via Eloquent `where('column', 'ilike', '%search%')`.

**Usage:**
- Patient search: name, UHID, phone
- User search: name, username, email
- Lab order search: lab number, patient UHID/name
- Department/Tests: by name

**Complexity:** O(log n) with index on search column; O(n) without (handled by database)

---

### 8.17 Regex Pattern Matching (Validation)

**Files:** `App\Rules\ValidAgeFormat`, `App\Rules\ValidPhoneFormat`

- **Age format:** `/^[0-9]+(\.[0-9]+)?(\s*(Y|M|D|y|m|d|YRS|MTH|DAY|yrs|mth|day)s?)?$/`
  Validates: `25`, `6.5`, `2Y`, `6M`, `12YRS`, `10DAY`
- **Phone format:** `/^[0-9\-\+\s\(\)]{7,20}$/`

**Complexity:** O(n) — regex engine handles matching

---

### 8.18 Permission Tree Traversal

**Files:** `App\Livewire\Setup\RoleSetup`

Recursive traversal of hierarchical privilege tree to generate permission strings.

```
FUNCTION traverseTree(tree, path=""):
    FOR EACH (key, value) IN tree:
        currentPath = path + slug(key)
        IF value is array AND not empty:
            traverseTree(value, currentPath + ".")
        ELSE:
            FOR EACH action IN [create, read, update, delete]:
                permission = action + "_" + currentPath
```

**Complexity:** O(n × a) where n = nodes, a = 4 (actions)

---

### 8.19 Batch Status Update (DB Batch)

**File:** `App\Livewire\Investigation\PatientModals`

```php
Sample::whereIn('id', $sampleIds)->update([...])
```

Single SQL `UPDATE` for multiple records.

**Complexity:** O(1) database operation

---

### 8.20 Dashboard Trend Calculation

**File:** `App\Http\Controllers\PatientAdminController::dashboard()`

Computes 7-day patient/LabOrder registration trends:

```php
$trend = Patient::select(DB::raw("DATE(created_at) as date"), DB::raw('count(*) as count'))
    ->where('created_at', '>=', now()->subDays(7))
    ->groupBy('date')
    ->orderBy('date')
    ->get();
```

**Complexity:** O(n) — database aggregation

---

### 8.21 Age Format Pattern Matching (Regex)

**File:** `App\Rules\ValidAgeFormat`

```
/^[0-9]+(\.[0-9]+)?(\s*(Y|M|D|y|m|d|YRS|MTH|DAY|yrs|mth|day)s?)?$/
```

Accepts: `25`, `6.5`, `2Y`, `6M`, `3MTH`, `12YRS`, `10DAY`

---

### Algorithm Summary Matrix

| # | Algorithm | Category | Location | Time | Space |
|---|-----------|----------|----------|------|-------|
| 1 | Status Progression | State Machine | PathologyMain | O(s) per order | O(1) |
| 2 | Workflow State Machine | State Machine | PatientModals | O(1) per transition | O(1) |
| 3 | UHID Generation | ID Generation | PatientManager | O(1) | O(1) |
| 4 | Lab / Bill Number Gen | ID Generation | PatientManager | O(1) | O(1) |
| 5 | Scheme-Driven Pricing | Business Logic | PatientManager | O(1) | O(1) |
| 6 | Age Distribution | Bucketing | PatientAdminController | O(n) | O(1) |
| 7 | Gender Distribution | Aggregation | PatientAdminController | O(n) | O(1) |
| 8 | Sample Collection Grouping | Hash Map Group | PatientDataController | O(s) | O(d) |
| 9 | Findings Grouping & Elevation | Merge/Status | PatientDataController | O(s×p) | O(g) |
| 10 | Pill Toggle & Multi-Filter | UI Logic | PathologyMain | O(p×n) | O(p) |
| 11 | Password Hashing | Security | UserSetup | O(1) | O(1) |
| 12 | Permission Mapping | Tree Traversal | RoleSetup | O(p×a) | O(p) |
| 13 | Nav Resolution | Switch/Dispatch | ModuleNavigationProvider | O(1) | O(1) |
| 14 | Report HTML Generation | Rendering | PatientModals | O(s×p) | O(g) |
| 15 | Barcode Generation | Rendering | Frontend JS | O(1) | O(1) |
| 16 | SQL LIKE Text Search | Search | Multiple | O(log n) DB | O(1) |
| 17 | Regex Pattern Matching | Validation | ValidAgeFormat, ValidPhoneFormat | O(n) | O(1) |
| 18 | Permission Tree Traversal | Tree Traversal | RoleSetup | O(n×a) | O(n) |
| 19 | Batch Update | DB Batch | PatientModals | O(1) | O(1) |
| 20 | Dashboard Trend | Aggregation | PatientAdminController | O(n) | O(d) |

**Key:** s = samples, n = entities, p = pills/parameters/privileges, d = departments, g = groups, a = actions (4)

---

## 9. Validation System

### Patient Registration

| Field | Rules |
|-------|-------|
| firstName | required, string, max:100 |
| lastName | required, string, max:100 |
| age | regex: age format (25, 6.5Y, 3MTH) |
| gender | required, in: M, F, O |
| phone | regex: international format |
| email | nullable, email, max:255 |
| address | nullable, string, max:500 |
| country | nullable, string, max:100 |
| state | nullable, string, max:100 |
| district | nullable, string, max:100 |
| municipality | nullable, string, max:100 |
| wardNo | nullable, string, max:20 |
| relativeName | nullable, string, max:255 |
| relativeContact | regex: phone format |
| opdCharge | nullable, numeric, min:0, max:999999.99 |

### Lab Tests Setup

| Field | Rules |
|-------|-------|
| name | required, string, max:255, unique |
| department_id | required, exists:test_departments |
| group_id | required, exists:test_groups |
| default_price | nullable, numeric, min:0, max:999999.99 |
| reference_range | nullable, string, max:255 |
| unit | nullable, string, max:50 |

### Investigation Findings

| Field | Rules |
|-------|-------|
| result_value | max 500 characters |
| remarks | max 500 characters |
| sample IDs | must be numeric and positive |
| lab order | must exist before verify/dispatch |

### Billing

| Field | Rules |
|-------|-------|
| referredBy | nullable, string, max:255 |
| patientFromType | required, in: OP, IP, ER |
| specimenType | nullable, string, max:100 |
| test IDs | verified to exist in database |

---

## 10. UI/UX Design System

### CSS Architecture

- **Base:** Tailwind CSS v4 utility classes
- **Components:** DaisyUI components (cards, buttons, badges, modals)
- **Custom:** `resources/css/app.css`
- **Themes:** `resources/css/themes/lis-light.css`, `lis-dark.css`

### CSS Custom Properties

```
--color-primary:       #0047AB (Cobalt Blue)
--color-secondary:     #FF6B35 (Orange)
--color-accent:        #7C3AED (Purple)
--color-base-100:      #FFFFFF / #1E1E2E
--color-base-content:  #1F2937 / #E2E8F0
--color-info:          #3B82F6
--color-success:       #10B981
--color-warning:       #F59E0B
--color-error:         #EF4444
```

### Typography

- **Font:** Poppins (weights 100–900)
- **Headings:** `font-black` (900 weight)
- **Labels:** `font-bold uppercase tracking-widest text-[11px] text-base-content/40`
- **Body:** `text-sm font-bold`
- **Responsive:** Fluid sizing via Tailwind breakpoints

### Component Patterns

**Stat Card:**
```html
<div class="bg-base-100 border border-base-200 rounded-xl p-5">
  <div class="flex items-start justify-between mb-3">
    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">Label</p>
    <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-{color}/10 text-{color}">
      <x-heroicon-m-{icon} class="w-5 h-5" />
    </div>
  </div>
  <p class="text-2xl font-black text-base-content">{{ $value }}</p>
  <div class="flex items-center gap-1.5 mt-2 pt-3 border-t border-base-100">
    <span class="text-xs font-bold text-{color}">Trend</span>
  </div>
</div>
```

**Action Card:**
```html
<a class="group bg-base-100 border border-base-200 rounded-xl px-5 py-6 shadow-sm
          hover:shadow-md hover:border-{color}/40 transition-all duration-200">
  <div class="flex items-center gap-4">
    <div class="w-12 h-12 rounded-xl bg-{color}/10 flex items-center justify-center
                group-hover:bg-{color} group-hover:text-white transition-all">
      <x-heroicon-m-{icon} class="w-6 h-6" />
    </div>
    <div>
      <h2 class="text-sm font-black group-hover:text-{color} transition-colors">Title</h2>
      <p class="text-[10px] font-bold uppercase tracking-[0.15em] mt-0.5">Subtitle</p>
    </div>
  </div>
</a>
```

### Animations

| Name | Duration | Easing | Usage |
|------|----------|--------|-------|
| `fade-in` | 0.3s | ease-out | Page enters |
| `scale-in` | 0.2s | ease-out | Modal opens |
| `slide-right` | 0.3s | ease-out | Sidebar |
| `loading-pulse` | 1.5s | ease-in-out | Loading states |

### Icon System

- **Package:** `blade-ui-kit/blade-heroicons` v2
- **Style:** Mini (20×20 viewBox, 1.5px stroke)
- **Usage:** `<x-heroicon-m-{name} class="w-{size} h-{size}" />`
- **Naming:** kebab-case (e.g., `cog-6-tooth`, `arrow-right-on-rectangle`)
- **~40 unique icons** used across the system

---

## 11. Changelog

### 1.0.0 — July 2026

#### Features
- Complete laboratory workflow: Registration → Billing → Collection → Entry → Verification → Dispatch
- Dynamic module system with configurable sidebar navigation
- Role-based access control with hierarchical permission tree
- Patient demographic analytics with Chart.js dashboards
- Barcode generation for sample stickers
- Printable lab reports with department-grouped results
- Dark/Light theme support
- SPA navigation via `wire:navigate`

#### Bug Fixes
- Invalid SVG path in patient-administration navigation icon (`M9 7r4` → `M9 7a4`)
- `Str::upper()` / `Str::substr()` namespace imports in Blade layouts
- Password validation missing `string` type in Login component
- `heroicon-o-apps` → `heroicon-o-squares-plus` (icon doesn't exist in set)
- `heroicon-o-building-hospital` → `heroicon-o-building-library` (icon doesn't exist)

#### UI/UX
- Migration from outline (o-) to mini (m-) Heroicons for all icons
- Consistent card/stat/action component patterns across all modules
- Loading spinners on all async buttons
- CSS animations (fade-in, scale-in, slide-right)
- Custom scrollbar styling
- Keyboard accessibility improvements

#### Technical
- Moved all DB queries from Blade views to controllers/Livewire components
- All settings dashboard data now passes through controller (no inline config/app/Model calls)
- View caches cleared, blade-icons manifest regenerated
- Vite production assets built for offline fallback

---

## 12. Project Status

| Metric | Value |
|--------|-------|
| **Version** | 1.0.0 |
| **Last Updated** | July 6, 2026 |
| **PHP** | 8.4 |
| **Laravel** | 12.x |
| **Database** | PostgreSQL |
| **Environment** | Development |
| **Debug Mode** | Disabled |
| **Active Modules** | 6 (Investigation, Patient Admin, User Management, Reports, Billing, Settings) |
| **Patients** | Dynamic (DB) |
| **Users** | Dynamic (DB) |
| **Total DB Records** | Dynamic (DB) |

### Known Limitations

- No dispatch records exist in the current dataset — reports show all lab orders
- Password reset functionality uses basic validation (no email-based reset flow yet)
- Billing module is partially implemented (invoices view working, full payment tracking pending)
- No real-time notifications or WebSocket integration

### Roadmap (Planned)

- Email-based password reset flow
- Full payment tracking with receipt generation
- WebSocket-based real-time status updates
- Integration with external lab equipment (LIS-HL7 interface)
- Advanced reporting with export to PDF/Excel
- Patient portal for accessing reports online

---

*Built with Laravel, Livewire, Tailwind CSS, and DaisyUI.*
*Source code available at: [repository URL]*
*Documentation generated: July 2026*
