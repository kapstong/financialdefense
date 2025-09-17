# ATIERA Finance Suite — Finance & Cross‑Department BPA Read‑Me

This repository contains the **Finance** module for the ATIERA hotel–restaurant platform. It implements General Ledger, AR/AP, Collections, Disbursements, Budget Management, and Reporting, and exposes REST endpoints that **other departments** call to post operational activity.

> **What changed in this revision**
> - Folded in the latest **BPA connections** for **HR**, **Logistics 1 (Procurement & Warehousing)**, and **Logistics 2 (Fleet & Transport)** based on the provided diagrams.
> - Clarified *what each upstream module sends to Finance*, the *endpoints it uses*, and the *GL/budget effect*.
> - Added compact **data contracts** so teams can map payloads quickly.
> - Kept existing security and environment notes; tightened posting rules and examples.

---

## What Finance Covers
- **General Ledger & Journals** – canonical posting layer, chart of accounts, double‑entry
- **Accounts Receivable & Collections** – folios, POS on‑account, events, payments, actions
- **Accounts Payable & Vendors** – supplier bills, credit notes, aging
- **Disbursements (Cash/Bank)** – vendor/employee payments, refunds, advances
- **Budget Management** – department/period plans, variance vs. actuals
- **Reporting** – P&L, balance sheet, cash flow, AR/AP aging, outlet/department KPIs

### Additional features
MFA (TOTP), CSRF, JWT for API, CORS allow‑list, secure file uploads, API management, AI assistant, caching, and comprehensive logs.

---

## How Other Departments Plug In (from current BPAs)

### Human Resources (Talent → Compensation)
**Modules**: Applicant & Onboarding, Training, Core HCM, HR Analytics, Performance, Competency, Social Recognition, **ESS**, Shift & Schedule, **Time & Attendance**, **Timesheet**, **Leave**, **Claims & Reimbursements**, **Payroll**, HMO/Benefits, Compensation Planning.  
**Finance touchpoints**:
- **Payroll runs** → multi‑line **GL journals** (`POST /api/v1/journal`) per cost center & account map; **disbursement batches** to banks (`POST /api/v1/disbursements`).
- **Statutory remittances** (SSS/PhilHealth/HDMF, withholding tax) → **AP bills** (`POST /api/v1/bills`) + scheduled **disbursements**.
- **Leave accruals, overtime premiums, allowances** → **period accrual journals** (`/journal`) with `employee_id`, `cost_center`, and `period`.
- **Claims & reimbursements** (ESS) → AP bills tagged to an **employee‑vendor**; payout via **disbursements**.
- **HMO/benefits premiums** → vendor **bills**; **loan/advance** issuance & repayment via **disbursements** + clearing entries.

**Data contract (minimum)**: `employee_id`, `pay_period_start/end`, `lines[{account_code|map_key, cost_center, amount, tax_code?, ref_no}]`, `payout_mode`, `bank_batch_id?`.

---

### Logistics 1 — Procurement & Warehousing
**Modules**: Procurement & Sourcing (PSM), Smart Warehousing (SWS), Document Tracking & Logistics Records (DTLR), Project Logistics Tracker (PLT), Asset Lifecycle & Maintenance (ALMS).  
**Flow**: **PR → PO → GRN/DR → Supplier Invoice → Payment**.  
**Finance touchpoints**:
- **Vendor master & bills** → `POST /api/v1/vendors`, `POST /api/v1/bills` (lines with `item_id/sku`, `qty`, `unit_cost`, `vat/ewt`, `warehouse_id`, `project_id?`).
- **GR/IR accruals** at receipt; **reversal** on invoice match → `POST /api/v1/journal`.
- **Payments** (check/EFT) → `POST /api/v1/disbursements` (auto applies to open bills).
- **Inventory consumption/COGS** and **capex capitalization & depreciation** → `POST /api/v1/journal` (dimensions: `cost_center`, `item_id`, `asset_id`).
- **Budget gating** on PR/PO and project materials → `GET/POST /api/v1/budgets` for availability checks and movements.

**Data contract (minimum)**: `po_no`, `grn_no?`, `vendor_id`, `invoice_no?`, `doc_date`, `lines[{sku|item_id, qty, unit_cost, vat_code|rate, ewt_code?, asset_flag?, cost_center}]`.

---

### Logistics 2 — Fleet & Transportation
**Modules**: Fleet & Vehicle Mgmt (FVM), Vehicle Reservation & Dispatch (VRDS), Driver & Trip Performance, Transport Cost Analysis & Optimization (TCAO).  
**Finance touchpoints**:
- **Fuel, repairs, parts** → **AP bills** (`/bills`); **trip advances/liquidations** → **disbursements** with liquidation journals.
- **Trip costs allocation** by vehicle/route/department → **journals** (`/journal`) with dimensions `vehicle_id`, `route_id`, `cost_center`.
- **Budget** by fleet class/department → `GET /api/v1/reports?type=budget-variance` + `POST /api/v1/budgets` for adjustments.

