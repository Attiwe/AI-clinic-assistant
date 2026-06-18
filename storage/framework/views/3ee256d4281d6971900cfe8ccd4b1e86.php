<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الحجز غير متاح حالياً</title>
    <meta name="description" content="خدمة الحجز الإلكتروني غير متاحة حالياً">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #1a2340;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(59,111,212,0.15);
            max-width: 460px;
            width: 100%;
            overflow: hidden;
            text-align: center;
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:none; } }

        .card-top {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
            padding: 48px 24px 40px;
        }

        .icon-wrap {
            width: 88px; height: 88px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            border: 3px solid rgba(255,255,255,0.3);
        }

        h1 {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .subtitle { color: rgba(255,255,255,0.8); font-size: 0.95rem; line-height: 1.6; }

        .card-body { padding: 32px 28px; }

        .info-box {
            background: #f8faff;
            border: 1px solid #dde3f0;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            color: #6b7a99;
            line-height: 1.7;
        }
        .info-box strong { color: #1a2340; }

        .doctor-name {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1a2340;
            margin-bottom: 4px;
        }

        .btn {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b6fd4, #5a8dee);
            color: #fff;
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(59,111,212,0.3);
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(59,111,212,0.4); }

        .powered { font-size: 0.75rem; color: #94a3b8; margin-top: 20px; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-top">
        <div class="icon-wrap">
            <svg width="44" height="44" fill="none" viewBox="0 0 24 24" stroke="white">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h1>الحجز غير متاح حالياً</h1>
        <p class="subtitle">خدمة الحجز الإلكتروني متوقفة مؤقتاً</p>
    </div>

    <div class="card-body">
        <?php if(isset($doctor)): ?>
            <p class="doctor-name"><?php echo e($doctor->name); ?></p>
            <?php if($doctor->clinic_name): ?>
                <p style="color:#6b7a99;font-size:0.9rem;margin-bottom:20px;"><?php echo e($doctor->clinic_name); ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <div class="info-box">
            عذراً، <strong>خدمة الحجز الإلكتروني</strong> غير متاحة حالياً لهذا الطبيب.<br>
            يرجى التواصل مع العيادة مباشرةً لحجز موعدك.
        </div>

        <?php if(isset($doctor) && $doctor->clinic_address): ?>
            <div style="font-size:0.88rem;color:#6b7a99;margin-bottom:20px;">
                📍 <?php echo e($doctor->clinic_address); ?>

            </div>
        <?php endif; ?>

        <a href="/" class="btn">العودة للصفحة الرئيسية</a>

        <p class="powered">مدعوم بواسطة AI Clinic Assistant 🏥</p>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/public/booking/unavailable.blade.php ENDPATH**/ ?>