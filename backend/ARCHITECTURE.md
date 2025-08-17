# Architecture & Decisions

- **Stack**: Laravel 11 (API) + Sanctum (SPA auth) + SQLite (dev) + Pest + PHPStan (lvl 8) + Pint.
- **Domain**:
  - `Campaign` — owner, summary/description, category, department, media, goal, match, timeline, status.
  - `Donation` — amount, currency, payment `method`, `is_recurring`, `is_anonymous`, `note`, status, reference.
  - `Setting` — simple key/value config for admin-controlled parameters.
  - `Audit` — append-only event log for key actions.
- **Payments**: `PaymentGatewayInterface` with `NullGateway` default to keep provider pluggable.
- **Admin**: Users (RBAC fields on `users`), Settings (key/value), Overview KPIs, Finance (summary/CSV), Health, Audits.
- **DTO/Shape**: API returns **frontend-friendly** keys (`image`, `media`, `goal`, `raised`, `match`, `daysLeft`, `createdAt`) to avoid mapping in the Vue store.
- **Security**: Sanctum session auth; `admin` Gate; model policies for campaign ownership.
- **Performance**: aggregation via SQL `SUM` with selective indexes; pagination on all list endpoints.
- **Testing**: feature tests for campaigns, donations, settings; can be extended for admin endpoints.
- **Assumptions**: 
  - Payroll/ACH/card are abstracted to `method` only; actual PSP integration is TBD.
  - Refunds/chargebacks mocked at 0 until real PSP chosen.
