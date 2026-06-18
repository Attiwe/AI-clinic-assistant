<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم الحجز بنجاح — <?php echo e($doctor->clinic_name ?? $doctor->name); ?></title>
    <meta name="description" content="تم تأكيد حجزك مع <?php echo e($doctor->name); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap"
        rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #0d9488;
            --primary-light: #f0fdfa;
            --primary-dark: #115e59;
            --bg: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --radius-lg: 16px;
            --radius-md: 10px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
            line-height: 1.6;
        }

        .confirm-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            max-width: 480px;
            width: 100%;
            overflow: hidden;
            border: 1px solid var(--border);
            position: relative;
        }
        
        .confirm-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--primary);
        }

        .confirm-header {
            background: var(--surface);
            padding: 40px 24px 24px;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }

        .success-icon {
            width: 72px;
            height: 72px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border: 2px solid var(--primary-light);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .success-icon svg {
            color: var(--primary);
            width: 36px;
            height: 36px;
        }

        .confirm-title {
            color: var(--text);
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .confirm-subtitle {
            color: var(--primary);
            background: var(--primary-light);
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .confirm-body {
            padding: 24px;
        }

        .detail-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px dashed var(--border);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-md);
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--primary);
        }
        .detail-icon svg {
            width: 20px;
            height: 20px;
        }

        .detail-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .detail-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 600;
        }
        .detail-value {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text);
        }

        .confirm-footer {
            padding: 24px;
            background: var(--bg);
            border-top: 1px solid var(--border);
        }

        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: var(--shadow);
            gap: 8px;
        }

        .btn-back:hover {
            border-color: var(--primary);
            color: var(--primary-dark);
            background: var(--primary-light);
            transform: translateY(-1px);
        }
        
        .btn-back:active {
            transform: translateY(0);
        }

        .powered-by {
            text-align: center;
            font-size: 0.8rem;
            color: var(--text-muted);
            padding: 24px 20px;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="confirm-card">

        <div class="confirm-header">
            <div class="success-icon">
                <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="confirm-title">تم الحجز بنجاح! 🎉</h1>
            <p class="confirm-subtitle">  في انتظارك في الوقت المحدد </p>
        </div>

        <div class="confirm-body">

            <div class="detail-row">
                <div class="detail-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="detail-content">
                    <div class="detail-label">اسم المريض</div>
                    <div class="detail-value"><?php echo e($patient->name); ?></div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div class="detail-content">
                    <div class="detail-label">الطبيب</div>
                    <div class="detail-value"><?php echo e($doctor->name); ?></div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="detail-content">
                    <div class="detail-label">التاريخ</div>
                    <div class="detail-value"><?php echo e($date->isoFormat('dddd، D MMMM YYYY')); ?></div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="detail-content">
                    <div class="detail-label">الوقت</div>
                    <div class="detail-value"><?php echo e($time->format('h:i A')); ?></div>
                </div>
            </div>

            <div class="detail-row">
                <div class="detail-icon">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="detail-content">
                    <div class="detail-label">الفرع والعنوان</div>
                    <div class="detail-value"><?php echo e($branch->name); ?></div>
                    <?php if($branch->address): ?>
                        <div style="font-size:0.85rem; color: #6b7a99; margin-top:2px;"><?php echo e($branch->address); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if($branch->phone): ?>
                <div class="detail-row">
                    <div class="detail-icon">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">للاستفسار</div>
                        <div class="detail-value" dir="ltr"><?php echo e($branch->phone); ?></div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
<!-- 
        <div class="confirm-footer">
            <a href="<?php echo e(route('public.booking.show', $doctor->booking_slug)); ?>" class="btn-back">
                ← حجز موعد آخر
            </a> -->
        </div>
    </div>

    <div class="powered-by">مدعوم بواسطة AI Clinic Assistant 🏥</div>

    <script>
        // منع العودة لصفحة الحجز عند الضغط على زر الرجوع في المتصفح
        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.go(1);
        };
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/public/booking/confirm.blade.php ENDPATH**/ ?>