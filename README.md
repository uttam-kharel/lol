# Laboratory Information System (LIS)

A comprehensive Laboratory Information System built with **Laravel 12**, **Livewire 3**, **Tailwind CSS v4**, and **DaisyUI** for managing lab workflows, sample tracking, test results, and patient administration.

---

## Features

### Core Modules
- **Investigation Module** — Pathology dashboard with sample collection, findings entry, verification, and dispatch workflows
- **Patient Administration** — Patient registration, UHID generation, billing, and demographic analytics
- **User Management** — User CRUD, role-based permissions via Spatie, and role privilege mapping
- **Settings** — Dynamic module, test, department, and parameter configuration

### UI/UX Highlights
- Dark/Light theme support (CSS-only, no JS flicker)
- Poppins font family with full weight range (100–900)
- Module switcher modal (Ctrl+E) and full-text search
- Responsive sidebar navigation per module
- Real-time toast notifications
- Chart.js dashboards with age/gender distributions
- Barcode generation for sample stickers
- Printable lab report previews

---

## Changelog — All Modifications

Below is a complete record of every change made to this project.

---

### 1. Validation System (Full Coverage)

**Objective:** Add comprehensive input validation across all data-entry points in the system.

#### Files Modified

| File | Changes |
|------|---------|
| `app/Livewire/Investigation/PatientModals.php` | Added validation to all 8 data-saving methods: `saveFindingsEntry()` (result length max 500), `saveGroupRemarks()` (remarks length, empty IDs), `markMultipleAsCollected()` (valid numeric IDs), `dispatchTest()`/`dispatchSelected()` (valid sample IDs), `verifyFindings()`/`dispatchReport()` (lab order existence), `printAndCollect()` (patient lab number) |
| `app/Livewire/PatientAdmin/PatientManager.php` | Enhanced `save()` validation: age regex (`25`, `6.5Y`, `3MTH`), phone regex (`+977-98...`), added email, address, country, state, district, municipality, wardNo, relative fields, opdCharge, scheme. Enhanced `saveBilling()` with form validation and test ID existence verification |
| `app/Livewire/Setup/RoleSetup.php` | Added role selection validation with try/catch error handling |
| `app/Livewire/Setup/TestSetup.php` | Enhanced per-tab validation: unique constraints for department/group names, `exists` checks for foreign keys, field length limits, numeric price validation |

#### Validation Rules Summary

```
Patient Registration:
  firstName    → required|string|max:100
  lastName     → required|string|max:100
  age          → regex:/^[0-9]+(\.[0-9]+)?(\s*(Y|M|D|...|day)s?)?$/
  gender       → required|in:M,F,O
  phone        → regex:/^[0-9\-\+\s\(\)]{7,20}$/
  email        → nullable|email|max:255
  address      → nullable|string|max:500
  country      → nullable|string|max:100
  state        → nullable|string|max:100
  district     → nullable|string|max:100
  municipality → nullable|string|max:100
  wardNo       → nullable|string|max:20
  relativeName → nullable|string|max:255
  relativeContact → regex (phone format)
  opdCharge    → nullable|numeric|min:0|max:999999.99

Lab Tests Setup:
  name             → required|string|max:255|unique
  department_id    → required|exists:test_departments,id
  group_id         → required|exists:test_groups,id
  default_price    → nullable|numeric|min:0|max:999999.99

Investigation Findings:
  result_value     → max 500 characters
  remarks          → max 500 characters
  sample IDs       → must be numeric and positive
  lab order        → must exist before verify/dispatch

Billing:
  referredBy       → nullable|string|max:255
  patientFromType  → required|in:OP,IP,ER
  specimenType     → nullable|string|max:100
  test IDs         → verified to exist in database
```

---

### 2. Algorithm Documentation

**Objective:** Document all 15 algorithmic patterns used throughout the system.

#### Created File

`Algorithim.md` — A comprehensive reference document covering:

| # | Algorithm | Location | Complexity |
|---|-----------|----------|------------|
| 1 | Lab Order Status Progression | PathologyMain | O(s) per order |
| 2 | Workflow State Machine | PatientModals | O(1) per transition |
| 3 | UHID Generation | PatientManager | O(1) |
| 4 | Lab / Bill Number Generation | PatientManager | O(1) |
| 5 | Scheme-Driven Pricing | PatientManager | O(1) |
| 6 | Age Distribution Bucketing | PatientAdminController | O(n) |
| 7 | Gender Distribution Aggregation | PatientAdminController | O(n) |
| 8 | Sample Collection Grouping | PatientDataController | O(s) |
| 9 | Findings Entry Grouping & Status Elevation | PatientDataController | O(s × p) |
| 10 | Pill Toggle & Multi-Filter | PathologyMain | O(p × n) |
| 11 | Password Hashing & Unique Validation | UserSetup | O(1) |
| 12 | Role Privilege Permission Mapping | RoleSetup | O(p × a) |
| 13 | Module Navigation Resolution | ModuleNavigationProvider | O(1) |
| 14 | Report HTML Generation | PatientModals | O(s × p) |
| 15 | Barcode Generation | Frontend JS | O(1) |

