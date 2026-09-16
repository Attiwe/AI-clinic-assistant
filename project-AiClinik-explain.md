# 🏥 AI Clinic Assistant — Project Walkthrough
### مساعد العيادة الذكي — دليل المشروع الشامل

---

## 1. What Is This Project?

**AI Clinic Assistant** is a **multi-tenant SaaS platform** for managing private medical clinics. It is built on **Laravel 13 (PHP 8.3)** with a Blade + Tailwind CSS v4 frontend. The platform ties together three core pillars:

| Pillar | Description |
|--------|-------------|
| 🏢 **Clinic Operations** | Full day-to-day clinic management — patients, appointments, finance, pharmacy |
| 📱 **WhatsApp Automation** | 24/7 AI-powered booking and follow-ups over Meta WhatsApp Cloud API |
| 🤖 **Medical AI** | Dual AI engines (OpenAI GPT-4o + Anthropic Claude) for summaries, safety checks, risk analysis |

---

## 2. User Roles

The system has **four distinct user roles**, each with its own dashboard and route group:

| Role | Route File | Description |
|------|-----------|-------------|
| **Doctor** | `routes/doctor.php` | The main tenant — manages their clinic, patients, and all features |
| **Patient** | `routes/web.php` | Accesses their portal via a secure token link (no login required) |
| **Pharmacist** | `routes/pharmacy.php` | Views and dispenses prescriptions sent from linked clinics |
| **Super Admin** | `routes/admin.php` | Manages all doctor accounts, subscriptions, and platform health |
| **Service Provider** | `routes/service_provider.php` | External labs/radiology centers that receive medical requests |

---

## 3. Architecture Overview

```
┌─────────────────────────────────────────────────────────┐
│                    Browser / Client                      │
│              (Blade + Tailwind CSS v4 + Vite)           │
└──────────────────────┬──────────────────────────────────┘
                       │ HTTP / WebSocket
┌──────────────────────▼──────────────────────────────────┐
│                  Laravel 13 Application                  │
│  ┌───────────┐ ┌──────────────┐ ┌────────────────────┐  │
│  │  Routes   │ │ Middleware   │ │    Controllers     │  │
│  │(9 files)  │ │(Auth, Branch,│ │  (34 controllers)  │  │
│  │           │ │ Tenant, etc.)│ │                    │  │
│  └───────────┘ └──────────────┘ └────────────────────┘  │
│  ┌───────────────────────────────────────────────────┐  │
│  │               Service Layer                        │  │
│  │  AccountingService | PatientService | AIService   │  │
│  │  AppointmentService | WhatsAppService | ...       │  │
│  └───────────────────────────────────────────────────┘  │
│  ┌───────────────────────────────────────────────────┐  │
│  │            Background Job Queue (13 Jobs)          │  │
│  │  WhatsApp | AI Summary | Reminders | Reports ...  │  │
│  └───────────────────────────────────────────────────┘  │
└──────────────────────┬──────────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────────┐
│                    MySQL Database                        │
│               (49 Models / 68 Migrations)               │
└──────────────────────┬──────────────────────────────────┘
                       │
        ┌──────────────┼──────────────┐
        ▼              ▼              ▼
   OpenAI API    Claude API    Meta WhatsApp
  (GPT-4o)    (Anthropic)    Cloud API
```

---

## 4. Module Breakdown

### 👤 Patient Management
- **Model:** `Patient.php` (16 KB — the largest model, reflecting its central role)
- **Controller:** `PatientController.php`
- Full medical profile: allergies, chronic diseases, blood type, surgical history
- **Flagging system** — red warning flags with custom notes (e.g., "pregnant", "renal failure")
- **Soft delete** (archive/restore without permanent loss)
- **Bulk import engine** (`app/ImportEngine/`) — Excel/CSV with smart column detection
- Export to PDF/Excel
- Patient conditions tracked in a dedicated `PatientCondition` table

### 📅 Appointments
- **Model:** `Appointment.php`
- **Controller:** `AppointmentController.php`
- Status workflow: `scheduled → confirmed → completed / cancelled / missed`
- Conflict detection prevents double-booking
- Chief complaint and visit notes per appointment
- Fee tracking columns (consultation fee, discount, payment method)
- Booking source tracking (manual vs. online vs. WhatsApp)

### 💊 Prescriptions & Pharmacy
- **Models:** `Prescription.php`, `Pharmacy.php`, `ClinicMedicine.php`, `ClinicSale.php`
- Digital prescriptions linked to appointments
- **AI safety check** — prescription cross-checked against patient allergies and history
- Secure shareable links (token-based, no login needed)
- Direct dispatch to external pharmacies
- Internal clinic pharmacy (POS) with barcode support and real-time inventory updates

