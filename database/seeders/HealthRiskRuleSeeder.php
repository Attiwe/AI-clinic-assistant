<?php

namespace Database\Seeders;

use App\Models\HealthRiskRule;
use Illuminate\Database\Seeder;

class HealthRiskRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            // ══════════════════════════════════════════════════════
            // ── 1. Drug Interactions (تفاعلات دوائية) ──
            // ══════════════════════════════════════════════════════
            [
                'rule_code' => 'DRUG_INT_001',
                'condition_type' => 'drug_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['metformin', 'ميتفورمين', 'سيدوفاج', 'Cidophage'],
                    'drug_contains_secondary' => ['contrast', 'صبغة'],
                ],
                'finding_text_ar' => 'استخدام الميتفورمين بالتزامن مع الصبغات الفلورية/الأشعة بالمادة الملونة قد تزيد خطورة الحماض اللبني.',
                'recommended_action_ar' => 'يُوصى بإيقاف الميتفورمين مؤقتاً لمدة 48 ساعة قبل وبعد الفحص بالصبغة وتقييم وظائف الكلى.',
                'severity_level' => 'high',
                'source_reference' => 'FDA Metformin Safety Communication',
            ],
            [
                'rule_code' => 'DRUG_INT_002',
                'condition_type' => 'drug_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['warfarin', 'وارفارين', 'مادوفار', 'Marevan'],
                    'drug_contains_secondary' => ['aspirin', 'أسبرين', 'كتافلام', 'Cataflam', 'ibuprofen', 'إيبوبروفين', 'بروفين', 'Brufen'],
                ],
                'finding_text_ar' => 'تزامن مضادات التجلط (الوارفارين) مع مضادات التهاب غير استرويدية يزيد خطر النزيف الهضمي الحاد.',
                'recommended_action_ar' => 'مراجعة تحليل INR وتغيير المسكن إلى باراسيتامول إذا أمكن.',
                'severity_level' => 'high',
                'source_reference' => 'Chest Guideline Antithrombotic Therapy',
            ],
            [
                'rule_code' => 'DRUG_INT_003',
                'condition_type' => 'drug_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['ACE inhibitor', 'أسبكتون', 'Captopril', 'كابتوبريل', 'Enalapril', 'إنالابريل', 'Lisinopril'],
                    'drug_contains_secondary' => ['spironolactone', 'سبيرونولاكتون', 'ألداكتون', 'Aldactone'],
                ],
                'finding_text_ar' => 'الجمع بين تثبيط أنزيم تحويل الأنجيوتينسين ومدرات البول الموفرة للبوتاسيوم يرتبط بخطر فرط بوتاسيوم الدم.',
                'recommended_action_ar' => 'فحص مستويات البوتاسيوم بالدم ووظائف الكلى بشكل دوري.',
                'severity_level' => 'medium',
                'source_reference' => 'AHA/ACC Hypertension Guidelines',
            ],
            [
                'rule_code' => 'DRUG_INT_004',
                'condition_type' => 'drug_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['omeprazole', 'أوميبرازول', 'أوميز', 'Omez'],
                    'drug_contains_secondary' => ['clopidogrel', 'كلوبيدوجريل', 'بلافيكس', 'Plavix'],
                ],
                'finding_text_ar' => 'الأوميبرازول يقلل الفعالية المضادة للتخثر لـ Clopidogrel عبر تثبيط إنزيم CYP2C19.',
                'recommended_action_ar' => 'استبدال تثبيط مضخة البروتون بـ Pantoprazole أو H2 blocker.',
                'severity_level' => 'medium',
                'source_reference' => 'FDA Clopidogrel & Omeprazole warning',
            ],
            [
                'rule_code' => 'DRUG_INT_005',
                'condition_type' => 'drug_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['statin', 'ستاتين', 'Lipitor', 'ليبيتور', 'Atorvastatin', 'أتورفاستاتين', 'Crestor', 'كريستور'],
                    'drug_contains_secondary' => ['erythromycin', 'إريثروميسين', 'clarithromycin', 'كلاريثروميسين'],
                ],
                'finding_text_ar' => 'المضادات الحيوية من فئة الماكروليد تؤدي لزيادة تركيز الستاتين في الدم وارتفاع خطر اعتلال العضلات.',
                'recommended_action_ar' => 'إيقاف الستاتين مؤقتاً خلال فترة العلاج بالمضاد الحيوي.',
                'severity_level' => 'medium',
                'source_reference' => 'ESC Dyslipidemia Guidelines',
            ],
            [
                'rule_code' => 'DRUG_INT_006',
                'condition_type' => 'drug_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['salbutamol', 'سالبيوتامول', 'فنتولين', 'Ventolin', 'بخاخ'],
                    'drug_contains_secondary' => ['Beta Blocker', 'بيتا بلوكر', 'Concor', 'كونكور', 'Bisoprolol', 'Propranolol', 'أندرال', 'Atenolol', 'أتينولول'],
                ],
                'finding_text_ar' => 'استخدام فنتولين/سالبيوتامول (موسع شعب هوائية) مع مغلقات بيتا يُلغي مفعول كلا الدوائين ويزيد خطر التشنج القصبي.',
                'recommended_action_ar' => 'تجنب مغلقات بيتا غير الانتقائية تماماً. استخدام بيسوبرولول بحذر شديد فقط إذا كانت الضرورة القلبية ملحة.',
                'severity_level' => 'high',
                'source_reference' => 'GINA Guidelines - Beta-blocker Contraindications',
            ],
            [
                'rule_code' => 'DRUG_INT_007',
                'condition_type' => 'drug_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['digoxin', 'ديجوكسين', 'لانوكسين', 'Lanoxin'],
                    'drug_contains_secondary' => ['أميودارون', 'Amiodarone', 'Cordarone', 'كوردارون'],
                ],
                'finding_text_ar' => 'الأميودارون يرفع تركيز الديجوكسين في الدم بنسبة 70-100% مما يزيد خطر التسمم الديجيتالي.',
                'recommended_action_ar' => 'تخفيض جرعة الديجوكسين للنصف عند بدء الأميودارون ومراقبة مستوى الديجوكسين بالدم.',
                'severity_level' => 'high',
                'source_reference' => 'ACC/AHA Heart Rhythm Guidelines',
            ],

            // ══════════════════════════════════════════════════════
            // ── 2. Age & Condition Flags (تنبيهات العمر والحالة) ──
            // ══════════════════════════════════════════════════════
            [
                'rule_code' => 'AGE_COND_001',
                'condition_type' => 'age_condition_flag',
                'trigger_conditions' => [
                    'min_age' => 65,
                    'condition_contains' => ['سكري', 'diabetes', 'السكر', 'سكر الدم'],
                ],
                'finding_text_ar' => 'مرضى السكري فوق سن 65 يزداد لديهم خطر الهبوط الحاد في السكر وعدم التكيف مع التغيرات الدوائية.',
                'recommended_action_ar' => 'مراجعة خيارات العلاج الخافضة للسكر وتجنب السلفونيل يوريا ذات التجميع الطويل.',
                'severity_level' => 'medium',
                'source_reference' => 'ADA Standards of Medical Care in Diabetes - Older Adults',
            ],
            [
                'rule_code' => 'AGE_COND_002',
                'condition_type' => 'age_condition_flag',
                'trigger_conditions' => [
                    'min_age' => 60,
                    'condition_contains' => ['ضغط الدم', 'hypertension', 'الضغط', 'ارتفاع الضغط'],
                ],
                'finding_text_ar' => 'كبار السن المصابون بارتفاع ضغط الدم عرضة لهبوط الضغط الانتصابي والسقوط.',
                'recommended_action_ar' => 'تعديل الهدف العلاجي لضغط الدم بمرونة ومراقبة قياسات الضغط قائماً وجالساً.',
                'severity_level' => 'low',
                'source_reference' => 'ESC Hypertension Guidelines in Elderly',
            ],
            [
                'rule_code' => 'AGE_COND_003',
                'condition_type' => 'age_condition_flag',
                'trigger_conditions' => [
                    'max_age' => 12,
                    'condition_contains' => ['ربو', 'asthma', 'حساسية الصدر'],
                ],
                'finding_text_ar' => 'الأطفال المصابون بالربو يحتاجون لمتابعة دقيقة لمعدل النمو وتقنية استخدام البخاخات.',
                'recommended_action_ar' => 'التأكد من استخدام الغرفة التباعدية (Spacer) ومراجعة الجرعات حسب الوزن.',
                'severity_level' => 'medium',
                'source_reference' => 'GINA Pediatric Asthma Guidelines',
            ],
            [
                'rule_code' => 'AGE_COND_004',
                'condition_type' => 'age_condition_flag',
                'trigger_conditions' => [
                    'min_age' => 70,
                    'condition_contains' => ['هشاشة العظام', 'osteoporosis'],
                ],
                'finding_text_ar' => 'كبار السن الذين يعانون من هشاشة العظام معرضون بشكل مرتفع لكسور الورك والعمود الفقري عند السقوط.',
                'recommended_action_ar' => 'مراجعة مستويات فيتامين د والكالسيوم وإجراء تقييم شامل لخطر السقوط.',
                'severity_level' => 'low',
                'source_reference' => 'NOF Osteoporosis Clinical Guidelines',
            ],
            [
                'rule_code' => 'AGE_COND_005',
                'condition_type' => 'age_condition_flag',
                'trigger_conditions' => [
                    'min_age' => 50,
                    'condition_contains' => ['قصور الكلى', 'kidney', 'الكلى', 'renopathy'],
                ],
                'finding_text_ar' => 'المرضى فوق سن 50 المصابون بتراجع وظائف الكلى يتأثر لديهم التخلص من الأدوية الكلوية الإخراج.',
                'recommended_action_ar' => 'تعديل جرعات الأدوية بناءً على معدل الترشيح الكبيبي (eGFR).',
                'severity_level' => 'high',
                'source_reference' => 'KDIGO Clinical Practice Guideline',
            ],
            [
                'rule_code' => 'AGE_COND_006',
                'condition_type' => 'age_condition_flag',
                'trigger_conditions' => [
                    'min_age' => 40,
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'تصلب الشرايين', 'CAD', 'أمراض القلب', 'heart disease', 'الشريان التاجي', 'التاجية'],
                ],
                'finding_text_ar' => 'مريض مصاب بقصور الشرايين التاجية فوق سن 40 عرضة لنوبات قلبية حادة (جلطات) خصوصاً مع عوامل خطر إضافية.',
                'recommended_action_ar' => 'تقييم شامل لعوامل الخطر القلبية، متابعة الكولسترول والدهون، والتأكد من وجود أسبرين أو مضاد تجلط ضمن الخطة العلاجية.',
                'severity_level' => 'high',
                'source_reference' => 'ESC Guidelines on Chronic Coronary Syndromes 2019',
            ],
            [
                'rule_code' => 'AGE_COND_007',
                'condition_type' => 'age_condition_flag',
                'trigger_conditions' => [
                    'max_age' => 40,
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'الشريان التاجي', 'التاجية'],
                ],
                'finding_text_ar' => '⚠️ مريض في سن صغيرة (أقل من 40 سنة) مع قصور شرايين تاجية — قد يشير إلى عوامل وراثية أو فرط كولسترول عائلي يستوجب تقصياً عاجلاً.',
                'recommended_action_ar' => 'فحص جينات فرط الكولسترول العائلي (FH) ودراسة التاريخ العائلي لأمراض القلب المبكرة.',
                'severity_level' => 'high',
                'source_reference' => 'ESC/EAS Guidelines Familial Hypercholesterolemia 2020',
            ],

            // ══════════════════════════════════════════════════════
            // ── 3. Chronic Condition Flags (تفاعل أمراض مزمنة) ──
            // ══════════════════════════════════════════════════════
            [
                'rule_code' => 'CHRONIC_FLAG_001',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['سكري', 'diabetes', 'السكر'],
                    'condition_contains_secondary' => ['ضغط الدم', 'hypertension', 'ارتفاع الضغط'],
                ],
                'finding_text_ar' => 'وجود السكري وارتفاع ضغط الدم معاً يتضاعف معه خطر الاعتلال الوعائي الكلوي والقلبي.',
                'recommended_action_ar' => 'ضبط هدف الضغط تحت 130/80 واستخدام مثبطات ACE/ARB كخيار أول للحماية الكلوية.',
                'severity_level' => 'high',
                'source_reference' => 'ADA/ACC Consensus Statement',
            ],
            [
                'rule_code' => 'CHRONIC_FLAG_002',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['قصور القلب', 'heart failure', 'فشل القلب'],
                    'condition_contains_secondary' => ['قصور الكلى', 'kidney disease', 'الكلى'],
                ],
                'finding_text_ar' => 'المتلازمة القلبية الكلوية (Cardiorenal syndrome) تتطلب توازناً دقيقاً في السوائل ومدرات البول.',
                'recommended_action_ar' => 'مراقبة الوزن اليومي ووظائف الكلى ونسبة الصوديوم والبوتاسيوم.',
                'severity_level' => 'high',
                'source_reference' => 'ESC Heart Failure Guidelines',
            ],
            [
                'rule_code' => 'CHRONIC_FLAG_003',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['الربو', 'asthma', 'ربو'],
                    'condition_contains_secondary' => ['ارتجاع المريء', 'GERD', 'ارتجاع'],
                ],
                'finding_text_ar' => 'ارتجاع المريء يفرز حمضاً قد يثير القصبات الهوائية ويزيد من تهيج وسوء نوبات الربو.',
                'recommended_action_ar' => 'علاج ارتجاع المريء بفعالية يساعد في تحسين التحكم بنوبات الربو.',
                'severity_level' => 'low',
                'source_reference' => 'ACAD GERD and Airway Disease',
            ],
            [
                'rule_code' => 'CHRONIC_FLAG_004',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['النقرس', 'gout'],
                    'condition_contains_secondary' => ['قصور الكلى', 'kidney', 'الكلى'],
                ],
                'finding_text_ar' => 'مرضى النقرس المصابون بضعف الكلى تزداد لديهم احتمالية تبلور حمض اليوريك وصعوبة إخراجه.',
                'recommended_action_ar' => 'بدء علاج Allopurinol بجرعات منخفضة وتعديلها وفقاً لوظائف الكلى.',
                'severity_level' => 'medium',
                'source_reference' => 'ACR Guidelines for Management of Gout',
            ],
            [
                'rule_code' => 'CHRONIC_FLAG_005',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['سكري', 'diabetes'],
                    'condition_contains_secondary' => ['السمنة', 'obesity', 'سمنة'],
                ],
                'finding_text_ar' => 'اقتران السكري بالسمنة المفرطة يزيد مقاومة الأنسولين ويضاعف خطر الكبد الدهني غير الكحولي.',
                'recommended_action_ar' => 'التركيز على الخيارات الدوائية المفضلة لإنقاص الوزن مثل GLP-1 receptor agonists.',
                'severity_level' => 'medium',
                'source_reference' => 'AACE Obesity & Type 2 Diabetes Guidelines',
            ],
            [
                'rule_code' => 'CHRONIC_FLAG_006',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'الشريان التاجي', 'التاجية'],
                    'condition_contains_secondary' => ['سكري', 'diabetes', 'السكر'],
                ],
                'finding_text_ar' => 'اجتماع قصور الشرايين التاجية مع السكري يضاعف خطر النوبات القلبية الحادة والوفاة القلبية المفاجئة بشكل كبير.',
                'recommended_action_ar' => 'ضبط صارم للسكر (HbA1c < 7%) مع إضافة ستاتين وأسبرين ومراقبة دورية لإنزيمات القلب.',
                'severity_level' => 'high',
                'source_reference' => 'ACC/AHA Guidelines on Primary Prevention of CV Disease',
            ],
            [
                'rule_code' => 'CHRONIC_FLAG_007',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'الشريان التاجي', 'التاجية'],
                    'condition_contains_secondary' => ['ضغط الدم', 'hypertension', 'ارتفاع الضغط', 'الضغط'],
                ],
                'finding_text_ar' => 'مريض قصور شرايين تاجية مع ارتفاع ضغط الدم — الضغط غير المتحكم به يسرّع تصلب الشرايين ويزيد حمل القلب.',
                'recommended_action_ar' => 'ضبط الضغط تحت 130/80 مع تفضيل مثبطات ACE/ARB ومغلقات بيتا الانتقائية.',
                'severity_level' => 'high',
                'source_reference' => 'ESC Guidelines on Arterial Hypertension 2023',
            ],
            [
                'rule_code' => 'CHRONIC_FLAG_008',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'الشريان التاجي', 'التاجية'],
                    'condition_contains_secondary' => ['كولسترول', 'cholesterol', 'دهون', 'lipid'],
                ],
                'finding_text_ar' => 'ارتفاع الكولسترول مع قصور الشرايين التاجية يسرع تراكم الترسبات الدهنية في الشرايين.',
                'recommended_action_ar' => 'البدء بأعلى جرعة من الستاتين (high-intensity statin) مع هدف LDL أقل من 70 mg/dL.',
                'severity_level' => 'high',
                'source_reference' => 'ESC/EAS Dyslipidemia Guidelines 2019',
            ],

            // ══════════════════════════════════════════════════════
            // ── 4. Drug & Chronic Interactions (دواء + مرض مزمن) ──
            // ══════════════════════════════════════════════════════
            [
                'rule_code' => 'DRUG_CHRONIC_001',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['NSAIDs', 'إيبوبروفين', 'ibuprofen', 'فولتارين', 'Voltaren', 'diclofenac', 'ديكلوفيناك', 'كتافلام', 'بروفين', 'Brufen'],
                    'condition_contains' => ['قصور الكلى', 'kidney', 'الكلى'],
                ],
                'finding_text_ar' => 'استخدام مضادات التهاب غير الاسترويدية (NSAIDs) لدى مريض قصور الكلى يؤدي لتدهور متسارع في الفلترة الكلوية.',
                'recommended_action_ar' => 'تجنب الـ NSAIDs تماماً والاستعاضة عنها بالباراسيتامول أو المسكنات الموضعية.',
                'severity_level' => 'high',
                'source_reference' => 'KDIGO Renal Risk & Analgesic Practice',
            ],
            [
                'rule_code' => 'DRUG_CHRONIC_002',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['Beta Blocker', 'بيتا بلوكر', 'Concor', 'كونكور', 'Bisoprolol', 'Propranolol', 'أندرال', 'Atenolol', 'أتينولول'],
                    'condition_contains' => ['الربو', 'asthma', 'ربو'],
                ],
                'finding_text_ar' => 'مغلقات بيتا (حتى الانتقائية بجرعات عالية) قد تتسبب في تضيق الشعب الهوائية لدى مرضى الربو.',
                'recommended_action_ar' => 'استبدالها بأدوية ضغط/قلب من فئات أخرى مثل كاسرات قنوات الكالسيوم إذا أمكن.',
                'severity_level' => 'high',
                'source_reference' => 'GINA Guidelines Contraindications',
            ],
            [
                'rule_code' => 'DRUG_CHRONIC_003',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['كورتيزون', 'Cortisone', 'Prednisolone', 'بريدنيزولون', 'Dexamethasone', 'ديكساميثازون'],
                    'condition_contains' => ['سكري', 'diabetes', 'السكر'],
                ],
                'finding_text_ar' => 'الستيرويدات القشرية (الكورتيزون) ترفع مستويات السكر بالدم بشكل حاد وتزيد مقاومة الأنسولين.',
                'recommended_action_ar' => 'تكثيف مراقبة مستويات السكر وتعديل جرعات الأنسولين أو أدوية السكري مؤقتاً.',
                'severity_level' => 'high',
                'source_reference' => 'Endocrine Society Glucocorticoid Induced Hyperglycemia',
            ],
            [
                'rule_code' => 'DRUG_CHRONIC_004',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['NSAIDs', 'فولتارين', 'diclofenac', 'ibuprofen', 'كتافلام', 'بروفين', 'إيبوبروفين'],
                    'condition_contains' => ['قرحة المعدة', 'peptic ulcer', 'المعدة', 'قرحة'],
                ],
                'finding_text_ar' => 'تناول مسكنات NSAIDs لمريض لديه تاريخ قرحة معدية يضاعف خطر الانثقاب أو النزيف الهضمي العلوي.',
                'recommended_action_ar' => 'إضافة دواء حامي للمعدة (PPI) عند الضرورة القصوى أو تغيير المسكن.',
                'severity_level' => 'high',
                'source_reference' => 'ACG Peptic Ulcer Disease Guidelines',
            ],
            [
                'rule_code' => 'DRUG_CHRONIC_005',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['Metformin', 'ميتفورمين', 'سيدوفاج'],
                    'condition_contains' => ['قصور الكلى', 'kidney', 'الكلى'],
                ],
                'finding_text_ar' => 'الميتفورمين يفرز كلوياً، وانخفاض وظائف الكلى يزيد خطر التراكم الدوائي والتسمم بالحماض اللبني.',
                'recommended_action_ar' => 'تخفيض الجرعة للنصف إذا كان eGFR بين 30-45 وإيقافه كلياً إذا قل عن 30.',
                'severity_level' => 'high',
                'source_reference' => 'FDA Metformin Dosing & Renal Function Guidelines',
            ],
            [
                'rule_code' => 'DRUG_CHRONIC_006',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['salbutamol', 'سالبيوتامول', 'فنتولين', 'Ventolin', 'بخاخ'],
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'أمراض القلب', 'الشريان التاجي', 'التاجية', 'عدم انتظام ضربات القلب', 'arrhythmia'],
                ],
                'finding_text_ar' => '⚠️ استخدام السالبيوتامول (فنتولين) لمريض قصور الشرايين التاجية قد يسبب زيادة معدل ضربات القلب وانخفاض البوتاسيوم مما يزيد خطر اضطرابات النظم القلبي.',
                'recommended_action_ar' => 'مراقبة النبض ومستوى البوتاسيوم، واستبداله ببخاخ Ipratropium (أتروفنت) إذا أمكن أو تقليل الجرعة لأدنى حد فعال.',
                'severity_level' => 'high',
                'source_reference' => 'BNF Salbutamol Cardiac Warnings / ESC Coronary Guidelines',
            ],
            [
                'rule_code' => 'DRUG_CHRONIC_007',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['NSAIDs', 'إيبوبروفين', 'ibuprofen', 'فولتارين', 'Voltaren', 'diclofenac', 'ديكلوفيناك', 'كتافلام', 'بروفين'],
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'أمراض القلب', 'الشريان التاجي', 'التاجية', 'قصور القلب', 'heart failure'],
                ],
                'finding_text_ar' => 'استخدام مسكنات NSAIDs مع أمراض الشرايين التاجية أو قصور القلب يزيد خطر النوبات القلبية والاحتباس المائي.',
                'recommended_action_ar' => 'تجنب NSAIDs تماماً واستبدالها بباراسيتامول. في حالة الضرورة القصوى يُستخدم Naproxen بأقل جرعة لأقصر مدة.',
                'severity_level' => 'high',
                'source_reference' => 'AHA Scientific Statement: NSAIDs and Cardiovascular Risk',
            ],
            [
                'rule_code' => 'DRUG_CHRONIC_008',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'drug_contains' => ['كورتيزون', 'Cortisone', 'Prednisolone', 'بريدنيزولون', 'Dexamethasone', 'ديكساميثازون'],
                    'condition_contains' => ['هشاشة العظام', 'osteoporosis'],
                ],
                'finding_text_ar' => 'الاستخدام المزمن للكورتيزون يُسرّع فقدان كثافة العظام ويضاعف خطر الكسور لدى مرضى الهشاشة.',
                'recommended_action_ar' => 'إضافة فيتامين D + كالسيوم وفحص DEXA دوري. البدء بـ Bisphosphonates إذا كانت مدة العلاج متوقعة > 3 أشهر.',
                'severity_level' => 'medium',
                'source_reference' => 'ACR Glucocorticoid-Induced Osteoporosis Guidelines',
            ],

            // ══════════════════════════════════════════════════════
            // ── 5. Allergy-Based Standalone Flags ──
            // ══════════════════════════════════════════════════════
            [
                'rule_code' => 'ALLERGY_FLAG_001',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'allergy_contains' => ['إيبوبروفين', 'ibuprofen', 'بروفين', 'Brufen'],
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'الشريان التاجي', 'التاجية', 'أمراض القلب'],
                ],
                'finding_text_ar' => '⛔ المريض لديه حساسية مسجلة ضد الإيبوبروفين وهو مريض شرايين تاجية — يجب التأكد من عدم وصف أي مسكن من عائلة NSAIDs (بروفين/فولتارين/كتافلام) حيث تزيد خطر النوبة القلبية.',
                'recommended_action_ar' => 'الاكتفاء بالباراسيتامول كمسكن أساسي. في حالة الألم الشديد يُرجع للتقييم السريري لبدائل آمنة.',
                'severity_level' => 'high',
                'source_reference' => 'WHO Essential Medicines & Cardiovascular Contraindications',
            ],
            [
                'rule_code' => 'ALLERGY_FLAG_002',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'allergy_contains' => ['بنسلين', 'penicillin', 'أموكسيسيلين', 'amoxicillin', 'Augmentin', 'أوجمنتين'],
                ],
                'finding_text_ar' => '⚠️ المريض لديه حساسية مسجلة ضد البنسلين/الأموكسيسيلين — يجب تجنب جميع مشتقات البيتالاكتام وإبلاغ أي صيدلية أو مختبر.',
                'recommended_action_ar' => 'استخدام أزيثروميسين أو كينولون كبديل عند الحاجة لمضاد حيوي. مراجعة إمكانية حساسية متقاطعة مع السيفالوسبورينات.',
                'severity_level' => 'high',
                'source_reference' => 'AAAAI Penicillin Allergy Practice Parameter',
            ],
            [
                'rule_code' => 'ALLERGY_FLAG_003',
                'condition_type' => 'drug_chronic_interaction',
                'trigger_conditions' => [
                    'allergy_contains' => ['سلفا', 'sulfa', 'sulfonamide', 'سلفوناميد'],
                ],
                'finding_text_ar' => '⚠️ المريض لديه حساسية مسجلة من مجموعة السلفا — يشمل ذلك بعض مدرات البول ومضادات السكر.',
                'recommended_action_ar' => 'تجنب Trimethoprim/Sulfamethoxazole وبعض مدرات البول الثيازيدية. مراجعة كل دواء جديد لعدم احتوائه على مركبات سلفا.',
                'severity_level' => 'medium',
                'source_reference' => 'ACAAI Sulfonamide Allergy Guidance',
            ],

            // ══════════════════════════════════════════════════════
            // ── 6. Standalone Condition Flags (حالة مزمنة وحيدة)──
            // ══════════════════════════════════════════════════════
            [
                'rule_code' => 'SINGLE_COND_001',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['قصور الشرايين', 'coronary', 'شرايين', 'CAD', 'الشريان التاجي', 'التاجية', 'أمراض القلب التاجية'],
                ],
                'finding_text_ar' => 'المريض مسجل بتشخيص قصور الشرايين التاجية — يستوجب متابعة دورية لإنزيمات القلب ورسم قلب وضبط عوامل الخطر.',
                'recommended_action_ar' => 'التأكد من وجود أسبرين جرعة منخفضة + ستاتين + Beta Blocker (إن لم يكن ممنوعاً) ضمن الخطة العلاجية. متابعة الكولسترول كل 3 أشهر.',
                'severity_level' => 'medium',
                'source_reference' => 'ESC Guidelines on Chronic Coronary Syndromes 2019',
            ],
            [
                'rule_code' => 'SINGLE_COND_002',
                'condition_type' => 'chronic_condition_flag',
                'trigger_conditions' => [
                    'condition_contains' => ['قصور القلب', 'heart failure', 'فشل القلب', 'ضعف عضلة القلب'],
                ],
                'finding_text_ar' => 'المريض مسجل بقصور في عضلة القلب — يستوجب مراقبة الوزن اليومي ومتابعة أعراض احتباس السوائل.',
                'recommended_action_ar' => 'التأكد من وجود ACE/ARB + Beta Blocker + مدر للبول ضمن الخطة العلاجية. تقييد تناول الملح والسوائل.',
                'severity_level' => 'medium',
                'source_reference' => 'ESC Heart Failure Guidelines 2021',
            ],

            // ══════════════════════════════════════════════════════
            // ── 7. Preventive Monitoring Rules (متابعة وقائية - PLACEHOLDER) ──
            // ══════════════════════════════════════════════════════
            [
                'rule_code' => 'PREV_MON_001',
                'rule_version' => '1.0',
                'condition_type' => 'preventive_monitoring',
                'risk_type' => 'preventive_monitoring',
                'risk_category' => 'metabolic',
                'trigger_conditions' => [
                    'min_age' => 45,
                    'condition_contains' => ['ضغط الدم', 'سمنة', 'hypertension', 'obesity'],
                ],
                'finding_text_ar' => 'PLACEHOLDER - يحتاج مراجعة طبية: مؤشر خطورة استقلابي (عمر >= 45 مع ارتفاع ضغط الدم أو السمنة)',
                'potential_risk_ar' => 'مخاطر محتملة لتطور الاعتلال السكري أو متلازمة الأيض',
                'recommended_action_ar' => 'متابعة وقائية: إجراء فحص السكر التراكمي (HbA1c) ووظائف الأيض',
                'monitoring_action_ar' => 'فحص السكر التراكمي HbA1c وفحص نسبة الدهون بالدم (Lipid Profile)',
                'monitoring_interval' => 6,
                'monitoring_interval_unit' => 'months',
                'time_horizon' => '1-3 سنوات',
                'severity_level' => 'medium',
                'evidence_strength' => 'moderate',
                'verification_status' => 'draft',
                'source_reference' => 'ADA Diabetes Care Standards / Expert Guidance (PLACEHOLDER)',
            ],
            [
                'rule_code' => 'PREV_MON_002',
                'rule_version' => '1.0',
                'condition_type' => 'preventive_monitoring',
                'risk_type' => 'preventive_monitoring',
                'risk_category' => 'renal',
                'trigger_conditions' => [
                    'drug_contains' => ['metformin', 'ميتفورمين', 'سيدوفاج', 'Cidophage'],
                    'condition_contains' => ['السكري', 'diabetes', 'ضغط الدم'],
                ],
                'finding_text_ar' => 'PLACEHOLDER - يحتاج مراجعة طبية: متابعة دورية لوظائف الكلى لدى مرضى السكري الخاضعين للميتفورمين',
                'potential_risk_ar' => 'مخاطر محتملة لتأثر معدل الترشيح الكلي (eGFR) وانخفاض امتصاص فيتامين ب12',
                'recommended_action_ar' => 'متابعة سريرية: فحص كفاءة الكلى (Serum Creatinine & eGFR) ومستوى ب12',
                'monitoring_action_ar' => 'تحليل وظائف الكلى eGFR + قياس مستوى فيتامين B12 بالدم',
                'monitoring_interval' => 12,
                'monitoring_interval_unit' => 'months',
                'time_horizon' => 'سنوي مستمر',
                'severity_level' => 'low',
                'evidence_strength' => 'strong',
                'verification_status' => 'draft',
                'source_reference' => 'KDIGO Clinical Practice Guideline for Diabetes Management in CKD (PLACEHOLDER)',
            ],
            [
                'rule_code' => 'PREV_MON_003',
                'rule_version' => '1.0',
                'condition_type' => 'preventive_monitoring',
                'risk_type' => 'preventive_monitoring',
                'risk_category' => 'cardiovascular',
                'trigger_conditions' => [
                    'min_age' => 50,
                    'condition_contains' => ['السكري', 'diabetes', 'ارتفاع الكوليسترول', 'hyperlipidemia'],
                ],
                'finding_text_ar' => 'PLACEHOLDER - يحتاج مراجعة طبية: تقييم المخاطر الوعائية لدى مرضى السكري كبار السن',
                'potential_risk_ar' => 'عوامل خطر قلبية ووعائية تستدعي المتابعة التصلبية الوقائية',
                'recommended_action_ar' => 'متابعة سريرية: تخطيط قلب كهربائي (ECG) وتقييم الشرايين المحيطية',
                'monitoring_action_ar' => 'رسم قلب ECG سنوي + فحص نبض الشرايين الطرفية',
                'monitoring_interval' => 12,
                'monitoring_interval_unit' => 'months',
                'time_horizon' => '2-5 سنوات',
                'severity_level' => 'medium',
                'evidence_strength' => 'strong',
                'verification_status' => 'draft',
                'source_reference' => 'ACC/AHA Cardiovascular Risk Prevention (PLACEHOLDER)',
            ],
        ];

        foreach ($rules as $ruleData) {
            HealthRiskRule::updateOrCreate(
                ['rule_code' => $ruleData['rule_code']],
                $ruleData
            );
        }
    }
}
