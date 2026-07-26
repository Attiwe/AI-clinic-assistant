<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مواعيد عمل العيادة — <?php echo e($doctor->clinic_name ?? $doctor->name); ?></title>
    <meta name="description" content="مواعيد العمل في عيادة <?php echo e($doctor->name); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #0d948810 0%, #0f172a08 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #0f172a;
        }

        .card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 20px 50px -10px rgba(13, 148, 136, 0.12), 0 10px 20px -5px rgba(0, 0, 0, 0.04);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
            text-align: center;
            animation: fadeIn 0.4s ease;
            border: 1px solid #e2e8f0;
        }
        @keyframes fadeIn { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }

        .card-top {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            padding: 40px 24px 32px;
            color: #fff;
            position: relative;
        }

        .icon-wrap {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            border: 3px solid rgba(255,255,255,0.35);
            font-size: 36px;
        }

        h1 {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 900;
            margin-bottom: 6px;
        }

        .subtitle { color: rgba(255,255,255,0.9); font-size: 0.95rem; font-weight: 500; }

        .card-body { padding: 32px 24px; }

        .doctor-profile {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .doctor-name {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
        }

        .clinic-name {
            font-size: 0.95rem;
            color: #0d9488;
            font-weight: 700;
        }

        .info-box {
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            text-align: center;
        }

        .info-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .info-text {
            font-size: 1.05rem;
            color: #0f172a;
            font-weight: 700;
            line-height: 1.7;
        }

        .contact-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-align: right;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
            color: #334155;
            font-weight: 600;
        }

        .contact-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            shrink: 0;
        }

        .btn-call {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: 14px;
            background: #0d9488;
            color: #fff;
            font-family: 'Tajawal', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.3);
        }
        .btn-call:hover { transform: translateY(-2px); background: #0f766e; box-shadow: 0 8px 22px rgba(13, 148, 136, 0.4); }

        .powered { font-size: 0.78rem; color: #94a3b8; margin-top: 24px; font-weight: 500; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-top">
        <div class="icon-wrap">🏥</div>
        <h1>الحجز المباشر بالعيادة</h1>
        <p class="subtitle">مواعيد استقبال المرضى في العيادة</p>
    </div>

    <div class="card-body">
        <div class="doctor-profile">
            <h2 class="doctor-name">د. <?php echo e($doctor->name); ?></h2>
            <?php if($doctor->clinic_name): ?>
                <p class="clinic-name"><?php echo e($doctor->clinic_name); ?></p>
            <?php endif; ?>
        </div>

        <div class="info-box">
            <div class="info-title">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                مواعيد وساعات العمل
            </div>
            <p class="info-text">
                <?php if($doctor->clinic_working_hours_text): ?>
                    <?php echo e($doctor->clinic_working_hours_text); ?>

                <?php else: ?>
                    الحجز يتم في العيادة مباشرةً. العيادة تفتح أبوابها يومياً للزيارات والاستشارات.
                <?php endif; ?>
            </p>
        </div>

        <?php if($doctor->phone || $doctor->clinic_address): ?>
            <div class="contact-card">
                <?php if($doctor->phone): ?>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div>
                            <div style="font-size: 0.75rem; color: #64748b;">رقم هاتف العيادة</div>
                            <div dir="ltr" style="text-align: right; font-weight: 700;"><?php echo e($doctor->phone); ?></div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($doctor->clinic_address): ?>
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div>
                            <div style="font-size: 0.75rem; color: #64748b;">عنوان العيادة</div>
                            <div style="font-weight: 700;"><?php echo e($doctor->clinic_address); ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if($doctor->phone): ?>
            <a href="tel:<?php echo e($doctor->phone); ?>" class="btn-call">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                الاتصال بالعيادة الآن
            </a>
        <?php endif; ?>

        <p class="powered">مدعوم بواسطة AI Clinic Assistant 🏥</p>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/public/booking/disabled.blade.php ENDPATH**/ ?>