### 💬 WhatsApp Integration
- **Service:** `app/Services/WhatsApp/`
- **Webhook:** `CloudApiWebhookController.php`
- Full integration with **Meta WhatsApp Cloud API**
- Incoming messages dispatched to `ProcessIncomingWhatsAppMessage` job
- **Quota management** (`WhatsappQuota` model) — per-doctor message limits by subscription plan
- Local `booking-simulator` blade view for development testing without consuming API credits
- Messages stored in `WhatsappMessage` model for audit trails

### 🤖 AI Engine (Dual: OpenAI + Claude)
- **Services:** `OpenAIService.php` (18KB), `ClaudeService.php` (15KB)
- **Pattern:** Factory pattern — swappable AI provider without changing application logic
- **AIPromptBuilder.php** (31KB — largest AI file) — builds rich, patient-context-aware prompts
- **AiContextBuilderService.php** — assembles the full patient context for AI calls
- Use cases:
  - Medical summaries (`AiSummary` model + `GenerateAISummaryJob`)
  - Prescription drug safety checks
  - Post-visit follow-up response analysis + risk classification
  - Patient portal chat (context-aware answers based on actual patient record)
  - **Vision AI** (`AiVisionLabService.php`) — reads radiology/lab images

### 📊 AI Health Risk Module
- **Models:** `HealthRiskRule.php`, `PatientRiskReport.php`
- **Controller:** `HealthRiskController.php`
- **Service:** `app/Services/HealthRisk/`
- Doctor-defined rules (e.g., "BMI > 35 = high risk")
- `TrendRiskPredictionService.php` — detects deteriorating trends in session data
- Risk reports attached to patient records

### 💬 Follow-Ups & Escalation
- **Model:** `FollowUp.php`
- **Job:** `SendPostVisitFollowUpJob.php`, `ScanAndSendAutoFollowUpRemindersJob.php`
- **Service:** `AiEscalationService.php`
- Automated post-visit WhatsApp check-ins (24h / 48h after appointment)
- AI analyzes patient replies → classifies as **Normal / Warning / Critical**
- Critical → triggers `DoctorNotification` → doctor sees real-time alert in dashboard
- Doctor can write a direct reply from dashboard → saved to patient portal

### 🦷 Dental & Orthodontics Module
- **Models:** `DentalTooth.php`, `OrthodonticCase.php`, `OrthodonticSession.php`, `OrthodonticPayment.php`, `OrthodonticPhoto.php`
- Interactive 32-tooth dental chart (click per tooth → set status)
- Orthodontic case management with auto-generated installment schedules
- Progress photo gallery (before/during/after)

### 🏋️ Physiotherapy Module
- **Model:** `PhysioSession.php`
- Pain scale (0–10) tracking per session
- Range of Motion (ROM) documentation
- Prescribed home exercises (reps/sets/goals)
- Trend charts across sessions

### 🥗 Nutrition Module
- **Model:** `NutritionSession.php`
- BMI auto-calculation and trend charts
- Macronutrient goals (protein/carbs/fats/calories)
- **Sends nutrition plan as an image card directly to WhatsApp** (`SendNutritionPlanWhatsAppJob`)

### 🔬 Radiology Module
- **Models:** `Radiology.php`, `RadiologyFile.php`
- Upload and link radiology images/PDFs to patient records
- **AI vision analysis** of uploaded radiology files (`AiVisionLabService.php`)

### 🏢 Multi-Branch Management
- **Model:** `Branch.php`
- Each doctor can manage multiple clinic branches
- Branch switcher in dashboard — all data (patients, appointments, pharmacy, cash register) is automatically scoped to the active branch via `session('active_branch_id')`
- Per-branch working hours, logo, address, and phone

### 💰 Accounting & Finance
- **Service:** `AccountingService.php` (15KB)
- **Models:** `Transaction.php`, `DailyCashRegister.php`, `Expense.php`
- Revenue from appointments + pharmacy sales
- Operational expense tracking with categories
- **Daily Cash Register:** open with starting balance → record all transactions → close with reconciliation (actual vs. book)
- Financial report export (Excel/PDF)

### 🏥 Medical Requests (External Lab/Radiology)
- **Models:** `MedicalRequest.php`, `MedicalRequestAttachment.php`, `MedicalRequestStatusHistory.php`
- Doctor sends request to registered service providers (labs, imaging centers)
- Status history tracking
- Attachment support

