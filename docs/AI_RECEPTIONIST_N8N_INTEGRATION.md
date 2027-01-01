# AI Receptionist — n8n / WhatsApp Integration Contract

Status: integration specification and gap assessment based on repository inspection on 2026-12-18. Proposed endpoints below are not claimed to exist.

## 1. Goal and ownership
Build an Arabic/English WhatsApp AI receptionist. n8n orchestrates conversations; Laravel remains the source of truth for tenant resolution, clinic data, patient records, availability, booking, conflict prevention and conversation/handoff state.
Intents: clinic FAQs, hours/location/services/prices, doctors/specialties, real availability, patient lookup/create, appointment booking, human support handoff, and safe escalation of clinical/urgent questions. The bot must not diagnose or prescribe.

## 2. Confirmed repository facts

### API authentication and current routes
routes/api.php currently wraps its routes in auth:sanctum, tenant, subscription and throttle:60,1 middleware.
Existing read routes include GET /api/patients, /api/patients/{patient}, /api/patients/search/{term}, /api/appointments, /api/appointments/{appointment}, /api/appointments/daily/{date}, /api/follow-ups and /api/follow-ups/pending.
These are authenticated application routes, not a dedicated machine-to-machine receptionist API. Do not expose a doctor's Sanctum session token or reuse a browser session for n8n.

### Tenant and branch
The API group uses tenant middleware. The repository also has branch-scoping middleware and CurrentBranch context; staff are restricted to their assigned branch. Resolve clinic/doctor and branch on the server from a verified WhatsApp phone_number_id mapping. Never trust clinic_id or branch_id supplied by a customer.

### Existing WhatsApp implementation
Confirmed files: app/Services/WhatsApp/CloudApiWhatsAppService.php; app/Services/WhatsApp/WhatsAppDriverFactory.php; app/Http/Controllers/CloudApiWebhookController.php; config/services.php; docs/whatsapp_setup_guide.md.
routes/web.php exposes GET and POST /webhook/whatsapp/cloud. The WhatsApp factory resolves doctor-specific whatsapp_phone_number_id and whatsapp_access_token. This indicates doctor-specific sending credentials are supported by the current abstraction; it does not prove whether each tenant has a separate Meta App.
config/services.php reads WHATSAPP_CLOUD_API_URL, WHATSAPP_CLOUD_VERIFY_TOKEN and WHATSAPP_CLOUD_APP_SECRET.

## 3. Proposed receptionist API contract — implement or verify before use
Recommended versioned prefix: /api/v1/integrations/receptionist. The following routes are proposals, not existing endpoints.

| Purpose | Proposed method/path | Behavior |
|---|---|---|
| Resolve inbound number | POST /clinics/resolve-whatsapp | Resolve tenant/doctor/branch from verified phone_number_id. |
| Clinic profile | GET /clinic/profile | Public clinic name, address, hours, services, locale and safe FAQs. |
| Prices | GET /clinic/prices | Active public consultation/service prices and currency. |
| Doctors | GET /doctors | Active doctors/specialties filtered by branch. |
| Availability | GET /availability | Return real bookable slots for doctor/specialty, branch and date range. |
| Patient lookup | POST /patients/lookup | Search by normalized phone within resolved tenant only. |
| Patient create | POST /patients | Create only after checking for existing patient and collecting minimum required fields. |
| Booking | POST /appointments | Revalidate slot atomically, create appointment, return stable booking ID. |
| Human handoff | POST /conversations/{id}/handoff | Persist human ownership, assign/notify staff and pause bot. |
| Conversation state | GET/PATCH /conversations/{id} | Read/update ownership, status and safe message metadata. |
| Resume bot | POST /conversations/{id}/resume | Explicitly return control to bot after staff closes/resumes. |

### Authentication proposal
Add dedicated machine-to-machine authentication (scoped per tenant), such as a rotatable X-Clinic-Integration-Key stored hashed, or OAuth client credentials if supported by the existing architecture. Enforce tenant scope, abilities, revocation, rate limits and audit logging. Do not use one global secret across clinics. Current auth:sanctum routes do not establish that an n8n integration credential already exists.

### Response format proposal
Success: { data: {}, meta: { request_id: 'server-generated-id' } }.
Error: { error: { code: 'SLOT_UNAVAILABLE', message: 'The selected slot is no longer available.', request_id: 'server-generated-id' } }.
Use 400 validation, 401/403 auth/scope, 404 missing resource, 409 booking conflict, 422 business validation and 429 rate limit. Never return stack traces or unnecessary patient data.

## 4. Booking correctness and idempotency
Booking must re-check availability inside a database transaction and enforce existing overlap/duplicate rules. Add Idempotency-Key support to patient/appointment creation, persisted with tenant, operation, request hash and original response. Same key/same payload returns the original result; same key/different payload returns 409.
Return HTTP 409 with code SLOT_UNAVAILABLE when the slot was taken. Until idempotency exists, n8n must not blindly retry a booking POST after a timeout; first query status using a request identifier.