Each algorithm includes pseudocode, time complexity analysis, data sources, and edge case handling.

---

### 3. Bug Fixes

| File | Issue | Fix |
|------|-------|-----|
| `config/navigation.php` | Invalid SVG path in patient-administration icon (`M9 7r4`) | Replaced with valid circle path `M9 7a4...` |
| `resources/views/layouts/module.blade.php` | `Str::upper()` / `Str::substr()` calls without namespace import | Changed to fully qualified `\Illuminate\Support\Str::` |
| `resources/views/components/navigation/navbar.blade.php` | Same `Str::` namespace issue | Same fix applied |
| `app/Livewire/Auth/Login.php` | Password validation missing `string` type rule | Added `'required\|string'` |

---

### 4. UI/UX Improvements

#### CSS Enhancements (`resources/css/app.css`)
- **Font rendering**: `text-rendering: optimizeLegibility`, `-webkit-font-smoothing: antialiased`, `font-feature-settings`
- **Focus states**: Global `:focus-visible` outlines for keyboard accessibility
- **Selection styling**: Custom `::selection` background color
- **Scrollbar styling**: Thin scrollbars for WebKit (`::-webkit-scrollbar`) and Firefox (`scrollbar-width: thin`, `scrollbar-color`)
- **Page transitions**: Smooth `opacity` transition on `[wire\:navigate][wire\:loading]`
- **Animations**: `fade-in` (0.3s), `scale-in` (0.2s), `slide-right` (0.3s), `loading-pulse`

#### Button Loading States
- **Login form** — Submit button shows spinner + "Logging in..." text while processing
- **Investigation modals** — Save, Verify, Dispatch, and Print buttons all show `wire:loading` spinners
- **Billing modal** — Submit Order button shows spinner + "Processing..." while saving
- All loading states use DaisyUI's `loading loading-spinner` component

#### Workflow
- `resources/views/livewire/auth/login.blade.php` — Added loading spinner, forgot password link
- `resources/views/livewire/investigation/patient-modals.blade.php` — Added wire:loading states to save/verify/dispatch/print buttons
- `resources/views/livewire/patient-admin/patient-manager.blade.php` — Added wire:loading state to submit order button

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 12 (PHP 8.2+) |
| Frontend | Livewire 3 + Alpine.js |
| CSS | Tailwind CSS v4 + DaisyUI |
| Font | Poppins (local woff2, weights 100–900) |
| Charts | Chart.js 4 (CDN-loaded) |
| Auth | Laravel Auth + Spatie Permissions |
| Database | PostgreSQL / MySQL / SQLite |
| Build | Vite 7 + Laravel Vite Plugin |

---

## Installation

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

# Database setup
php artisan migrate --seed

# Build assets
npm run build

# Start the dev server
php artisan serve
npm run dev
```

---

## Architecture

```
app/
├── Livewire/           # Livewire 3 components (UI logic)
│   ├── Auth/           # Login/Logout
│   ├── Investigation/  # Pathology workflows, patient modals
│   ├── Navigation/     # Dynamic sidebar
│   ├── PatientAdmin/   # Patient registration, setup
│   ├── Setup/          # System configuration
│   └── UserManagement/ # User CRUD
├── Models/             # Eloquent models (13 models)
├── Http/Controllers/   # Module routing, data APIs, auth
└── Services/           # Navigation provider, business logic

resources/
├── css/
│   ├── app.css         # Tailwind config + custom CSS
│   ├── themes/         # lis-light, lis-dark themes
│   └── fonts/          # Poppins font faces
├── js/                 # Bootstrap + Axios
└── views/
    ├── layouts/        # base, app, module, guest
    ├── components/     # Reusable UI (cards, buttons, inputs)
    ├── livewire/       # Component views
    └── modules/        # Page-level views
```

---

## Project Status

- **Current Version**: 1.0.0
- **Last Updated**: July 6, 2026
- **All systems validated**, algorithms documented, UI polished, and UX enhanced with loading states and animations.

---

*Built with Laravel, Livewire, Tailwind CSS, and DaisyUI.*