**Data contract (minimum)**: `trip_id`, `vehicle_id`, `cost_center`, `expense_type`, `amount`, `supplier_id?`, `ref_docs[]`.

---

## Finance Endpoints (integration surface)
- **Rooms & Folios**: `GET/POST /api/v1/rooms`, `GET/POST /api/v1/folios`
- **POS Transactions**: `GET/POST /api/v1/pos/transactions`
- **Accounts/Journal**: `GET /api/v1/accounts`, `POST /api/v1/journal`
- **Vendors & Bills (AP)**: `GET/POST /api/v1/vendors`, `GET/POST/PUT/DELETE /api/v1/bills`
- **Disbursements**: `GET/POST/PUT/DELETE /api/v1/disbursements`
- **Collections (AR)**: `GET/POST /api/v1/collections`
- **Budgets**: `GET/POST/PUT/DELETE /api/v1/budgets`
- **Reports**: `GET /api/v1/reports?type=...`
- **Schedules/Share**: `GET/POST /api/v1/schedules`, `GET/POST /api/v1/share`

**Auth/CORS**: Session auth for internal UI; JWT (HS256) for integrations; origins enforced via allow‑list.

---

## Posting Rules (quick guide)
- **Every external event → a GL impact**. If you can’t map a line to an account, send a `map_key` and Finance will resolve it via the **account mapping matrix**.
- **Dimensions** (`cost_center`, `department`, `project_id`, `vehicle_id`, `item_id`, `employee_id`) are encouraged on all lines for analytics.
- **Taxes**: pass `vat_code` and (if applicable) `ewt_code`. The engine computes VAT/EWT per PH rules.
- **Accruals**: receipt/usage before invoice/payment must post via `/journal` and auto‑reverses upon match.
- **Attachments**: send source docs (DR, OR/SI, receipts) to `/uploads` and reference in payloads.

---

## PH Compliance Notes
VAT 12% (output/input, exempt/zero‑rated), EWT and final taxes (BIR 2307 support), OR/SI sequencing & void/return trail, EIS readiness, and payroll remittances (SSS/PhilHealth/HDMF).

---

## Where in Code
- **Router**: `api/v1/index.php`
- **CORS/Response/Auth/Validation**: `api/v1/includes/Cors.php`, `ApiResponse.php`, `ApiAuth.php`, `ApiValidator.php`
- **Endpoints**: `api/v1/endpoints/` (accounts, accounts_receivable, auth, bills, collections, disbursements, folios, journal, pos, reports, rooms, schedules, share, vendors)
- **Budgets API**: `api/v1/budgets.php`
- **Web UI**: `index.php`, `login.php`, `logout.php`, `profile.php`, `settings.php`, `General Ledger.php`, `Accounts Receivable.php`, `Accounts Payable.php`, `Collections.php`, `Disbursement.php`, `Budget Management.php`, `Reports.php`
- **Security**: `includes/auth.php`, `includes/csrf.php`, `includes/mfa.php`, `mfa-setup.php`
- **AI & Chatbot**: `includes/ai-assistant.php`, `chatbot.php`
- **Utilities**: `includes/env.php`, `includes/layout.php`, `includes/notifications.js`, `includes/sidebar-icons.js`, `includes/moji-fix.js`
- **Admin & Setup**: `create-admin.php`, `setup_database.php`, `add_reference_id.php`, `api-management.php`
- **DB**: `config/database.php`, `database/schema.sql`, `check_table.php`
- **Logs/Uploads/Cache**: `logs/`, `uploads/`, `cache/`
- **Testing**: `test_*.php`, `debug_api.html`, `comprehensive_test.php`

---

## Environment & Quick Start
1. Copy `.env.example` → `.env` and set DB, JWT, and CORS.
2. Import `database/schema.sql`; run `setup_database.php` (creates admin with MFA support).
3. Serve the project root (e.g., `/financial` in Apache or nginx).
4. Use the UI **or** call REST endpoints under `/api/v1`.
5. Optional: connect external **Payroll** (`../PAYROLL/change-password.php`) for user sync and posting.

### Default Users
- `admin` — full access (password per seed/setup)
- `accountant` — password `accountant123` if created by `setup-config.php` bootstrap

### Accountant Dashboard
- Login as `accountant` redirects to `accountant.php` which mirrors the admin UI and focuses on: Login, Disbursement, Budget Management, Collection, General Ledger, Accounts Receivable/Payable, Account Management, and Reports per the use‑case diagram.

---

## Next Steps
- Finalize module‑level payload specs (HR, Logistics 1 & 2) and publish JSON Schemas.
- Complete default **account mapping matrix** per department & tax code.
- Add reporting extracts for **BIR/EIS** and bank recon templates.
#   f i n a n c i a l d e f e n s e  
 