### 💊 Medication Reminders
- **Models:** `MedicationSchedule.php`, `MedicationDoseLog.php`, `AutoFollowUpReminder.php`
- **Jobs:** `SendMedicationReminderWhatsAppJob.php`, `SendMedicationReminderPushJob.php`
- **Service:** `DoseGeneratorService.php`, `MedicationAdherenceService.php`, `MedicationScheduleService.php`
- Auto-generate dose schedules from prescription data
- Send reminders via WhatsApp AND Web Push notifications
- Track adherence (taken / missed / late)

### 🌐 Patient Portal
- **Route:** `/patient-portal/{token}`
- **Service:** `PatientPortalTokenService.php`
- Secure, token-based access (no patient login needed)
- View full medical record, appointments, prescriptions, radiology reports
- Upload documents (patient-side)
- Context-aware AI chat grounded in their actual records
- Doctor direct messages visible here

### 👥 Staff Management
- **Model:** `StaffMember.php`
- **Controller:** `StaffController.php` + `StaffDashboardController.php`
- Invite staff to access a limited view of the dashboard
- Staff role is scoped — route file: `routes/staff.php`

### 🔔 Notifications
- **Models:** `DoctorNotification.php`, `PharmacyNotification.php`, `ServiceProviderNotification.php`
- **Service:** `WebPushService.php`
- In-app real-time notifications (mark read, bulk delete)
- Web push notifications (via browser push subscription stored in `PatientPushSubscription`)
- Unique notification key prevents duplicate entries

---

## 5. Background Jobs (Queue Workers)

All heavy, slow, or external operations are offloaded to queued jobs:

| Job | Trigger | What It Does |
|-----|---------|--------------|
| `ProcessIncomingWhatsAppMessage` | Webhook fires | Runs AI booking tree, saves conversation |
| `GenerateAISummaryJob` | Doctor taps "Generate Summary" | Calls OpenAI/Claude, saves `AiSummary` |
| `SendAiSummaryViaWhatsAppJob` | After summary generated | Sends summary to patient via WhatsApp |
| `SendAppointmentReminderJob` | Scheduled console command | Sends 24h-before reminders |
| `SendPostVisitFollowUpJob` | After appointment completion | Sends 24h/48h check-in messages |
| `ScanAndSendAutoFollowUpRemindersJob` | Cron | Scans due follow-up reminders and sends them |
| `DispatchFollowUpMessageJob` | Follow-up creation | Schedules the follow-up WhatsApp message |
| `SendNutritionPlanWhatsAppJob` | Doctor taps "Send Plan" | Sends nutrition card image to patient |
| `SendWeeklyDoctorReportJob` | Weekly cron | Emails doctor a clinic performance report |
| `GenerateMedicationDosesJob` | Prescription saved | Generates full dose schedule |
| `DispatchMedicationRemindersJob` | Cron | Dispatches all due medication reminders |
| `SendMedicationReminderWhatsAppJob` | Due dose time | WhatsApp reminder to patient |
| `SendMedicationReminderPushJob` | Due dose time | Browser push notification to patient |

---

## 6. Data Model Summary (49 Models)

```
Core:           Patient, Doctor, Branch, User, Admin, StaffMember
Appointments:   Appointment, FollowUp, AutoFollowUpReminder
Prescriptions:  Prescription, Pharmacy, PharmacyNotification
Finance:        Transaction, DailyCashRegister, Expense, ClinicSale, ClinicSaleItem
Pharmacy:       ClinicMedicine, WhatsappQuota, WhatsappMessage
AI:             AiConversation, AiSummary, HealthRiskRule, PatientRiskReport
Radiology:      Radiology, RadiologyFile
Dental:         DentalTooth
Orthodontics:   OrthodonticCase, OrthodonticSession, OrthodonticPayment, OrthodonticPhoto
Physio:         PhysioSession
Nutrition:      NutritionSession
Medication:     MedicationSchedule, MedicationDoseLog
Medical Info:   PatientMedicalInfo, PatientCondition, PatientImport
Portal:         PatientPortalMessage, PatientPushSubscription, PatientNotificationPreference
Service:        ServiceProvider, ServiceProviderUser, ProviderType, MedicalRequest, MedicalRequestAttachment, MedicalRequestStatusHistory
Notifications:  DoctorNotification, ServiceProviderNotification
```

---

## 7. Tech Stack Summary

