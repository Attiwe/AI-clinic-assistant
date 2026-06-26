<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة رمز QR للحجز — <?php echo e($doctor->clinic_name ?? $doctor->name); ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: #ffffff;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .print-container {
            max-width: 600px;
            width: 100%;
            border: 2px solid #e2e8f0;
            border-radius: 24px;
            padding: 48px;
            text-align: center;
            background: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 32px;
            position: relative;
        }

        .clinic-logo-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .clinic-logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #f0fdfa;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .clinic-logo-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #f0fdfa;
            color: #0d9488;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            border: 3px solid #f0fdfa;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .clinic-title {
            font-size: 1.8rem;
            font-weight: 900;
            color: #0f172a;
            margin-top: 8px;
        }

        .doctor-sub {
            font-size: 1.1rem;
            color: #475569;
            font-weight: 700;
        }

        .qr-wrapper {
            padding: 16px;
            border: 2px solid #0d9488;
            border-radius: 20px;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.08);
        }

        .qr-image {
            width: 250px;
            height: 250px;
            display: block;
        }

        .instructions-wrapper {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .instruction-ar {
            font-size: 1.5rem;
            font-weight: 900;
            color: #0d9488;
        }

        .instruction-en {
            font-size: 1.2rem;
            font-weight: 700;
            color: #64748b;
        }

        .contact-info {
            font-size: 1rem;
            font-weight: 700;
            color: #334155;
            background: #f8fafc;
            padding: 8px 16px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Print controls */
        .controls {
            margin-top: 32px;
            display: flex;
            gap: 16px;
        }

        .btn-print {
            padding: 12px 32px;
            background: #0d9488;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-family: 'Tajawal', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print:hover {
            background: #115e59;
            transform: translateY(-1px);
        }

        .btn-close {
            padding: 12px 24px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-family: 'Tajawal', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-close:hover {
            background: #e2e8f0;
        }

        /* Print media styles */
        @media print {
            body {
                background: #ffffff;
                color: #000000;
                padding: 0;
                min-height: auto;
            }
            .print-container {
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
            .controls {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="print-container">
        
        <div class="clinic-logo-wrapper">
            <?php if($doctor->clinic_logo): ?>
                <img src="<?php echo e(asset('storage/'.$doctor->clinic_logo)); ?>" alt="<?php echo e($doctor->clinic_name); ?>" class="clinic-logo">
            <?php else: ?>
                <div class="clinic-logo-placeholder">🏥</div>
            <?php endif; ?>
            <h1 class="clinic-title"><?php echo e($doctor->clinic_name ?? 'العيادة الطبية'); ?></h1>
            <p class="doctor-sub">د. <?php echo e($doctor->name); ?> <?php if($doctor->specialtyType()): ?> — <?php echo e($doctor->specialtyType()->label()); ?> <?php endif; ?></p>
        </div>

        <div class="qr-wrapper">
            <img src="<?php echo e(route('settings.qr-code.image')); ?>" alt="QR Code" class="qr-image">
        </div>

        <div class="instructions-wrapper">
            <h2 class="instruction-ar">امسح الكود لحجز موعدك الإلكتروني</h2>
            <p class="instruction-en">Scan to book your appointment online</p>
        </div>

        <?php if($doctor->phone): ?>
            <div class="contact-info">
                <span>📞 رقم هاتف العيادة: <?php echo e($doctor->phone); ?></span>
            </div>
        <?php endif; ?>

    </div>

    <div class="controls">
        <button class="btn-print" onclick="window.print()">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            طباعة الصفحة
        </button>
        <button class="btn-close" onclick="window.close()">إغلاق</button>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/settings/qr-print.blade.php ENDPATH**/ ?>