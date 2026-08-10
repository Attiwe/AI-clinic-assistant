<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير سجلات المرضى - <?php echo e($doctor->clinic_name); ?></title>
    
    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding: 20px;
            color: #1e293b;
            background-color: #ffffff;
            font-size: 11px;
            line-height: 1.5;
        }

        /* Header Container */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px double #2563eb;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .clinic-info {
            text-align: right;
        }

        .clinic-name {
            font-size: 20px;
            font-weight: 800;
            color: #1e3a8a;
            margin: 0 0 5px 0;
        }

        .doctor-name {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            margin: 0 0 3px 0;
        }

        .specialty {
            font-size: 11px;
            color: #64748b;
            margin: 0;
        }

        .report-meta {
            text-align: left;
            font-size: 11px;
            color: #475569;
        }

        .report-meta p {
            margin: 3px 0;
        }

        /* Title Area */
        .report-title-container {
            text-align: center;
            margin-bottom: 25px;
            background: linear-gradient(to left, #eff6ff, #dbeafe, #eff6ff);
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #bfdbfe;
        }

        .report-title {
            font-size: 16px;
            font-weight: 800;
            color: #1e40af;
            margin: 0;
        }

        .report-subtitle {
            font-size: 11px;
            color: #475569;
            margin: 5px 0 0 0;
            font-weight: 600;
        }

        /* Table */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .report-table th, .report-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: right;
        }

        .report-table th {
            background-color: #f1f5f9;
            color: #1e3a8a;
            font-weight: 700;
            font-size: 11px;
        }

        .report-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            text-align: center;
        }

        .badge-danger {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fee2e2;
        }

        .badge-success {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #d1fae5;
        }

        /* Footer / Signatures */
        .report-footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #475569;
            page-break-inside: avoid;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            margin-top: 40px;
            border-top: 1px dashed #94a3b8;
            padding-top: 5px;
            font-weight: 700;
        }

        /* Print Media Controls */
        @media print {
            body {
                padding: 0;
                font-size: 10px;
            }
            .no-print {
                display: none !important;
            }
            .report-table th {
                background-color: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .report-title-container {
                background: #eff6ff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="report-header">
        <div class="clinic-info">
            <h1 class="clinic-name"><?php echo e($doctor->clinic_name); ?></h1>
            <p class="doctor-name">دكتور / <?php echo e($doctor->name); ?></p>
            <p class="specialty"><?php echo e($doctor->specialtyType()?->label() ?? $doctor->specialty); ?></p>
        </div>
        <div class="report-meta">
            <p><strong>تاريخ التقرير:</strong> <?php echo e(date('Y-m-d')); ?></p>
            <p><strong>توقيت الاستخراج:</strong> <?php echo e(date('h:i A')); ?></p>
            <p><strong>عدد السجلات:</strong> <?php echo e(count($patients)); ?> مريض</p>
        </div>
    </div>

    <!-- Title Section -->
    <div class="report-title-container">
        <h2 class="report-title">تقرير سجلات المرضى الشامل</h2>
        <p class="report-subtitle">
            الفلترة الحالية: 
            <?php if($filter === 'active'): ?>
                المرضى النشطون
            <?php elseif($filter === 'archived'): ?>
                السجلات المؤرشفة
            <?php else: ?>
                جميع المسجلين (نشط + مؤرشف)
            <?php endif; ?>

            <?php if($appointmentStatus): ?>
                | حالة المواعيد: 
                <?php if($appointmentStatus === 'completed'): ?>
                    المكتملة
                <?php elseif($appointmentStatus === 'scheduled'): ?>
                    المجدولة
                <?php elseif($appointmentStatus === 'cancelled'): ?>
                    الملغاة
                <?php elseif($appointmentStatus === 'missed'): ?>
                    الفائتة
                <?php endif; ?>
            <?php endif; ?>

            <?php if($searchTerm): ?>
                | نتائج البحث عن: "<?php echo e($searchTerm); ?>"
            <?php endif; ?>
        </p>
    </div>

    <!-- Table Section -->
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 15%;">اسم المريض</th>
                <th style="width: 12%;">رقم الهاتف</th>
                <th style="width: 8%;">العمر / الجنس</th>
                <th style="width: 8%;">فصيلة الدم</th>
                <th style="width: 22%;">الأمراض المزمنة</th>
                <th style="width: 22%;">الحساسية المسبقة</th>
                <th style="width: 8%;">تاريخ التسجيل</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="text-align: center;"><?php echo e($index + 1); ?></td>
                    <td>
                        <strong><?php echo e($patient->name); ?></strong>
                        <?php if($patient->is_flagged): ?>
                            <span class="badge badge-danger">🚩 تنبيه</span>
                        <?php endif; ?>
                    </td>
                    <td dir="ltr" style="text-align: right;"><?php echo e($patient->phone); ?></td>
                    <td>
                        <?php echo e($patient->age); ?> سنة / 
                        <?php echo e($patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : $patient->gender)); ?>

                    </td>
                    <td style="text-align: center; font-weight: 700;"><?php echo e($patient->blood_type ?? 'غير محدد'); ?></td>
                    <td>
                        <?php
                            $chronic = $patient->all_chronic_diseases;
                        ?>
                        <?php echo e(count($chronic) > 0 ? implode('، ', $chronic) : 'لا يوجد'); ?>

                    </td>
                    <td>
                        <?php
                            $allergies = $patient->all_allergies;
                        ?>
                        <?php echo e(count($allergies) > 0 ? implode('، ', $allergies) : 'لا يوجد'); ?>

                    </td>
                    <td><?php echo e($patient->created_at->format('Y-m-d')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: #64748b;">لا توجد سجلات مرضى مطابقة للفلترة المحددة.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Footer Section -->
    <div class="report-footer">
        <div>
            <p>تم استخراج هذا التقرير آلياً عبر نظام المساعد الذكي للعيادة.</p>
        </div>
        <div class="signature-box">
            <p class="signature-line">توقيع وختم الطبيب</p>
        </div>
    </div>

    <!-- Print Activation Script -->
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/patients/export-pdf.blade.php ENDPATH**/ ?>