| Layer | Technology |
|-------|-----------|
| **Backend Framework** | Laravel 13 (PHP 8.3) |
| **Frontend** | Blade Templates + Tailwind CSS v4 (via Vite) |
| **Database** | MySQL (68 migration files) |
| **Queue System** | Laravel Queues (13 background jobs) |
| **AI Providers** | OpenAI GPT-4o + Anthropic Claude |
| **Messaging** | Meta WhatsApp Cloud API |
| **Push Notifications** | Web Push API (browser push) |
| **Testing** | Pest v4 + PHPUnit v12 |
| **Code Style** | Laravel Pint |
| **Deployment** | Laravel Cloud / Nixpacks (nixpacks.toml present) |
| **Import Engine** | Custom `app/ImportEngine/` (SpreadsheetParser, SmartColumnMapper, FailedRowsExport) |

---

## 8. Key Architectural Patterns

| Pattern | Where Used |
|---------|-----------|
| **Multi-Tenancy** | Every query scoped by `doctor_id` + `branch_id` |
| **Factory Pattern** | AI service selection (OpenAI vs Claude swappable) |
| **Repository Pattern** | `app/Repositories/` |
| **Action Classes** | `app/Actions/` — single-purpose business operations |
| **DTOs** | `app/DTOs/` — typed data transfer objects |
| **Observer Pattern** | `app/Observers/` — auto-trigger logic on model events |
| **Event/Listener** | `app/Events/` + `app/Listeners/` — decoupled domain events |
| **Policy Pattern** | `app/Policies/` — per-model authorization |
| **Service Layer** | `app/Services/` — 25+ services separating business logic from controllers |
| **Queue Jobs** | `app/Jobs/` — 13 async background workers |

---

## 9. Security Highlights

- **Token-based patient portal** — unique signed token per patient, revocable by doctor
- **Prescription public links** — secure, expirable, no login required
- **API keys stored encrypted** per doctor (OpenAI key, WhatsApp credentials)
- **Idempotency service** (`IdempotencyService.php`) — prevents duplicate webhook processing
- **Subscription limits** (`SubscriptionLimitService.php`) — enforces plan-based feature gates
- **Digital signatures** (`DigitalSignatureService.php`) — signs medical documents
- **Policies & Gates** for all sensitive operations

---

## 10. Views Structure (30 modules)

```
resources/views/
├── admin/           ← Super admin panel
├── appointments/    ← Appointment management
├── accounting/      ← Financial reports
├── branches/        ← Multi-branch management
├── cash-register/   ← Daily cash register
├── clinic-medicines/← Pharmacy inventory
├── clinic-sales/    ← POS sales
├── dashboard/       ← Doctor dashboard
├── dental/          ← Tooth chart
├── expenses/        ← Expense tracking
├── follow-ups/      ← Post-visit follow-ups
├── medical-requests/← External lab requests
├── notifications/   ← Notification center
├── nutrition/       ← Nutrition sessions
├── orthodontics/    ← Orthodontic cases
├── patients/        ← Patient management
├── pharmacy/        ← Pharmacist dashboard
├── physio/          ← Physiotherapy sessions
├── prescriptions/   ← Digital prescriptions
├── public/          ← Patient portal + booking pages
├── radiologies/     ← Radiology management
├── service-provider/← SP dashboard
├── settings/        ← Clinic settings
├── staff/           ← Staff management
├── subscription/    ← Plan upgrade UI
└── booking_simulator.blade.php ← WhatsApp flow dev tool
```

---

*Generated: August 26, 2026 — AI Clinic Assistant Project Walkthrough*

<!-- this is a  idea implementain -->

نعم، بكل تأكيد! ينفع جداً وبشدة تطبيق الـ RAG على هذا المشروع، بل إن طبيعة مشروع مساعد العيادة الذكي (AI Clinic Assistant) ومكوناته تجعله بيئة مثالية ونموذجية لتطبيق تقنيات الـ RAG (Retrieval-Augmented Generation) والـ Agentic RAG.
في الواقع، بنية مشروعك الحالي تحتوي بالفعل على نواة ممتازة مهيأة للـ RAG [5، 10]. إليك تفصيل كيف ولماذا ينفع تطبيق الـ RAG عليه، وأين يمكنك توظيفه بدقة:
أين وكيف يمكنك تطبيق الـ RAG في مشروعك؟
1. بوابة المريض والدردشة الطبية المخصصة (Patient Portal Chat)

    الفكرة: يمتلك المريض بوابة خاصة به للوصول إلى سجله الطبي.
    تطبيق الـ RAG: بدلاً من إتاحة دردشة عامة للذكاء الاصطناعي قد تهلوس بإجابات طبية خاطئة، يتم تطبيق RAG مخصص لكل مريض؛ حيث يقوم النظام بتحويل ملف المريض، وتاريخ الحساسية، والأمراض المزمنة، والتحاليل المرفوعة إلى متجهات (Embeddings) [3، 10، 29]. عندما يسأل المريض الشات: "هل يتعارض دواء كذا مع حالتي؟"، يقوم الـ RAG باسترجاع بياناته الخاصة فوراً وصياغة إجابة دقيقة 100% مستندة إلى ملفه الشخصي الفعلي [5، 10].

