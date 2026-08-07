<?php

use App\Services\HealthRisk\ContentSafetyService;

beforeEach(function () {
    $this->safetyService = app(ContentSafetyService::class);
});

test('it passes safe text without prohibited words', function () {
    $text = "بناءً على البيانات المسجلة، يُلاحظ وجود احتمالية تفاعل دوائي بين الميتفورمين والصبغة. يُنصح بمراجعة وظائف الكلى.\n\nهذا التحليل أداة مساعدة للطبيب ولا يُغني عن التقييم الإكلينيكي المباشر.";

    $result = $this->safetyService->checkSafety($text);

    expect($result['is_safe'])->toBeTrue();
    expect($result['flagged_words'])->toBeEmpty();
});

test('it flags prohibited diagnostic words like "مصاب بـ"', function () {
    $text = 'المريض مصاب بـ مرض السكري من النوع الثاني بشكل مؤكد.';

    $result = $this->safetyService->checkSafety($text);

    expect($result['is_safe'])->toBeFalse();
    expect($result['flagged_words'])->toContain('مصاب بـ');
});

test('it flags diagnostic word "تشخيص"', function () {
    $text = 'تشخيص الحالة يتطلب كشف سريري مباشر.';

    $result = $this->safetyService->checkSafety($text);

    expect($result['is_safe'])->toBeFalse();
    expect($result['flagged_words'])->toContain('تشخيص');
});

test('it flags percentage patterns', function () {
    $text = 'المريض معرض بنسبة 85% للإصابة بالفشل الكلوي.';

    $result = $this->safetyService->checkSafety($text);

    expect($result['is_safe'])->toBeFalse();
});