## 5. WhatsApp Cloud API configuration
The current factory reads doctor.whatsapp_phone_number_id and doctor.whatsapp_access_token. Global config includes WHATSAPP_CLOUD_API_URL, WHATSAPP_CLOUD_VERIFY_TOKEN and WHATSAPP_CLOUD_APP_SECRET.
Prefer Laravel's existing WhatsApp sender or a narrowly scoped send-message API. If n8n sends directly to Meta Graph API, Laravel must securely provide the correct tenant Phone Number ID and credential. Never put tokens in workflow JSON, prompts, logs or execution output.
Confirm whether each tenant owns a separate WhatsApp number/token or a shared Meta App manages multiple numbers. Map verified Meta phone_number_id to the correct doctor/tenant.
Webhook hardening: validate Meta signature using app secret; verify GET challenge; deduplicate inbound Meta message IDs; respond quickly and queue long-running work; respect the 24-hour customer-service window and approved templates outside it; never log tokens or full sensitive payloads.

## 6. Recommended n8n workflow
1. Inbound WhatsApp event: either Laravel receives Meta webhook and forwards a sanitized event to n8n, or Meta routes to n8n by an explicitly designed fan-out. Do not register competing callbacks accidentally.
2. Verify source and deduplicate by provider message ID.
3. Resolve tenant using verified phone_number_id.
4. Load conversation state; if human owns it, do not generate bot replies.
5. Intent router: FAQ, prices, doctors, availability, booking, human request, clinical/urgent escalation.
6. Call Laravel for tenant data, patient lookup/create, availability and booking. Never access production DB directly from n8n.
7. Before booking, repeat doctor, branch, date and time and require explicit customer confirmation.
8. Send response through Laravel sender or narrowly scoped send endpoint.
9. Human handoff persists ownership, notifies support, gives customer an acknowledgement and stops bot replies.
10. Log request IDs and safe operational metadata; retry only idempotent operations.
Use sub-workflows for FAQ, availability/booking and handoff. Minimize personal/medical data sent to the LLM.

## 7. Human support behavior
Persist conversation and ownership state in Laravel, not only n8n execution memory. On customer request, complex complaint, billing dispute, clinical question, repeated misunderstanding or uncertainty: set human ownership/bot_paused, notify support and tell the customer a human will follow up. While handoff is active, the bot must not reply except a configured acknowledgement. Staff reply from the Laravel dashboard through authenticated staff APIs. Staff explicitly closes the case or selects Return to AI before bot resumes. Audit bot/staff messages, assignments and state transitions.

## 8. Data minimization and safety
Collect only fields required by clinic policy. MVP recommendation: patient name and WhatsApp phone. Ask for date of birth or national ID only if there is a documented operational/legal need; do not request national ID by default. Do not diagnose, prescribe or make clinical decisions. Escalate clinical questions to qualified staff. For urgent symptoms, direct the customer to local emergency services and do not leave them waiting in a support queue. Confirm clinic-specific escalation contact and approved wording.

## 9. Secrets and decisions required before production
- Public Laravel base URL and TLS status.
- Dedicated n8n machine-to-machine credential after implementation.
- Meta App ID, App Secret, webhook verify token and Graph API version.
- Per-tenant Phone Number ID and access token, or confirmed shared-app credential model.
- Support destination and staff assignment rules.
- Clinic hours, public pricing/services policy and language defaults.
- Required patient booking fields.
- Clinic emergency contact and approved emergency wording.
- LLM provider/model and API key. A Claude web subscription is not an API credential.
- Conversation and execution-log retention policy.
Store all secrets in deployment secret storage; never commit them.

## 10. Gaps identified in inspected code
1. Dedicated scoped receptionist/M2M API authentication is not shown in routes/api.php.
2. Public clinic profile, pricing, doctor and availability endpoints are not present in the inspected API route file.
3. Patient-create and appointment-create endpoints are not present in the inspected API route file; listed patient/appointment routes there are read-only.
4. No Idempotency-Key implementation was confirmed in the inspected integration surface.
5. Conversation persistence and human assignment/handoff/resume contract must be confirmed or implemented.
6. Confirm webhook signature validation, inbound deduplication and tenant mapping before production.
7. Confirm encryption at rest and tenant management for WhatsApp credentials.

## 11. Implementation order
1. Add integration credential model/middleware, tenant-scoped abilities, audit logging and rate limits.
2. Implement clinic resolve/profile, doctors, prices and availability read endpoints.
3. Implement patient lookup/create and transactional booking with idempotency.
4. Implement conversation/handoff/resume persistence and staff notification.
5. Harden Meta webhook signature validation, message deduplication and queue dispatch.
6. Build n8n workflows against the final contract using a test tenant and test phone numbers.
7. Add Pest tests for cross-tenant isolation, auth, validation, booking conflicts, idempotency, duplicate webhooks and handoff.
8. Run the full test suite and security review before production.

