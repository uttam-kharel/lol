# Patient Data API

The `PatientDataController` provides a set of JSON endpoints for fetching patient investigation data across the lab workflow lifecycle. These are consumed by Livewire components and can also be accessed directly by JavaScript for dynamic data loading.

---

## Base URL

All endpoints are prefixed with `/investigation/patient` and require authentication.

```
/investigation/patient/{labNo}/{action}
```

---

## Authentication

All endpoints are behind the `auth` middleware. Requests must include a valid session cookie from an authenticated user.

---

## Endpoints

### 1. Patient Details

Retrieves summary/header information for a patient's lab order.

```
GET /investigation/patient/{labNo}/details
```

#### Path Parameters

| Param | Type | Description |
|-------|------|-------------|
| `labNo` | `string` | The lab order number (e.g. `L000025`) |

#### Response `200 OK`

```json
{
    "labNo": "L000025",
    "uhid": "UHID-0000059",
    "patientName": "Jane Smith",
    "age": "32Y",
    "gender": "F",
    "phoneNo": "9841234567",
    "address": "Kathmandu",
    "billNo": "BLL0000030",
    "billDate": "2026-03-25 14:30:00",
    "patientFrom": "OP",
    "patientType": "OP",
    "referredBy": "Dr. Sharma",
    "details": {
        "masterDepartment": "PATHO",
        "department": "HAEMATOLOGY",
        "method": "Auto analyzer",
        "barcodeNo": "000025",
        "billNo": "BLL0000030",
        "billed": "2026-03-25 14:30:00",
        "sampleCollected": "2026-03-25 15:00:00 (Dr. Poudel)",
        "departmentReceived": "Pending",
        "uploadedFile": null
    }
}
```

#### Response `404 Not Found`

```json
{
    "error": "Lab Order not found"
}
```

#### Data Source

- `LabOrder` model eager-loaded with `patient`, `samples.test.department`, `samples.test.parameters`, `samples.findings`, `samples.collectedBy`
- `barcodeNo` is extracted as `substr($labNo, 1)` — strips the leading `L`

---

### 2. Sample Collection

Retrieves sample collection status grouped into pending and complete lists.

```
GET /investigation/patient/{labNo}/sample-collection
```

#### Path Parameters

| Param | Type | Description |
|-------|------|-------------|
| `labNo` | `string` | The lab order number (e.g. `L000025`) |

#### Response `200 OK`

```json
{
    "labNo": "L000025",
    "uhid": "UHID-0000059",
    "patientName": "Jane Smith",
    "age": "32Y",
    "gender": "F",
    "phoneNo": "9841234567",
    "address": "Kathmandu",
    "billNo": "BLL0000030",
    "billDate": "2026-03-25 14:30:00",
    "patientFrom": "OP",
    "patientType": "OP",
    "referredBy": "Dr. Sharma",
    "sampleCollection": {
        "pending": [
            {
                "department": "SEROLOGY",
                "tests": [
                    {
                        "id": 25,
                        "testName": "Widal Test",
                        "remarks": "Fasting required",
                        "stat": true,
                        "status": "Pending"
                    }
                ],
                "testNames": "Widal Test"
            }
        ],
        "complete": [
            {
                "specimen": "Blood",
                "tests": [
                    {
                        "id": 24,
                        "testName": "CBC",
                        "remarks": "",
                        "stat": false,
                        "status": "Collected"
                    }
                ],
                "testNames": "CBC"
            }
        ]
    }
}
```

#### Response `404 Not Found`

```json
{
    "error": "Lab Order not found"
}
```

#### Grouping Logic

- **Pending**: Grouped by `department` name — any sample with `status === 'Pending'`
- **Complete**: Grouped by `specimen_type` — any sample with status other than `Pending`

---

### 3. Findings Entry

Retrieves test parameters grouped by test group for entering lab results.

```
GET /investigation/patient/{labNo}/findings-entry
```

#### Path Parameters

| Param | Type | Description |
|-------|------|-------------|
| `labNo` | `string` | The lab order number (e.g. `L000025`) |

#### Response `200 OK`