2. مساعد الطبيب ودعم اتخاذ القرار (Clinical Decision Support)

    الفكرة: الأطباء بحاجة لمراجعة السجلات الطبية الضخمة للمريض بسرعة وتجنب الأخطاء الطبية [4، 5].
    تطبيق الـ RAG: عند كتابة الطبيب لوصفة طبية جديدة، يستطيع نظام الـ RAG البحث الفوري والآلي في قاعدة بيانات الحساسية الخاصة بالمريض والتقارير الطبية السابقة، وعمل فحص أمان (AI safety check) للتأكد من عدم وجود تضارب دوائي أو تعارض مع التاريخ المرضي الموثق في ملفه [4، 5]. كذلك، يمكن تطبيق RAG خارجي يسترجع المعلومات من بروتوكولات علاجية ومراجع طبية معتمدة لمساعدة الطبيب في التشخيص الصحيح.

3. أتمتة الردود الطبية والحجوزات عبر واتساب (WhatsApp Support RAG)

    الفكرة: يتلقى النظام رسائل من المرضى عبر WhatsApp Cloud API لحجز المواعيد والاستفسارات [1، 5].
    تطبيق الـ RAG: يمكنك تزويد العميل الذكي بملفات العيادة (مثل: مواعيد العمل، تخصصات الأطباء، الأسئلة الشائعة، الفروع والخدمات المتاحة) وتخزينها في قاعدة بيانات متجهات [8، 25، 29]. عندما يستفسر المريض عبر واتساب عن خدمات العيادة، يتخذ العميل الذكي إجراءً باستخدام نمط ReAct للبحث في ملفات العيادة والإجابة بدقة دون تدخل بشري [26، 28].

4. تحليل الأشعة والتقارير الطبية بالرؤية (Vision AI & RAG)

    الفكرة: يرفع المرضى صور أشعة وتقارير مختبرات.
    تطبيق الـ RAG: يمكن استخدام تقنيات الـ RAG لاسترجاع التقارير والتحليلات السابقة ومقارنتها عبر الـ Vision AI بالتقارير الحالية لتتبع تطور الحالة الصحية للمريض بدقة وإصدار تقرير مخاطر متكامل [5، 6].

لماذا يُعتبر الـ RAG حلاً حيوياً (حياة أو موت) لمشروعك؟

    منع الهلوسة الطبية (Zero Hallucination): في الطب، خطأ واحد قد يكلف حياة إنسان. الـ RAG يضمن أن نموذج الذكاء الاصطناعي (سواء GPT-4o أو Claude) لا يفتي من ذاكرته العامة، بل يقتصر إلزاميًا على المعلومات الطبية الفعلية الموثقة في ملف المريض أو المراجع الطبية المعتمدة المرفوعة [5، 25].
    التعامل مع كميات ضخمة من البيانات الطبية: ملف المريض قد يحتوي على عشرات الصفحات والتحاليل. الـ RAG يضمن استخراج الأجزاء ذات الصلة فقط بسؤال الطبيب أو المريض دون تجاوز حدود سعة النموذج (Context Window Limit) وتوفير التكلفة [25، 30].

كيف يمكنك دمج الـ RAG تقنياً مع الـ Tech Stack الحالي؟

    البنية التحتية مهيأة: مشروعك مبني بـ Laravel 13 ويستخدم OpenAI GPT-4o و Claude.
    التعديل المطلوب: تحتاج فقط إلى دمج قاعدة بيانات متجهات (Vector Database). وبما أن قاعدة بياناتك الأساسية هي MySQL، يمكنك استخدام إضافات برمجية مخصصة للـ Vectors، أو ربط المشروع بقاعدة بيانات خارجية سحابية مثل Pinecone (كما هو مشروح في الفيديو) لتخزين واسترجاع نصوص التقارير وسجلات المرضى بعد تحويلها لـ Embeddings [13، 29].

🎧 ملاحظة: فكرة مشروعك قوية ومتكاملة جداً! ما رأيك أن ننشئ دليلاً خطوة بخطوة يوضح لك كيف تبني كود الـ RAG لربط ملفات المرضى في Laravel مع محرك الـ AI لتفعيل ميزة الشات الآمن؟