---
**Implementation status on this branch:** a first Laravel integration slice has been added (tenant-scoped bearer tokens, clinic profile/availability, patient lookup/create, idempotent appointment booking, WhatsApp send, handoff/list/resume APIs, and a clinic-staff inbox). This is not yet production-ready: automated tests and runtime validation have not been run from this GitHub-only editing session; the n8n workflow itself still needs to be created/imported and connected to credentials; deployment secrets and Meta settings remain environment-specific. Do not enable forwarding in production until the checklist below is completed.

## 12. Owner decisions confirmed on 2026-12-18

- WhatsApp Business is optional per doctor/clinic. The current implementation only activates the WhatsApp channel when that doctor has WhatsApp credentials; clinics without WhatsApp are not forced to connect it. A web-chat channel is not part of this implementation slice.
- Patient conversations requiring a human are routed to the clinic's own staff inbox in Laravel. Platform owner / super-admin support is not a recipient of patient conversations.
- OpenAI is the intended LLM provider. Reuse the existing OpenAIService/provider abstraction where appropriate; configure an OpenAI API key securely. A ChatGPT web subscription is not an API key.
- Keep channel adapters separate from the receptionist conversation/intent/booking logic so WhatsApp and web chat share the same backend behavior.


## 13. Laravel implementation added on init-automation

The following endpoints are now registered under `/api/v1/integrations/receptionist` and require a tenant integration Bearer token:
- `POST /auth/login` — exchange existing doctor email/password for a 30-day scoped integration Bearer token (rate-limited; requires approved, active doctor and active subscription).
- `GET /clinic/profile` — clinic identity, default branch and working hours.
- `GET /availability?date=YYYY-MM-DD&branch_id=...` — real slots from AvailableSlotService.
- `POST /patients/lookup` and `POST /patients` — phone-based lookup and minimal patient creation.
- `POST /appointments` — patient-scoped appointment creation; requires `Idempotency-Key`.
- `POST /messages/send` — sends WhatsApp through the existing doctor-specific driver.
- `POST /conversations/handoff`, `GET /conversations`, `POST /conversations/{id}/resume`.

Credential login for Postman/n8n:
- `POST /api/v1/integrations/receptionist/auth/login` accepts the existing doctor's `email` and `password`, plus an optional token `name`.
- The endpoint verifies the doctor account and requires approval, active status, and an active subscription.
- It returns a scoped Bearer token valid for 30 days. The database stores only its SHA-256 hash.
- Send the returned `data.access_token` as `Authorization: Bearer ...` on receptionist API requests. Postman collection tests save it automatically as `integration_token`.
- Login is rate-limited to 5 attempts per minute. Never place real credentials in a shared collection or commit them.

Manual CLI token generation remains available as an administrative fallback:
```bash
php artisan migrate
php artisan receptionist:token {doctor_id} --name="n8n receptionist" --days=365
```
The command displays the plain token once. The database stores only its SHA-256 hash.

Optional Laravel-to-n8n inbound forwarding:
- `RECEPTIONIST_N8N_WEBHOOK_URL`
- `RECEPTIONIST_N8N_WEBHOOK_SECRET`
- `RECEPTIONIST_FORWARD_INBOUND=false` (keep false until the n8n webhook is configured and tested)
Laravel pauses its own automated replies for a conversation currently owned by clinic staff. If forwarding is enabled and n8n accepts the event, Laravel's existing AI/booking handler is skipped for that message.

Clinic staff inbox:
- Web routes: `/receptionist-inbox`, reply and close actions.
- Staff permissions: `receptionist_inbox.view` and `receptionist_inbox.manage`.
- Access is restricted to the doctor's tenant and, for staff, their assigned branch.
- No patient-conversation inbox is added to the platform super-admin area.

## 14. Remaining pre-production checklist

- Create/import the n8n workflow and configure its webhook, LLM credentials and Laravel Bearer credential.
- Confirm the n8n webhook validates `X-Receptionist-Secret`; use HTTPS and avoid saving patient message bodies in workflow execution logs.
- Add Pest coverage for M2M authentication, cross-tenant/branch isolation, patient creation, idempotency, booking conflicts, handoff and staff inbox permissions.
- Run `php artisan migrate --pretend`, `php artisan route:list`, Pint and the relevant Pest suite in the project runtime.
- Configure `WHATSAPP_CLOUD_APP_SECRET` in production; webhook POSTs now fail closed in production if it is missing.
- Review WhatsApp 24-hour customer service window/template rules, privacy retention, emergency wording and clinic-specific public prices/services before enabling the AI workflow.
- Configure and verify Meta webhook subscriptions and test with a non-production clinic number.