```json
{
    "labNo": "L000025",
    "uhid": "UHID-0000059",
    "patientName": "Jane Smith",
    "age": "32Y",
    "gender": "F",
    "phoneNo": "9841234567",
    "address": "Kathmandu",
    "billNo": "BLL0000030",
    "billDate": "2026-03-25 14:30:00",
    "patientFrom": "OP",
    "patientType": "OP",
    "referredBy": "Dr. Sharma",
    "findingsEntry": {
        "department": "Department Received",
        "testGroups": [
            {
                "groupName": "CBC Panel",
                "status": "DR",
                "tests": [
                    {
                        "paramId": 1,
                        "sampleId": 24,
                        "name": "Hemoglobin",
                        "finding": "13.5",
                        "unit": "g/dL",
                        "refRange": "12.0-16.0",
                        "isHeader": false,
                        "flag": null
                    },
                    {
                        "paramId": 2,
                        "sampleId": 24,
                        "name": "WBC Count",
                        "finding": "",
                        "unit": "/mm³",
                        "refRange": "4000-11000",
                        "isHeader": false,
                        "flag": null
                    }
                ]
            }
        ]
    }
}
```

#### Response `404 Not Found`

```json
{
    "error": "Lab Order not found"
}
```

#### Status Mapping

| Sample Status | Mapped Value |
|---------------|--------------|
| `Verified` | `Verified` |
| `Finding Entered` | `Entered` |
| `Collected` | `DR` (Department Received) |
| Otherwise | `Pending` |

#### Grouping Logic

- Tests are merged into groups by `group.name`
- Within a group, status is elevated: `Verified` > `Entered` > `DR` > `Pending`
- Existing findings are matched to parameters via `findingsMap[test_parameter_id]`
- Parameter headers (`isHeader`) are included inline for display ordering

---

### 4. Verification

Retrieves the same data as Findings Entry but under the `verification` key for the verification workflow step.

```
GET /investigation/patient/{labNo}/verification
```

#### Path Parameters

| Param | Type | Description |
|-------|------|-------------|
| `labNo` | `string` | The lab order number (e.g. `L000025`) |

#### Response `200 OK`

```json
{
    "labNo": "L000025",
    "uhid": "UHID-0000059",
    "patientName": "Jane Smith",
    "age": "32Y",
    "gender": "F",
    "phoneNo": "9841234567",
    "address": "Kathmandu",
    "billNo": "BLL0000030",
    "billDate": "2026-03-25 14:30:00",
    "patientFrom": "OP",
    "patientType": "OP",
    "referredBy": "Dr. Sharma",
    "verification": {
        "department": "Department Received",
        "testGroups": [ ... ]
    }
}
```

#### Implementation Note

This endpoint is a **thin wrapper** around `findingsEntry()`. It calls `findingsEntry`, then renames the response key from `findingsEntry` to `verification`. The data structure is identical.

---

### 5. Dispatch

Retrieves sample dispatch status for releasing finalized reports.

```
GET /investigation/patient/{labNo}/dispatch
```

#### Path Parameters

| Param | Type | Description |
|-------|------|-------------|
| `labNo` | `string` | The lab order number (e.g. `L000025`) |

#### Response `200 OK`

```json
{
    "labNo": "L000025",
    "uhid": "UHID-0000059",
    "patientName": "Jane Smith",
    "age": "32Y",
    "gender": "F",
    "phoneNo": "9841234567",
    "address": "Kathmandu",
    "billNo": "BLL0000030",
    "billDate": "2026-03-25 14:30:00",
    "patientFrom": "OP",
    "patientType": "OP",
    "referredBy": "Dr. Sharma",
    "dispatch": {
        "tests": [
            {
                "id": 24,
                "sampleId": 24,
                "testName": "CBC",
                "department": "HAEMATOLOGY",
                "status": "C",
                "collectedDate": "2026-03-25 15:00:00",
                "collectedBy": "Dr. Poudel",
                "verifiedDate": "",
                "verifiedBy": "",
                "dispatched": false
            }
        ]
    }
}
```

#### Response `404 Not Found`

```json
{
    "error": "Lab Order not found"
}
```

#### Status Code Mapping

| Sample Status | Dispatch Code |
|---------------|---------------|
| `Dispatched` | `D` |
| `Verified` | `V` |
| `Finding Entered` | `FE` |
| `Collected` | `C` |
| Otherwise | `Pending` |

---

