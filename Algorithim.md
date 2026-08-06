# Algorithm : Laboratory Information System

> A comprehensive reference of all computational algorithms and business logic implemented in the LIS.

---

## Table of Contents

1. [Lab Order Status Progression Algorithm](#1-lab-order-status-progression-algorithm)
2. [Workflow State Machine (Investigation Pipeline)](#2-workflow-state-machine-investigation-pipeline)
3. [UHID Generation Algorithm](#3-uhid-generation-algorithm)
4. [Lab Order & Bill Number Generation](#4-lab-order--bill-number-generation)
5. [Scheme-Driven Pricing Algorithm](#5-scheme-driven-pricing-algorithm)
6. [Age Distribution & Bucketing Algorithm](#6-age-distribution--bucketing-algorithm)
7. [Gender Distribution Aggregation](#7-gender-distribution-aggregation)
8. [Sample Collection Grouping Algorithm](#8-sample-collection-grouping-algorithm)
9. [Findings Entry Grouping & Status Elevation](#9-findings-entry-grouping--status-elevation)
10. [Pill Toggle & Multi-Filter Algorithm](#10-pill-toggle--multi-filter-algorithm)
11. [Password Hashing & Unique Validation](#11-password-hashing--unique-validation)
12. [Role Privilege Permission Mapping](#12-role-privilege-permission-mapping)
13. [Module Navigation Resolution Algorithm](#13-module-navigation-resolution-algorithm)
14. [Report HTML Generation Algorithm](#14-report-html-generation-algorithm)
15. [Barcode Generation Algorithm (Frontend)](#15-barcode-generation-algorithm-frontend)
16. [Bubble Sort Algorithm (Positional Ordering)](#16-bubble-sort-algorithm-positional-ordering)
17. [Insertion Sort Algorithm (Positional Ordering)](#17-insertion-sort-algorithm-positional-ordering)

---

## 1. Lab Order Status Progression Algorithm

**Location:** `App\Livewire\Investigation\PathologyMain::getPatientsProperty()`

**Purpose:** Dynamically computes the current status of each lab order by evaluating its samples, findings, verifications, and dispatches.

### Pseudocode

```
FUNCTION determineStatus(labOrder):
    totalSamples   = labOrder.samples.count()
    collectedCount = count of samples WHERE status == "Collected"
    hasFindings    = ANY sample has findings OR status == "Finding Entered" OR "Verified"
    allVerified    = EVERY sample status == "Verified" OR "Dispatched"
    hasDispatches  = dispatch count > 0 OR any sample status == "Dispatched"

    IF hasDispatches  THEN RETURN "Dispatched"
    IF allVerified    THEN RETURN "Verified"
    IF hasFindings    THEN RETURN "Finding Entered"
    IF collectedCount == totalSamples AND totalSamples > 0
                      THEN RETURN "Sample Collected"
    DEFAULT: RETURN "Pending"
```

### Status Flow Diagram

```
Pending → Sample Collected → Finding Entered → Verified → Dispatched
                              ↑                    ↑
                          (can skip back)     (irreversible)
```

### Related Count Algorithm (getCountsProperty)

A parallel aggregation that counts orders by their highest achieved status. Uses the same determination logic but accumulates totals into a hash map.

**Input:** Lab orders filtered by date range.
**Output:** `{ All, Pending, Collected, FindingsEntered, Verified, Dispatched, Hold, Entered, Rejected }`

---

## 2. Workflow State Machine (Investigation Pipeline)

**Location:** `App\Livewire\Investigation\PatientModals`

**Purpose:** Manages transitions of individual samples through 4 workflow stages: Sample Collection → Findings Entry → Verification → Dispatch.

### State Transitions

```
┌──────────────┐    markMultipleAsCollected()    ┌───────────────┐
│   Pending    │ ──────────────────────────────→ │   Collected   │
│              │ ←────────────────────────────── │               │
└──────────────┘    unmarkMultipleAsCollected()   └───────────────┘
                                                         │
                                                    saveFindingsEntry()
                                                         ↓
┌──────────────┐    verifyFindings()              ┌───────────────┐
│   Verified   │ ←────────────────────────────── │ Finding Enter │
│              │                                  │               │
└──────────────┘                                  └───────────────┘
       │
 dispatchTest() / dispatchSelected()
       ↓
┌──────────────┐
│  Dispatched  │
└──────────────┘
```

### Key Methods

| Method | Transition | Side Effects |
|--------|-----------|--------------|
| `markMultipleAsCollected(sampleIds)` | Pending → Collected | Sets `collected_by`, `collected_at` to now |
| `unmarkMultipleAsCollected(sampleIds)` | Collected → Pending | Nullifies `collected_by`, `collected_at` |
| `saveFindingsEntry()` | Collected → Finding Entered | Creates/updates `Finding` records via `updateOrCreate` |
| `verifyFindings()` | {Finding Entered, Pending, Collected} → Verified | Marks all samples in lab order |
| `dispatchTest(testId)` | Verified → Dispatched | Single sample dispatch |
| `dispatchSelected()` | Verified → Dispatched | Batch dispatch via checkbox selection |

### Validation Rules (pre-2019 additions)

Each transition method validates inputs before execution:
- Sample IDs must be numeric and positive
- Finding results limited to 500 characters
- Remarks limited to 500 characters
- Lab order must exist before verification or dispatch

---

## 3. UHID Generation Algorithm

**Location:** `App\Livewire\PatientAdmin\PatientManager::createNew()` and `save()`

**Purpose:** Generates a unique patient identifier in the format `UHID{YYMM}{XXXX}`.

### Formula

```
nextId = MAX(patients.id) + 1  (default 1000 if no patients exist)
uhid   = "UHID" + currentYearMonth(2-digit) + zeroPad(nextId, 4)
```

### Example

- Max existing patient ID: 1042
- Current date: March 2026 → `2603`
- UHID = `UHID26031043`

### Edge Cases

- Fallback to 1000 when patient table is empty
- Recalculated on every save if UHID is empty
- Persistent across form resets (stored from initial generation)

---

## 4. Lab Order & Bill Number Generation

**Location:** `App\Livewire\PatientAdmin\PatientManager::saveBilling()` and `save()`

**Purpose:** Creates unique lab order numbers and bill numbers for new billing transactions.

### Lab Number Formula

```
nextId = MAX(lab_orders.id) + 1  (default 1000)
labNo  = "L" + (26000000 + nextId)
```

### Bill Number Formula

```
billNo = "BL-" + (10000 + nextId)
```

### Collision Safety

- ID is computed from `MAX(id)` to avoid collisions in single-server deployments
- Wrapped in a database transaction with rollback on failure

---

## 5. Scheme-Driven Pricing Algorithm

**Location:** `App\Livewire\PatientAdmin\PatientManager::updatedScheme()`

**Purpose:** Automatically adjusts registration fees and OPD charges based on the patient's payment scheme.

### Rules Table

| Scheme Code | Registration Fee | OPD Charge | Use Case |
|-------------|-----------------|------------|----------|
| `INS` | Rs. 0 | Rs. 0 | Insurance Privilege |
| `GOVT` | Rs. 100 | Rs. 50 | Government Aid |
| Default (empty) | Rs. 300 | Rs. 200 | General Staff |

### Net Payable Calculation

```
netPayable = registrationFee + opdCharge
```

### Reactivity

- Fires on Livewire property update (`updatedScheme`, `updatedRegistrationFee`, `updatedOpdCharge`)
- Automatically recalculates `netPayable` whenever any billing component changes

---

## 6. Age Distribution & Bucketing Algorithm

**Location:** `App\Http\Controllers\PatientAdminController::dashboard()`

**Purpose:** Categorizes all patients into age groups for dashboard chart visualization.

### Bucket Definitions

| Bucket | Age Range | Condition |
|--------|-----------|-----------|
| `0-12y` | 0–12 | `age <= 12` |
| `13-19y` | 13–19 | `age <= 19` |
| `20-39y` | 20–39 | `age <= 39` |
| `40-59y` | 40–59 | `age <= 59` |
| `60+` | 60+ | else |

### Algorithm

```
INPUT: All patients from database
OUTPUT: { bucketName: count }

ageGroups = initialize buckets with 0

FOR EACH patient in allPatients:
    age = INT(patient.age)
    IF age <= 12:  ageGroups["0-12y"]++
    ELSE IF age <= 19: ageGroups["13-19y"]++
    ELSE IF age <= 39: ageGroups["20-39y"]++
    ELSE IF age <= 59: ageGroups["40-59y"]++
    ELSE:             ageGroups["60+"]++
```

### Complexity

- **Time:** O(n) where n = total patients
- **Space:** O(1) — fixed 5 buckets

---

## 7. Gender Distribution Aggregation

**Location:** `App\Http\Controllers\PatientAdminController::dashboard()`

**Purpose:** Counts patients grouped by gender using a SQL `GROUP BY` query.

### SQL Equivalent

```sql
SELECT gender, COUNT(*) AS count
FROM patients
GROUP BY gender
```

### Implementation

```php
$genderData = Patient::select('gender', \DB::raw('count(*) as count'))
    ->groupBy('gender')
    ->get();
```

Used directly by the frontend charting library for pie/bar chart rendering.

---

## 8. Sample Collection Grouping Algorithm

**Location:** `App\Http\Controllers\Investigation\PatientDataController::sampleCollection()`

**Purpose:** Organizes samples into "Pending" and "Complete" sections, grouped by department (for pending) or specimen type (for collected).

### Algorithm

```
INPUT: LabOrder with samples
OUTPUT: { pending: Group[], complete: Group[] }

pending  = {}   // key: department name
complete = {}   // key: specimen type

FOR EACH sample IN order.samples:
    IF sample.status == "Pending":
        pending[department].APPEND(sample)
    ELSE:
        complete[specimen].APPEND(sample)

FORMAT pending_groups   = [{ department, tests, testNames }]
FORMAT complete_groups  = [{ specimen, tests, testNames }]
```

### Directives

- Pending samples are grouped by **test department** (e.g., HAEMATOLOGY, BIOCHEMISTRY)
- Collected samples are grouped by **specimen type** (e.g., EDTA, Serum)
- `testNames` is a semicolon-joined string of all test names in the group for compact display

---

## 9. Findings Entry Grouping & Status Elevation

**Location:** `App\Http\Controllers\Investigation\PatientDataController::findingsEntry()`

**Purpose:** Organizes test parameters into groups by test group name, merges duplicate groups across samples, and elevates group status.

### Status Mapping

| Sample Status | Mapped Status |
|--------------|---------------|
| `Verified` | `"Verified"` |
| `Finding Entered` | `"Entered"` |
| `Collected` | `"DR"` (Department Received) |
| Default | `"Pending"` |

### Merge & Elevate Logic

```
FOR EACH sample IN order.samples:
    groupName = sample.test.group.name

    FOR EACH existingGroup IN testGroups:
        IF existingGroup.groupName == groupName:
            MERGE tests into existingGroup
            IF newStatus is "higher" (Verified > Entered > other):
                existingGroup.status = newStatus
            BREAK

    IF no matching group found:
        CREATE new group with status = newStatus
```

### Status Priority (Highest to Lowest)

```
Verified > Entered > DR > Pending
```

---

## 10. Pill Toggle & Multi-Filter Algorithm

**Location:** `App\Livewire\Investigation\PathologyMain::togglePill()`

**Purpose:** Implements a multi-select filter pill interface where clicking toggles individual pills and the "All" pill resets the selection.

### Algorithm

```
FUNCTION togglePill(clickedPill):
    IF clickedPill == "All":
        activePills = ["All"]
    ELSE:
        REMOVE "All" from activePills (if present)
        
        IF clickedPill already in activePills:
            REMOVE clickedPill
            IF activePills is empty:
                SET activePills = ["All"]
        ELSE:
            APPEND clickedPill to activePills
```

### Integration with Data Filtering

When `activePills` contains "All", tab-specific filters are applied:
- **Sample Collection:** Pending + Collected
- **Findings Entry:** Collected + Finding Entered
- **Verification:** Finding Entered + Verified
- **Dispatch:** Verified + Dispatched

When specific pills are selected, only exact matches are shown via boolean flags (`_isPending`, `_isCollected`, etc.).

---

## 11. Password Hashing & Unique Validation

**Location:** `App\Livewire\Setup\UserSetup`, `App\Livewire\UserManagement\UserSetup`

**Purpose:** Securely creates/updates user accounts with hashed passwords and unique field validation.

### Password Policy

| Component | Rule |
|-----------|------|
| Create | Required, min 8 chars (Setup) / min 4 chars (UserManagement) |
| Update | Optional; only hashes when non-empty |
| Hashing | `Hash::make(password)` using Laravel's bcrypt driver |
| Confirmation | Confirmed via `same:confirmPassword` rule |

### Unique Field Rules

```
username: 'unique:users,username,' + {ignoreId}
email:    'unique:users,email,' + {ignoreId}
```

The `ignoreId` allows the current user's own record to pass uniqueness checks during editing.

### Role Assignment

```php
IF editing:  user->syncRoles([selectedRole])
IF creating: user->assignRole(selectedRole)
```

---

## 12. Role Privilege Permission Mapping

**Location:** `App\Livewire\Setup\RoleSetup`

**Purpose:** Maps a hierarchical privilege tree (Module → Submodule → Leaf) into Spatie permission strings via dot-notation, then syncs selected permissions with the database.

### Tree Structure

```
{
  "Pharmacy": [],
  "Admission And Discharge": [],
  "Investigation": {
    "Dashboard": [
      "Outsourced", "Refund", "Revenue", "Status Count",
      "Collection", "Analyzer Status", "Test Count", "TAT"
    ],
    "Setup": [
      "Antibiotic Group", "Analyzer", "Endnote", "Finding Title",
      "Master Department", "Investigation Report"
    ]
  }
}
```

### Permission Name Generation

```
slug(Module) + "." + slug(Submodule) + "." + slug(Leaf) + "." + {action}
```

For top-level modules without submodules:
```
slug(Module) + "." + {action}
```

Where `action` ∈ {`create`, `read`, `update`, `delete`}.

### Example Permissions Generated

```
create_investigation_dashboard_outsourced
read_investigation_dashboard_outsourced
update_investigation_dashboard_outsourced
delete_investigation_dashboard_outsourced
```

### Persistence Algorithm

```
1. Collect all checked boxes from the privilege tree
2. For each selected privilege: Permission::findOrCreate(name, 'web')
3. Role::syncPermissions(allSelectedPermissions)
```

---

## 13. Module Navigation Resolution Algorithm

**Location:** `App\Services\ModuleNavigationProvider`

**Purpose:** Resolves the appropriate navigation sidebar menu for each module route, including active state detection.

### Route Resolution

```
FUNCTION getNavForModule(moduleName, submodule):
    SWITCH moduleName:
        "investigation"           → getInvestigationNav(submodule)
        "patient-administration"  → getPatientAdminNav(submodule)
        "user-management"         → getUserManagementNav(submodule)
        "reports"                 → getReportsNav(submodule)
        "billing"                 → getBillingNav(submodule)
        "settings"                → getSettingsNav(submodule)
        default                   → []
```

### Active State Detection

- **No submodule:** First item (Dashboard) is marked active
- **With submodule:** Items matching the submodule string are marked active
- **Submenus:** Each child can independently be active

### Icons

Each navigation item includes an SVG path string for icon rendering via Heroicons.

---

## 14. Report HTML Generation Algorithm

**Location:** `App\Livewire\Investigation\PatientModals::generateReportData()`

**Purpose:** Dynamically generates an HTML report string from lab order data for print preview.

### Steps

```
1. LOAD lab order with eager-loaded relationships:
   - patient, samples.test.department, samples.test.parameters,
     samples.findings.enteredBy, samples.collectedBy

2. BUILD groups hash:
   key: department name (e.g., "HAEMATOLOGY")
   value: array of { test_name, param_name, is_header, result, unit, ref }

   FOR EACH sample:
     FOR EACH parameter in sample.test.parameters:
       finding = findingsMap[parameter.id]
       groups[department][] = {
         test_name, param_name, is_header,
         result: finding?.result_value || "",
         unit: parameter.unit,
         ref: parameter.reference_range
       }

3. RENDER HTML:
   FOR EACH department group:
     - Render department title as <div class="results-title">
     - Render HTML table with columns: Test | Result | Units | Reference Range
     - Group rows by test_name, render test name as bold header row
     - Indent non-header parameter rows with left-padding

4. RETURN structured data:
   { patientName, ageGender, uhid, referredBy, labNo,
     collectedDate, reportedDate, patientType,
     testGroupsHtml, reportedBy, verifiedBy }
```

### Edge Cases

- Falls back to "MISC" department when no department assigned
- Empty results show placeholder dash
- Null dates replaced with formatted string or "—"

---

## 15. Barcode Generation Algorithm (Frontend)

**Location:** `resources/views/livewire/investigation/patient-modals.blade.php` (JavaScript)

**Purpose:** Generates a printable barcode sticker in a new browser window using the `Libre Barcode 128` font.

### Sticker Layout (50mm × 25mm)

```
┌────────────────────────────────────┐
│ PATIENT NAME (uppercase)  Age/G   │
│                                    │
│         *{LabNo}*                  │  ← Libre Barcode 128 font
│                                    │
│ ID: {LabNo}          {Date}       │
└────────────────────────────────────┘
```

### Print Flow

```
1. User clicks "Print Barcode Sticker"
2. Livewire dispatches 'print-barcode-action' event
3. JavaScript opens new window (400×300)
4. Writes HTML with barcode font styles
5. Auto-triggers window.print() after 800ms delay
6. Auto-closes after print dialog
```

### Font Requirement

- Uses Google Fonts `Libre Barcode 128` loaded via CDN
- Barcode value encoded as `*{labNo}*` (Code 128 start/stop characters)

---

## 16. Bubble Sort Algorithm (Positional Ordering)

**Location:** Implicit — applicable wherever `order_index` fields are sorted
- `App\Models\Test` — `test_parameters` relationship ordered by `order_index`
- `App\Livewire\Setup\ModuleSetup` — modules ordered by `order_index`
- `App\Livewire\Setup\TestSetup` — auto-increments `order_index` for new parameters

**Purpose:** Describes the bubble sort algorithm used conceptually for positional ordering of test parameters, modules, and navigation items via `order_index` fields. While the database `ORDER BY` clause handles actual sorting, bubble sort illustrates the comparison-and-swap mechanism that positional sorting relies on.

### Pseudocode

```
FUNCTION bubbleSort(arr, key="order_index"):
    n = LENGTH(arr)
    FOR i = 0 TO n-2:
        swapped = false
        FOR j = 0 TO n-2-i:
            IF arr[j][key] > arr[j+1][key]:
                SWAP arr[j], arr[j+1]
                swapped = true
        IF NOT swapped:
            BREAK
    RETURN arr
```

### Complexity

| Case | Time | Space |
|------|------|-------|
| Best (already sorted) | O(n) | O(1) |
| Average | O(n²) | O(1) |
| Worst (reverse sorted) | O(n²) | O(1) |

### Edge Cases

- Empty arrays: returns immediately
- Single-element arrays: loop body never executes
- Duplicate keys: maintains relative order (stable)

---

## 17. Insertion Sort Algorithm (Positional Ordering)

**Location:** Implicit — applicable to `order_index` insertion patterns
- `App\Livewire\Setup\TestSetup` — auto-increments `order_index` via `max('order_index') + 1`

**Purpose:** Describes the insertion sort algorithm used conceptually when inserting new ordered items into a sorted sequence. New test parameters are appended at `order_index = max() + 1`, mirroring insertion sort's append-and-sort behavior.

### Pseudocode

```
FUNCTION insertionSort(arr, key="order_index"):
    n = LENGTH(arr)
    FOR i = 1 TO n-1:
        current = arr[i]
        j = i - 1
        WHILE j >= 0 AND arr[j][key] > current[key]:
            arr[j + 1] = arr[j]
            j--
        arr[j + 1] = current
    RETURN arr
```

### Complexity

| Case | Time | Space |
|------|------|-------|
| Best (already sorted) | O(n) | O(1) |
| Average | O(n²) | O(1) |
| Worst (reverse sorted) | O(n²) | O(1) |

### Edge Cases

- Empty or single-element arrays: returns immediately
- Duplicate keys: places new items adjacent to existing matches

---

### Algorithm Summary Matrix

| # | Algorithm | Category | Location | Time Complexity | Data Source |
|---|-----------|----------|----------|----------------|-------------|
| 1 | Status Progression | State Machine | PathologyMain | O(s) per order, O(n) total | DB: lab_orders, samples, findings |
| 2 | Workflow State Machine | State Machine | PatientModals | O(1) per transition | DB: samples, findings |
| 3 | UHID Generation | ID Generation | PatientManager | O(1) | DB: MAX(patients.id) |
| 4 | Lab Number Generation | ID Generation | PatientManager | O(1) | DB: MAX(lab_orders.id) |
| 5 | Scheme Pricing | Business Logic | PatientManager | O(1) | In-memory rules |
| 6 | Age Distribution | Data Aggregation | PatientAdminController | O(n) | DB: ALL patients |
| 7 | Gender Distribution | Data Aggregation | PatientAdminController | O(n) | DB: GROUP BY query |
| 8 | Sample Grouping | Data Grouping | PatientDataController | O(s) per order | DB: samples, tests |
| 9 | Findings Grouping | Data Grouping | PatientDataController | O(s × p) per order | DB: samples, parameters |
| 10 | Pill Filter | UI Logic | PathologyMain | O(p × n) | In-memory collection |
| 11 | Password Hashing | Security | UserSetup | O(1) | Laravel Hash facade |
| 12 | Permission Mapping | Access Control | RoleSetup | O(p × a) where p=privileges, a=actions | In-memory tree |
| 13 | Nav Resolution | Navigation | ModuleNavigationProvider | O(1) | Static definition |
| 14 | Report HTML Gen | Rendering | PatientModals | O(s × p) per order | DB: eager-loaded relationships |
| 15 | Barcode Gen | Rendering | Frontend JS | O(1) | In-memory data |
| 16 | Bubble Sort | Sorting | Implicit (Test, ModuleSetup) | O(n²) avg | DB: order_index fields |
| 17 | Insertion Sort | Sorting | Implicit (TestSetup) | O(n²) avg | DB: order_index fields |`

---

*Last updated: July 6, 2026*
