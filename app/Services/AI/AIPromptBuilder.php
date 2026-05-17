<?php

namespace App\Services\AI;

use App\Models\Doctor;
use Carbon\Carbon;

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
}