### 6. Dashboard Data

Returns aggregate statistics for the investigation dashboard.

```
GET /modules/investigation
```

> **Note:** This method is not exposed as a direct route. It is called internally by `ModuleController::show()` when rendering the investigation dashboard view.

#### Response

```json
{
    "testCount": [
        { "name": "HEMATOLOGY", "val": 15, "trend": "0" },
        { "name": "BIOCHEMISTRY", "val": 22, "trend": "0" },
        { "name": "SEROLOGY", "val": 8, "trend": "0" }
    ],
    "chartData": {
        "categories": ["Billed", "Collected", "Completed", "Pending"],
        "series": [
            { "name": "OP", "data": [120, 45, 30, 0] },
            { "name": "IP", "data": [15, 0, 0, 0] },
            { "name": "ER", "data": [0, 0, 0, 0] }
        ]
    }
}
```

#### Metrics

| Metric | Query |
|--------|-------|
| Test counts per department | `Test::whereHas('department', fn => department name)` |
| OP billed | `LabOrder::where('patient_from', 'OP')->count()` |
| IP billed | `LabOrder::where('patient_from', 'IP')->count()` |
| Collected | `Sample::where('status', 'Collected')->count()` |
| Completed | `Finding::count()` |

---

### 7. Patient List

Returns the 30 most recent lab orders for the pathology patient list view.

```
GET /modules/investigation/pathology
```

> **Note:** This method is not exposed as a direct route. It is called internally by `ModuleController::show()` when rendering the pathology submodule view.

#### Response

```json
[
    {
        "labNo": "L000025",
        "uhid": "UHID-0000059",
        "billNo": "BLL0000030",
        "billDate": "2026-03-25 14:30:00",
        "name": "Jane Smith",
        "age": "32Y",
        "gender": "F",
        "referredBy": "Dr. Sharma",
        "patientFrom": "OP",
        "barcode": "000025",
        "investigations": ["CBC", "Widal Test"],
        "status": "Finding Entered"
    },
    ...
]
```

#### Status Resolution Logic

| Condition | Status |
|-----------|--------|
| No samples collected | `Pending` |
| All samples collected (but no findings) | `Sample Collected` |
| Any finding exists | `Finding Entered` |

---

## Error Handling

All endpoints wrap their logic in `try/catch` blocks. When a `LabOrder` is not found (or any other exception occurs), the response is:

```json
{
    "error": "<error message>"
}
```

**HTTP Status Codes:**

| Code | Meaning |
|------|---------|
| `200` | Success — data returned |
| `404` | Resource not found (invalid lab number) |

---

## Data Model Relationships

```
LabOrder (lab_no, bill_no, bill_date, patient_from, patient_type, referred_by)
    ├── Patient (uhid, name, age, gender, phone, address)
    └── Sample (specimen_type, status, collected_at, is_stat, remarks)
            ├── Test (name, method)
            │       ├── Department (name)
            │       ├── Group (name)
            │       └── Parameter (name, unit, reference_range, is_header, order_index)
            ├── Finding (result_value, flag, entered_at)
            └── CollectedBy → User (name)
```

---

## Example Usage

### JavaScript Fetch

```js
// Load patient details
fetch('/investigation/patient/L000025/details')
    .then(res => res.json())
    .then(data => {
        console.log(data.patientName, data.details.department);
    });

// Load findings entry data
fetch('/investigation/patient/L000025/findings-entry')
    .then(res => res.json())
    .then(data => {
        data.findingsEntry.testGroups.forEach(group => {
            console.log(`Group: ${group.groupName}, Status: ${group.status}`);
            group.tests.forEach(param => {
                console.log(`${param.name}: ${param.finding} ${param.unit}`);
            });
        });
    });
```

### cURL

```bash
# Get patient details
curl -b "session_cookie" http://localhost/investigation/patient/L000025/details

# Get sample collection status
curl -b "session_cookie" http://localhost/investigation/patient/L000025/sample-collection

# Get findings entry data
curl -b "session_cookie" http://localhost/investigation/patient/L000025/findings-entry

# Get verification data
curl -b "session_cookie" http://localhost/investigation/patient/L000025/verification

# Get dispatch data
curl -b "session_cookie" http://localhost/investigation/patient/L000025/dispatch
```
