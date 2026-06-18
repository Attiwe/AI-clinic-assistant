<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تمت الموافقة على حسابك</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #059669, #10b981); padding: 40px 32px; text-align: center; }
        .header h1 { color: #ffffff; font-size: 24px; margin: 0; }
        .header .icon { font-size: 48px; margin-bottom: 16px; }
        .body { padding: 32px; color: #374151; line-height: 1.8; }
        .body h2 { color: #111827; font-size: 20px; margin-top: 0; }
        .body p { margin: 12px 0; font-size: 15px; }
        .cta { display: inline-block; background: linear-gradient(135deg, #2563eb, #3b82f6); color: #ffffff; text-decoration: none; padding: 14px 40px; border-radius: 12px; font-size: 16px; font-weight: bold; margin: 24px 0; }
        .footer { background: #f9fafb; padding: 20px 32px; text-align: center; color: #9ca3af; font-size: 13px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">✅</div>
            <h1>تمت الموافقة على حسابك!</h1>
        </div>
        <div class="body">
            <h2>مرحباً دكتور <?php echo e($doctor->name); ?>،</h2>
            <p>يسعدنا إبلاغك بأنه تمت الموافقة على طلب تسجيل حسابك في <strong>مساعد العيادة الذكي</strong>.</p>
            <p>يمكنك الآن تسجيل الدخول والبدء في استخدام النظام لإدارة عيادتك بكفاءة.</p>

            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin: 24px 0; direction: rtl; text-align: right;">
                <h3 style="margin-top: 0; color: #0f172a; font-size: 16px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">بيانات حسابك للدخول:</h3>
                <p style="margin: 8px 0; font-size: 14px; color: #475569;"><strong>البريد الإلكتروني:</strong> <span style="font-family: monospace; color: #0f172a;"><?php echo e($doctor->email); ?></span></p>
                <p style="margin: 8px 0; font-size: 14px; color: #475569;"><strong>اسم العيادة:</strong> <span style="color: #0f172a;"><?php echo e($doctor->clinic_name); ?></span></p>
                <p style="margin: 8px 0; font-size: 14px; color: #475569;"><strong>التخصص:</strong> <span style="color: #0f172a;"><?php echo e($doctor->specialtyType()?->label() ?? $doctor->specialty); ?></span></p>
            </div>

            <div style="text-align: center;">
                <a href="<?php echo e($loginUrl); ?>" class="cta">تسجيل الدخول الآن</a>
            </div>

            <p>ما الذي يمكنك فعله الآن؟</p>
            <ul style="padding-right: 20px; color: #4b5563;">
                <li>إدارة مواعيد المرضى</li>
                 <li>كتابة الروشتات الرقمية</li>
                <li>متابعة الحالات وإعداد التقارير</li>
            </ul>

            <p>إذا واجهتك أي مشكلة، لا تتردد في التواصل معنا.</p>
            <p>مع أطيب التمنيات،<br><strong>فريق مساعد العيادة الذكي</strong></p>
              <p>   واتساب  01207391561  </p>
                    
        </div>
        <div class="footer">
            &copy; <?php echo e(date('Y')); ?> مساعد العيادة الذكي — جميع الحقوق محفوظة
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/emails/doctor-approved.blade.php ENDPATH**/ ?>