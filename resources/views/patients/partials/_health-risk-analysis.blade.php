{{-- AI Clinical Decision Support: Health Risk Monitoring Partial --}}
<div class="card bg-white text-gray-900 shadow-sm rounded-2xl p-4 sm:p-6 border border-gray-200/90 mb-6">
    <div
        class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-100 pb-4 mb-6">
        <div class="flex items-start gap-3">
            <span
                class="p-2.5 bg-amber-50 text-amber-600 rounded-xl border border-amber-200/80 shadow-2xs shrink-0 mt-0.5">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </span>
            <div>
                <h3 class="font-bold text-base sm:text-lg text-gray-900 flex items-center gap-2">
                    رصد عوامل الخطر الصحية والمتابعة الوقائية (CDS)
                </h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">أختر التوصيات بناءً على النتائج — تُعرض للدكتور
                    فقط ولا يتم إرسال أي نص للمريض دون موافقة صريحة.</p>
            </div>
        </div>

        <form action="{{ route('health-risk.analyze', $patient) }}" method="POST" class="w-full sm:w-auto"
            onsubmit="const b=this.querySelector('button[type=submit]'); if(b){ b.disabled=true; b.innerText='⏳ جاري التحليل...'; }">
            @csrf
            <button type="submit"
                class="btn bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs sm:text-sm py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all cursor-pointer w-full sm:w-auto">
                ⚡ طلب تحليل AI للمخاطر والمتابعة
            </button>
        </form>
    </div>

    @if($latestRiskReport)
        @php
            $statusEnum = $latestRiskReport->status;
            $rawFindings = (array) ($latestRiskReport->raw_findings ?? []);
            $displayMessage = $latestRiskReport->edited_message_ar ?? $latestRiskReport->formatted_message_ar;

            $safetyFindings = array_filter($rawFindings, fn($f) => ($f['risk_type'] ?? 'safety') === 'safety');
            $preventiveFindings = array_filter($rawFindings, fn($f) => ($f['risk_type'] ?? 'safety') === 'preventive_monitoring');
        @endphp

        <!-- Latest Report Container -->
        <div class="bg-gray-50/70 rounded-2xl border border-gray-200/80 p-4 sm:p-5 space-y-6 shadow-2xs">

            <!-- Report Status & Meta Info -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-200/60 pb-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-gray-600">حالة الفحص :</span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <span>{{ $statusEnum->icon() }}</span>
                        <span>{{ $statusEnum->label() }}</span>
                    </span>
                    @if($latestRiskReport->content_safety_flagged)
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-red-700 border border-red-200"
                            title="تحذير: النص يحتوي مصطلحات تقتضي صياغة يدوية أدق">
                            ⚠️ تنبيه صياغة
                        </span>
                    @endif
                </div>

                <div class="text-[11px] text-gray-500 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>تاريخ التحليل: {{ $latestRiskReport->created_at->format('Y-m-d H:i') }}</span>
                    @if($latestRiskReport->rule_version)
                        <span>إصدار القواعد: {{ $latestRiskReport->rule_version }}</span>
                    @endif
                    @if($latestRiskReport->reviewedBy)
                        <span>راجعها: د. {{ $latestRiskReport->reviewedBy->name }}</span>
                    @endif
                </div>
            </div>

            <!-- Content Safety Warning Callout if flagged -->
            @if($latestRiskReport->content_safety_flagged)
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-red-800 text-xs flex items-start gap-2.5">
                    <span class="text-base shrink-0">🚨</span>
                    <div>
                        <strong class="font-bold block mb-0.5 text-red-900">ملاحظة حماية المحتوى:</strong>
                        النص المولد بواسطة الذكاء الاصطناعي يحتمل استخدامه لمصطلحات تشخيصية أو احتمالية. يرجى مراجعة الصياغة في
                        حقل التعديل أدناه قبل اعتماد الرسالة.
                    </div>
                </div>
            @endif

            <!-- Structured Findings Display & Checkbox Selection -->
            @if(!empty($rawFindings))
                <div class="space-y-6">
                    <div class="space-y-3">
                        <h4
                            class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5 border-b border-gray-200/80 pb-2">
                            <span>📋</span>
                            <span>مراجعة النتائج — أختر التوصيات بناءً على النتائج</span>
                        </h4>

                        {{-- Section 1: Clinical Safety Alerts --}}
                        @if(!empty($safetyFindings))
                            <div class="space-y-2">
                                <span class="text-xs font-bold text-amber-700 block">⚠️ تنبيهات السلامة السريرية:</span>
                                <div class="grid grid-cols-1 gap-2.5">
                                    @foreach($safetyFindings as $finding)
                                        @php
                                            $severity = \App\Enums\RiskSeverityLevel::tryFrom($finding['severity_level'] ?? 'medium') ?? \App\Enums\RiskSeverityLevel::Medium;
                                        @endphp
                                        <label
                                            class="flex items-start gap-3 p-3 sm:p-3.5 rounded-xl bg-white border border-gray-200/80 hover:border-amber-300 transition-all cursor-pointer shadow-2xs">
                                            <input type="checkbox" checked
                                                class="mt-1 rounded text-blue-600 focus:ring-blue-500 w-4 h-4 border-gray-300 shrink-0">
                                            <div class="flex-1 space-y-1 min-w-0">
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                                    <span class="text-xs font-bold text-gray-900 break-words">
                                                        <code
                                                            class="text-[10px] text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200 font-mono">[{{ $finding['rule_code'] ?? 'RULE' }}]</code>
                                                        <span>{{ $finding['finding_text_ar'] ?? '' }}</span>
                                                    </span>
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border shrink-0 self-start sm:self-auto {{ $severity->badgeClasses() }}">
                                                        {{ $severity->label() }}
                                                    </span>
                                                </div>
                                                @if(!empty($finding['recommended_action_ar']))
                                                    <p class="text-xs text-gray-600 bg-amber-50/50 p-2 rounded-lg border border-amber-100">
                                                        <strong class="text-amber-800">💡 الإجراء المقترح:</strong>
                                                        {{ $finding['recommended_action_ar'] }}
                                                    </p>
                                                @endif
                                                @if(!empty($finding['source_reference']))
                                                    <div class="text-[10px] text-gray-400 font-mono">📚 المرجع الطبي:
                                                        {{ $finding['source_reference'] }}</div>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Section 2: Preventive Risk & Monitoring --}}
                        @if(!empty($preventiveFindings))
                            <div class="space-y-2 pt-2">
                                <span class="text-xs font-bold text-sky-700 block">🔬 المخاطر الصحية المحتملة والمتابعة
                                    الوقائية:</span>
                                <div class="grid grid-cols-1 gap-2.5">
                                    @foreach($preventiveFindings as $finding)
                                        @php
                                            $severity = \App\Enums\RiskSeverityLevel::tryFrom($finding['severity_level'] ?? 'medium') ?? \App\Enums\RiskSeverityLevel::Medium;
                                            $evidence = \App\Enums\EvidenceStrength::tryFrom($finding['evidence_strength'] ?? 'moderate') ?? \App\Enums\EvidenceStrength::Moderate;
                                            $verification = \App\Enums\VerificationStatus::tryFrom($finding['verification_status'] ?? 'draft') ?? \App\Enums\VerificationStatus::Draft;
                                        @endphp
                                        <label
                                            class="flex items-start gap-3 p-3 sm:p-3.5 rounded-xl bg-white border border-sky-100 hover:border-sky-300 transition-all cursor-pointer shadow-2xs">
                                            <input type="checkbox" checked
                                                class="mt-1 rounded text-blue-600 focus:ring-blue-500 w-4 h-4 border-gray-300 shrink-0">
                                            <div class="flex-1 space-y-2 min-w-0">
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                                    <span class="text-xs font-bold text-sky-900 break-words">
                                                        <code
                                                            class="text-[10px] text-sky-700 bg-sky-50 px-1.5 py-0.5 rounded border border-sky-200 font-mono">[{{ $finding['rule_code'] ?? 'PREV' }}]</code>
                                                        <span>{{ $finding['potential_risk_ar'] ?? $finding['finding_text_ar'] }}</span>
                                                    </span>
                                                    <div class="flex flex-wrap items-center gap-1.5 shrink-0 self-start sm:self-auto">
                                                        <span
                                                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $verification->badgeClasses() }}">
                                                            {{ $verification->label() }}
                                                        </span>
                                                        <span
                                                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $severity->badgeClasses() }}">
                                                            {{ $severity->label() }}
                                                        </span>
                                                    </div>
                                                </div>

                                                @if(!empty($finding['supporting_factors']) || !empty($finding['matched_data']))
                                                    <div
                                                        class="bg-gray-50 rounded-lg p-2 text-xs text-gray-700 space-y-1 border border-gray-100">
                                                        <strong class="text-sky-800 block text-[11px]">❓ سبب العرض:</strong>
                                                        @if(!empty($finding['supporting_factors']))
                                                            <ul class="list-disc list-inside space-y-0.5 text-[11px] text-gray-600">
                                                                @foreach($finding['supporting_factors'] as $factor)
                                                                    <li>{{ $factor }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <p class="text-[11px] text-gray-600">{{ $finding['finding_text_ar'] }}</p>
                                                        @endif
                                                    </div>
                                                @endif

                                                @if(!empty($finding['monitoring_action_ar']) || !empty($finding['recommended_action_ar']))
                                                    <p class="text-xs text-gray-800 bg-sky-50/60 p-2 rounded-lg border border-sky-100">
                                                        <strong class="text-sky-900">🔍 ما الذي ينبغي متابعته:</strong>
                                                        {{ $finding['monitoring_action_ar'] ?? $finding['recommended_action_ar'] }}
                                                    </p>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                @php
                    $isNoDataCase = str_contains($displayMessage ?? '', 'لا توجد بيانات طبية كافية');
                    $patientNowHasData = $patient->prescriptions()->exists()
                        || $patient->conditions()->exists()
                        || $patient->medicalInfo()->exists()
                        || $patient->appointments()->whereNotNull('diagnosis')->where('diagnosis', '!=', '')->exists()
                        || $patient->radiologies()->exists()
                        || $patient->medicalRequests()->exists();
                @endphp
                @if($isNoDataCase)
                    <div class="bg-amber-50 rounded-xl p-4 border border-amber-200 space-y-2">
                        @if($patientNowHasData)
                            <p class="text-xs font-bold text-amber-800">🔄 التقرير السابق قديم — يوجد بيانات طبية جديدة للمريض</p>
                            <p class="text-[11px] text-amber-700">
                                تم رصد أدوية أو تشخيصات أو بيانات طبية مسجلة للمريض منذ آخر تحليل.
                                اضغط على <strong>"⚡ طلب تحليل AI"</strong> أعلاه لإعادة التحليل بالبيانات الحالية.
                            </p>
                        @else
                            <p class="text-xs font-bold text-amber-800 text-center">⚠️ لا توجد بيانات طبية كافية مسجلة لهذا المريض</p>
                            <p class="text-[11px] text-amber-700 text-center">لم يتم تسجيل أمراض مزمنة أو أدوية حالية أو حساسيات — يُرجى
                                استكمال الملف الطبي أولاً ثم إعادة التحليل.</p>
                        @endif
                    </div>
                @else
                    <div class="bg-emerald-50/70 rounded-xl p-4 text-center text-xs text-emerald-800 border border-emerald-200">
                        ✅ لم يتم رصد أي عوامل خطر صحية أو مؤشرات متابعة مسجلة وفق القواعد المعتمدة لهذه الحالة.
                    </div>
                @endif
            @endif

            <!-- Formatted Message / Editor Section & Action Buttons -->
            <div class="space-y-3 pt-2">
                <label class="text-xs font-bold text-gray-800 block">نص التقرير النهائي (قابل للتعديل):</label>

                <form action="{{ route('health-risk.edit', [$patient, $latestRiskReport]) }}" method="POST"
                    id="editReportForm">
                    @csrf
                    <textarea name="edited_message_ar" rows="5"
                        class="w-full bg-white border border-gray-300 rounded-xl p-3.5 text-xs text-gray-900 font-sans leading-relaxed focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none dir-rtl shadow-inner transition-all"
                        placeholder="أدخل النص النهائي هنا...">{{ old('edited_message_ar', $displayMessage) }}</textarea>

                    <div class="mt-4 pt-3 border-t border-gray-200/80">
                        <span class="text-xs font-bold text-gray-800 block mb-2.5">اتخاذ إجراء:</span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 w-full">
                            <!-- Reject Button -->
                            <button type="submit" form="rejectForm"
                                class="btn bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 font-bold text-xs py-2.5 px-4 rounded-xl flex items-center justify-center gap-1.5 shadow-2xs transition-all cursor-pointer w-full"
                                onclick="return confirm('هل أنت متأكد من رفض هذا التحليل؟ سيتم حفظه كـ مرفوض.');">
                                <span>❌</span> رفض
                            </button>

                            <!-- Save / Approve Button -->
                            <button type="submit" form="approveForm"
                                class="btn bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-2.5 px-4 rounded-xl flex items-center justify-center gap-1.5 shadow-md transition-all cursor-pointer w-full">
                                <span>✅</span> اعتماد وتوفير التقرير
                            </button>

                            <!-- Add More Recommendations Button -->
                            <button type="submit"
                                class="btn bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 px-4 rounded-xl flex items-center justify-center gap-1.5 shadow-sm transition-all cursor-pointer text-white w-full">
                                <span>➕</span> Add More Recommendations
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Hidden forms for Approve & Reject actions --}}
                <form action="{{ route('health-risk.approve', [$patient, $latestRiskReport]) }}" method="POST"
                    id="approveForm" class="hidden">@csrf</form>
                <form action="{{ route('health-risk.reject', [$patient, $latestRiskReport]) }}" method="POST"
                    id="rejectForm" class="hidden">@csrf</form>
            </div>

            <!-- Send Option Section (Visible after review approval or edit) -->
            @if(in_array($latestRiskReport->status, [\App\Enums\RiskReportStatus::ReviewedApproved, \App\Enums\RiskReportStatus::ReviewedEdited, \App\Enums\RiskReportStatus::Sent]))
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mt-4 space-y-3">
                    <h5 class="text-xs font-bold text-amber-800 flex items-center gap-2">
                        <span>🚀</span>
                        <span>إرسال التقرير للمريض (يتطلب اختيار القناة وموافقة الطبيب):</span>
                    </h5>

                    <form action="{{ route('health-risk.send', [$patient, $latestRiskReport]) }}" method="POST"
                        class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        @csrf
                        <select name="sent_channel"
                            class="bg-white border border-gray-300 text-xs text-gray-800 rounded-lg p-2.5 focus:border-amber-500 shadow-2xs w-full sm:w-auto flex-1">
                            <option value="portal">🌐 البوابة الرقمية للمريض (نص كامل معتمد)</option>
                            <option value="whatsapp">💬 واتساب (تنبيه مقتضب فقط بدون تفاصيل طبية)</option>
                            <option value="both" selected>📲 البوابة + واتساب معاً</option>
                        </select>

                        <button type="submit"
                            class="btn bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs py-2.5 px-4 rounded-lg flex items-center justify-center gap-1.5 shadow-md cursor-pointer whitespace-nowrap w-full sm:w-auto">
                            إرسال الآن 📤
                        </button>
                    </form>
                </div>
            @endif

        </div>
    @else
        <div class="bg-gray-50 rounded-xl border border-gray-200 p-6 text-center text-gray-500 space-y-2">
            <p class="text-sm font-semibold">لا يوجد تحليل مخاطر صحية ومتابعة وقائية مُجرى سابقاً لهذا المريض.</p>
            <p class="text-xs text-gray-400">اضغط على زر «طلب تحليل AI للمخاطر والمتابعة» بالأعلى لمطابقة بيانات المريض مع
                القواعد السريرية المعتمدة.</p>
        </div>
    @endif

    <!-- Audit History Log -->
    @if($patient->riskReports->count() > 1 || ($patient->riskReports->count() === 1 && $latestRiskReport))
        <div class="mt-6 border-t border-gray-200/80 pt-4">
            <h4 class="text-xs font-bold text-gray-800 mb-3 flex items-center gap-2">
                <span>📜</span>
                <span>سجل التاريخ السريري لجميع التحاليل السابقة (Audit Log):</span>
            </h4>

            <div class="overflow-x-auto border border-gray-200/60 rounded-xl">
                <table class="w-full text-right text-xs text-gray-700 min-w-[600px]">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-[10px] border-b border-gray-200">
                        <tr>
                            <th class="p-2.5 whitespace-nowrap">#</th>
                            <th class="p-2.5 whitespace-nowrap">التاريخ</th>
                            <th class="p-2.5 whitespace-nowrap">إصدار القواعد</th>
                            <th class="p-2.5 whitespace-nowrap">الحالة</th>
                            <th class="p-2.5 whitespace-nowrap">بواسطة</th>
                            <th class="p-2.5 whitespace-nowrap">المُراجِع</th>
                            <th class="p-2.5 whitespace-nowrap">قناة الإرسال</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($patient->riskReports as $pastReport)
                            <tr class="hover:bg-gray-50">
                                <td class="p-2.5 font-mono whitespace-nowrap">#{{ $pastReport->id }}</td>
                                <td class="p-2.5 text-[11px] whitespace-nowrap">
                                    {{ $pastReport->created_at->format('Y-m-d H:i') }}</td>
                                <td class="p-2.5 text-[11px] font-mono whitespace-nowrap">
                                    {{ $pastReport->rule_version ?? 'v1.0' }}</td>
                                <td class="p-2.5 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-{{ $pastReport->status->color() }}-50 text-{{ $pastReport->status->color() }}-700 border border-{{ $pastReport->status->color() }}-200">
                                        {{ $pastReport->status->label() }}
                                    </span>
                                </td>
                                <td class="p-2.5 text-[11px] whitespace-nowrap">{{ $pastReport->generatedBy->name ?? '-' }}</td>
                                <td class="p-2.5 text-[11px] whitespace-nowrap">{{ $pastReport->reviewedBy->name ?? '-' }}</td>
                                <td class="p-2.5 text-[11px] whitespace-nowrap">{{ $pastReport->sent_channel?->label() ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>