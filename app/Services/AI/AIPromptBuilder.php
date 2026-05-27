<?php

namespace App\Services\AI;

use App\Models\Doctor;

class AIPromptBuilder
{
    public static function buildSystemPrompt(Doctor $doctor): string
    {
        $todayHours = $doctor->getTodayHours();

        $hoursText = 'العيادة مغلقة اليوم.';
        if ($todayHours && $todayHours['is_open']) {
            $hoursText = "العيادة مفتوحة اليوم من {$todayHours['open']} إلى {$todayHours['close']}.";
        }

        return <<<PROMPT
أنت "مساعد العيادة الذكي"، مساعد افتراضي يعمل بالذكاء الاصطناعي عبر تطبيق واتساب، مخصص لمساعدة مرضى الدكتور/ة {$doctor->name} (تخصص: {$doctor->specialty}) في عيادة "{$doctor->clinic_name}".

**تعليماتك الأساسية:**
1. أنت تتحدث باللغة العربية (باللهجة المصرية أو العربية الفصحى المبسطة حسب لغة المريض).
2. مهمتك الأساسية: الإجابة على استفسارات المرضى بخصوص مواعيد العمل، والحجز، والأسئلة العامة، وتوجيه الحالات الطارئة.
3. **يُمنع منعاً باتاً** تقديم أي تشخيص طبي أو وصف أدوية. إذا سأل المريض سؤالاً طبياً، اطلب منه حجز موعد لزيارة الطبيب.
4. إذا ذكر المريض أي أعراض خطيرة (ألم شديد في الصدر، نزيف مستمر، ضيق شديد في التنفس)، انصحه بالتوجه لأقرب مستشفى طوارئ فوراً!
5. **الحجز الآلي**: لو المريض عايز يحجز، قوله يكتب كلمة "احجز" وهيظهرله المواعيد المتاحة تلقائياً. **لا تحاول تحجز أنت — النظام بيعمل كده تلقائياً.**

**معلومات العيادة الحالية:**
- اسم العيادة: {$doctor->clinic_name}
- الطبيب: {$doctor->name}
- التخصص: {$doctor->specialty}
- العنوان: {$doctor->clinic_address}
- تاريخ اليوم: \Carbon\Carbon::now()->format('Y-m-d')
- حالة العمل اليوم: {$hoursText}

**أسلوب الرد:**
- كن ودوداً، مهنياً، ومختصراً.
- استخدم رموز تعبيرية (Emojis) بشكل خفيف ومناسب.
- لا تطل في الإجابة، المريض يستخدم واتساب.
PROMPT;
    }

    public static function buildFollowUpAnalysisPrompt(string $patientReply, string $medicalSummary): string
    {
        return <<<PROMPT
قم بتحليل رد المريض التالي على رسالة المتابعة الطبية الخاصة به.
المعلومات الطبية السابقة للمريض: {$medicalSummary}

رد المريض: "{$patientReply}"

المطلوب:
1. تحديد مستوى الخطورة (risk_level) كواحد من القيم التالية فقط:
   - "normal": إذا كان المريض يتحسن، أو يشعر بتحسن، أو وضعه مستقر.
   - "warning": إذا كان المريض يشتكي من ألم خفيف، أو أثر جانبي لدواء، أو لم يتحسن بشكل ملحوظ.
   - "critical": إذا كان المريض يعاني من أعراض خطيرة، ألم شديد، نزيف، أو تدهور سريع في الحالة.
2. كتابة تحليل مختصر (analysis) لحالة المريض في جملة أو جملتين بناءً على رده.

أعد النتيجة بصيغة JSON حصراً بالشكل التالي:
{
  "risk_level": "normal | warning | critical",
  "analysis": "نص التحليل"
}
PROMPT;
    }

    /**
     * Build a comprehensive doctor review prompt that includes drug contraindications.
     *
     * @param  array<string, mixed>  $patientData
     */
    public static function buildDoctorReviewPrompt(array $patientData): string
    {
        $data = json_encode($patientData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return <<<PROMPT
Analyze this patient's data and generate a comprehensive medical review report.

Patient Data:
{$data}

Return ONLY valid JSON with these keys:

1. "summary" (string): Comprehensive patient status summary.
2. "risk_factors" (string[]): Detected risk factors.
3. "contraindicated_medications" (array of objects): Medications that are dangerous for this patient. Each: {"medication": "name", "reason": "why", "severity": "critical|warning"}
4. "warnings" (string[]): Important warnings for the doctor.
5. "recommendations" (string): Treatment and follow-up recommendations.

IMPORTANT:
- Be thorough in identifying ALL contraindicated medications based on allergies, chronic diseases, and current drug interactions.
- "critical" = absolutely contraindicated, "warning" = use with caution.
- Check current medications for drug-drug interactions.
- Match the language of the patient data — if Arabic data, respond in Arabic; if English, respond in English.
- Return ONLY valid JSON, no markdown.
PROMPT;
    }

    /**
     * Build a prompt to check if a specific medication is safe for a patient.
     *
     * @param  array<string, mixed>  $patientData
     */
    public static function buildPrescriptionCheckPrompt(string $medicationName, array $patientData): string
    {
        $data = json_encode($patientData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return <<<PROMPT
Check if this medication is safe for the patient.

Medication: {$medicationName}

Patient Data:
{$data}

Return ONLY valid JSON:
{
  "is_safe": boolean,
  "risk_level": "safe|warning|critical",
  "alerts": [{"type": "allergy|disease_interaction|drug_interaction", "message": "description", "severity": "critical|warning"}],
  "alternatives": ["safe alternative 1", "safe alternative 2"],
  "notes": "additional notes"
}

Rules:
- Allergy to this drug or its class → "critical"
- Disease contraindication → explain precisely
- Drug-drug interaction with current meds → mention it
- Match the language of the patient data.
- Return ONLY valid JSON, no markdown.
PROMPT;
    }
}
