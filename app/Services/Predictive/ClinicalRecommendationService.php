<?php

namespace App\Services\Predictive;

class ClinicalRecommendationService
{
    /**
     * Generate actionable, physician-centric clinical suggestions based on category and risk factors.
     *
     * @param  array<string, mixed>  $context
     * @return array<int, string>
     */
    public function generate(string $category, array $context): array
    {
        $recommendations = [];

        switch ($category) {
            case 'metabolic':
                $recommendations[] = 'إعادة تقييم ومتابعة سكر الدم الصائم (FPG) والسكر التراكمي (HbA1c) خلال 3-6 أشهر وفق التقدير السريري للطبيب.';
                if (! empty($context['has_corticosteroids'])) {
                    $recommendations[] = 'مراجعة جرعة ومدة العلاج بالكورتيزون، مع تقييم إمكانية خفض الجرعة تدريجياً (Tapering) إن سمحت الحالة.';
                }
                if (! empty($context['elevated_bmi'])) {
                    $recommendations[] = 'النظر في تحويل المريض لعيادة التغذية العلاجية لوضع خطة مستهدفة لخفض مؤشر كتلة الجسم بنسبة 5-7%.';
                }
                $recommendations[] = 'متابعة قياسات محيط الخصر وضغط الدم الشرياني لاستبعاد متلازمة الأيض (Metabolic Syndrome).';
                break;

            case 'renal':
                $recommendations[] = 'جدولة فحص دوري لوظائف الكلى (Serum Creatinine, Urea) ومعدل الترشيح الكبيبي (eGFR) قبل أي جرعة علاجية قادمة.';
                if (! empty($context['has_nsaids'])) {
                    $recommendations[] = 'الحذر الشديد من الاستخدام المتكرر لمضادات الالتهاب اللاستيرويدية (NSAIDs) واستبدالها بمسكنات أكثر أماناً كلوياً (مثل Paracetamol).';
                }
                if (! empty($context['has_chemo'])) {
                    $recommendations[] = 'التأكد من بروتوكول الإماهة الوريدية الجيدة (Pre & Post Hydration) لتقليل السمية الكلوية للعلاج الكيميائي.';
                }
                $recommendations[] = 'فحص نسبة الألبومين إلى الكرياتينين في البول (Urine ACR) للكشف المبكر عن البيلة البروتينية.';
                break;

            case 'cardiovascular':
                $recommendations[] = 'مراجعة جدول قراءات ضغط الدم الدورية المسجلة والتأكد من الوصول للضغط المستهدف (< 130/80 mmHg).';
                $recommendations[] = 'طلب فحص الدهون الشامل (Lipid Profile: Total Cholesterol, LDL, HDL, Triglycerides) لتقييم المخاطر الوعائية.';
                $recommendations[] = 'إجراء تخطيط قلب كهربائي (ECG) روتيني عند الزيارة القادمة.';
                break;

            case 'hepatic':
                $recommendations[] = 'إجراء فحص متابعة لإنزيمات الكبد (ALT, AST, Total Bilirubin, Alkaline Phosphatase) بعد شهر واحد.';
                $recommendations[] = 'مراجعة الأدوية ذات الاستقلاب الكبدي والتأكد من ملاءمة الجرعات الحالية.';
                break;

            case 'medication_safety':
                $recommendations[] = 'مراجعة التداخل الدوائي المرصود بين الأدوية الحالية، وضبط توقيت تناول الجرعات أو البحث عن بديل علاجي متكافئ.';
                $recommendations[] = 'تنبيه المريض للأعراض الجانبية المحتملة وضرورة التواصل الفوري في حال ظهور أي أعراض تحسسية.';
                break;

            default:
                $recommendations[] = 'المتابعة السريرية الدورية وإعادة التقييم عند الزيارة القادمة.';
                break;
        }

        return $recommendations;
    }
}
