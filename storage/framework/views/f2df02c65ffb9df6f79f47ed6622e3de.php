<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بخصوص طلب تسجيل حسابك</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #dc2626, #ef4444); padding: 40px 32px; text-align: center; }
        .header h1 { color: #ffffff; font-size: 24px; margin: 0; }
        .header .icon { font-size: 48px; margin-bottom: 16px; }
        .body { padding: 32px; color: #374151; line-height: 1.8; }
        .body h2 { color: #111827; font-size: 20px; margin-top: 0; }
        .body p { margin: 12px 0; font-size: 15px; }
        .reason-box { background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; padding: 16px 20px; margin: 20px 0; color: #991b1b; }
        .footer { background: #f9fafb; padding: 20px 32px; text-align: center; color: #9ca3af; font-size: 13px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">📋</div>
            <h1>بخصوص طلب تسجيل حسابك</h1>
        </div>
        <div class="body">
            <h2>دكتور <?php echo e($doctor->name); ?>،</h2>
            <p>نشكرك على اهتمامك بالتسجيل في <strong>مساعد العيادة الذكي</strong>.</p>
            <p>نأسف لإبلاغك بأنه لم تتم الموافقة على طلب تسجيل حسابك في الوقت الحالي.</p>

            <?php if($reason): ?>
                <div class="reason-box">
                    <strong>السبب:</strong><br>
                    <?php echo e($reason); ?>

                </div>
            <?php endif; ?>

            <p>إذا كنت تعتقد أن هذا القرار خاطئ أو لديك استفسارات إضافية، يرجى التواصل مع فريق الدعم وسنكون سعداء بمساعدتك.</p>

            <p>مع أطيب التمنيات،<br><strong>فريق مساعد العيادة الذكي</strong></p>
        </div>
        <div class="footer">
            &copy; <?php echo e(date('Y')); ?> مساعد العيادة الذكي — جميع الحقوق محفوظة
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/emails/doctor-rejected.blade.php ENDPATH**/ ?>