<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>سجّل أعراضك</title>
    <style>
        body { font-family: Cairo, Tahoma, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; padding: 16px; font-size: 18px; line-height: 1.7; }
        main { max-width: 480px; margin: auto; }
        label { display: block; margin: 12px 0; font-weight: 700; }
        label.check { font-weight: 400; }
        input[type=number], textarea { display: block; width: 100%; box-sizing: border-box; padding: 12px; font-size: 18px; border: 1px solid #cbd5e1; border-radius: 12px; }
        button { width: 100%; padding: 14px; font-size: 20px; border: 0; border-radius: 12px; background: #0369a1; color: #fff; }
        .box { padding: 14px; border-radius: 12px; background: #fef2f2; border: 2px solid #dc2626; }
        .ok { background: #f0fdf4; border-color: #16a34a; }
    </style>
</head>
<body>
<main>
    <h1>سجّل أعراضك</h1>
    @if(session('urgent'))
        <div class="box" role="alert"><strong>توجّه إلى أقرب طوارئ الآن أو اتصل بالإسعاف 123.</strong> لا تنتظر رد العيادة، وقل لهم إنك تتلقى علاج أورام.</div>
    @elseif(session('saved'))
        <div class="box ok">تم حفظ الأعراض. إذا ساءت حالتك أو ارتفعت حرارتك اتصل بالإسعاف 123 أو توجه للطوارئ.</div>
    @else
        <div class="box">هذه الصفحة لا تتم متابعتها لحظياً. في الحالة الطارئة اتصل بالإسعاف 123 فوراً.</div>
    @endif
    @if($errors->any())
        <p class="box" role="alert">{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="{{ route('patient-portal.symptoms.store', $token) }}">
        @csrf
        <label>درجة الحرارة<input type="number" step="0.1" name="temperature" inputmode="decimal" value="{{ old('temperature') }}"></label>
        <label>عدد مرات القيء اليوم<input type="number" min="0" name="vomiting_count" value="{{ old('vomiting_count', 0) }}"></label>
        <label>عدد مرات الإسهال اليوم<input type="number" min="0" name="diarrhea_count" value="{{ old('diarrhea_count', 0) }}"></label>
        @foreach($signs as $key => $label)
            <label class="check"><input type="checkbox" name="warning_signs[]" value="{{ $key }}"> {{ $label }}</label>
        @endforeach
        <label>أي شيء آخر<textarea name="notes" rows="3">{{ old('notes') }}</textarea></label>
        <button type="submit">إرسال</button>
    </form>
    <p><a href="{{ route('patient-portal.show', $token) }}">رجوع لصفحتي</a></p>
</main>
</body>
</html>
