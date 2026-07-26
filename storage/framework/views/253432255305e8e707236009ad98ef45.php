<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجز موعد — <?php echo e($doctor->clinic_name ?? $doctor->name); ?></title>
    <meta name="description" content="احجز موعدك الآن مع <?php echo e($doctor->name); ?> — <?php echo e($branch->name); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&display=swap"
        rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #0d9488;
            --primary-light: #f0fdfa;
            --primary-dark: #115e59;
            --bg: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --border-hover: #cbd5e1;
            --danger: #ef4444;
            --danger-light: #fee2e2;
            --danger-dark: #991b1b;
            --radius-lg: 16px;
            --radius-md: 10px;
            --radius-sm: 8px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 24px 0 60px;
            line-height: 1.6;
        }

        .booking-body {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* ── HEADER CARD ── */
        .doctor-header-card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            padding: 24px;
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .doctor-header-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary);
        }

        .clinic-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 12px;
            display: block;
            border: 2px solid var(--primary-light);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .clinic-logo-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 32px;
            border: 2px solid var(--primary-light);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .header-doctor-name {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 6px;
        }

        .header-specialty {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
        }

        /* ── CARDS ── */
        .card {
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
        }

        .card-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .card-title svg {
            color: var(--primary);
            flex-shrink: 0;
        }

        /* ── BRANCH INFO ── */
        .branch-info-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 0;
        }

        .info-item:not(:last-child) {
            border-bottom: 1px dashed var(--border);
        }

        .info-item-icon {
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .info-item-icon svg {
            width: 20px;
            height: 20px;
        }

        .info-item-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .info-item-label {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .info-item-value {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--text);
        }

        .open-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .open-badge.open {
            background: #d1fae5;
            color: #065f46;
        }

        .open-badge.closed {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ── SLOT PICKER ── */
        .days-tabs {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 10px;
            margin-bottom: 20px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .days-tabs::-webkit-scrollbar {
            display: none;
        }

        .day-tab {
            flex-shrink: 0;
            min-width: 85px;
            padding: 10px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--surface);
            cursor: pointer;
            text-align: center;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .day-tab:hover {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .day-tab.active {
            border-color: var(--primary);
            background: var(--primary);
            color: #fff;
        }

        .day-tab .day-name {
            font-size: 0.85rem;
            font-weight: 800;
        }

        .day-tab .day-date {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .day-tab .day-slots-count {
            font-size: 0.7rem;
            background: var(--primary-light);
            color: var(--primary-dark);
            border-radius: 999px;
            padding: 2px 8px;
            margin-top: 4px;
            font-weight: 700;
        }

        .day-tab.active .day-slots-count {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .slots-panel {
            display: none;
        }

        .slots-panel.active {
            display: block;
        }

        .slots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
        }

        .slot-btn {
            padding: 12px 10px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--surface);
            font-family: 'Tajawal', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            color: var(--text);
        }

        .slot-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        .slot-btn.selected {
            border-color: var(--primary);
            background: var(--primary);
            color: #fff;
        }

        .no-slots-msg {
            padding: 30px 20px;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
            border: 1px dashed var(--border);
            border-radius: var(--radius-md);
            background: var(--bg);
        }

        /* ── FORM ── */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text);
        }

        label .required {
            color: var(--danger);
            margin-right: 2px;
        }

        label .optional {
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.8rem;
            margin-right: 4px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        input[type=text],
        input[type=tel],
        select,
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
            color: var(--text);
            background: var(--surface);
            transition: var(--transition);
        }

        .input-wrapper input,
        .input-wrapper select {
            padding-right: 44px !important;
        }

        .input-icon {
            position: absolute;
            right: 14px;
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-icon svg {
            width: 20px;
            height: 20px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
            padding-top: 12px;
        }

        .error-msg {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 6px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ── VISIT TYPE ── */
        .visit-type-group {
            display: flex;
            gap: 12px;
        }

        .visit-type-btn {
            flex: 1;
            padding: 12px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--surface);
            font-family: 'Tajawal', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            transition: var(--transition);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .visit-type-btn:hover {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .visit-type-btn.selected {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary-dark);
            box-shadow: 0 0 0 2px var(--primary) inset;
        }

        /* ── SUBMIT ── */
        .btn-submit {
            width: 100%;
            padding: 14px;
            border-radius: var(--radius-md);
            border: none;
            background: var(--primary);
            color: #fff;
            font-family: 'Tajawal', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(13, 148, 136, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* ── SELECTED SLOT DISPLAY ── */
        .selected-slot-display {
            background: var(--primary-light);
            border: 1px solid var(--primary);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .selected-slot-display svg {
            color: var(--primary);
            flex-shrink: 0;
        }

        .selected-slot-text {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 0.95rem;
        }

        /* ── ALERT ── */
        .alert-error {
            background: var(--danger-light);
            border: 1px solid rgba(239, 68, 68, 0.15);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            color: var(--danger-dark);
            font-size: 0.88rem;
            margin-bottom: 20px;
        }

        .alert-error strong {
            font-weight: 800;
            display: block;
            margin-bottom: 4px;
        }

        .alert-error ul {
            margin-right: 20px;
            margin-top: 4px;
        }

        /* ── BRANCH SELECTION ── */
        .branches-selector-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 12px;
            margin-top: 4px;
        }

        .branch-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 14px 16px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--surface);
            text-decoration: none;
            color: var(--text);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }

        .branch-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .branch-card.active {
            border-color: var(--primary);
            background: var(--primary-light);
            box-shadow: 0 0 0 1px var(--primary) inset;
        }

        .branch-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
        }

        .branch-card-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--text);
        }

        .branch-card.active .branch-card-title {
            color: var(--primary-dark);
        }

        .active-badge {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: var(--primary);
            color: #fff;
            padding: 2px 6px;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
        }

        .branch-card-detail {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
            line-height: 1.4;
        }

        .branch-card.active .branch-card-detail {
            color: var(--primary-dark);
            opacity: 0.85;
        }

        /* ── FOOTER ── */
        .booking-footer {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="booking-body">

        
        <div class="doctor-header-card">
            <?php if($doctor->clinic_logo): ?>
                <img src="<?php echo e(asset('storage/' . $doctor->clinic_logo)); ?>" alt="<?php echo e($doctor->clinic_name); ?>"
                    class="clinic-logo">
            <?php else: ?>
                <div class="clinic-logo-placeholder">🏥</div>
            <?php endif; ?>
            <h1 class="header-doctor-name"><?php echo e($doctor->name); ?></h1>
            <p class="header-specialty">
                <?php echo e($doctor->specialty ?? ($branch->specialty?->label() ?? '')); ?>

            </p>
        </div>

        
        <?php if(isset($branches) && $branches->count() > 1): ?>
            <div class="card">
                <h2 class="card-title">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    اختر الفرع المناسب لك
                </h2>
                <div class="branches-selector-grid">
                    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('public.booking.show.branch', [$doctor->booking_slug, $b->id])); ?>"
                            class="branch-card <?php echo e($b->id === $branch->id ? 'active' : ''); ?>">
                            <div class="branch-card-header">
                                <span class="branch-card-title"><?php echo e($b->name); ?></span>
                                <?php if($b->id === $branch->id): ?>
                                    <span class="active-badge">
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        مختار
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if($b->address): ?>
                                <div class="branch-card-detail">
                                    📍 <?php echo e($b->address); ?>

                                </div>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($errors->any()): ?>
            <div class="alert-error">
                <strong>يرجى مراجعة الأخطاء التالية:</strong>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        
        <div class="card">
            <h2 class="card-title">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <?php echo e($branch->name); ?>

            </h2>

            <div class="branch-info-list">
                <div class="info-item">
                    <div class="info-item-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="info-item-content">
                        <div class="info-item-label">العنوان</div>
                        <div class="info-item-value"><?php echo e($branch->address ?? '—'); ?></div>
                    </div>
                </div>

                <?php if($branch->phone): ?>
                    <div class="info-item">
                        <div class="info-item-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="info-item-content">
                            <div class="info-item-label">التليفون</div>
                            <div class="info-item-value" dir="ltr"><?php echo e($branch->phone); ?></div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="info-item">
                    <div class="info-item-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="info-item-content">
                        <div class="info-item-label">حالة العيادة الآن</div>
                        <div style="margin-top:4px;">
                            <?php if($branch->isOpenNow()): ?>
                                <span class="open-badge open">مفتوحة الآن</span>
                            <?php else: ?>
                                <span class="open-badge closed">مغلقة الآن</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php
                    $todayHours = $branch->getTodayHours() ?? $doctor->getTodayHours();
                ?>
                <?php if($todayHours && ($todayHours['is_open'] ?? false)): ?>
                    <div class="info-item">
                        <div class="info-item-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="info-item-content">
                            <div class="info-item-label">مواعيد اليوم</div>
                            <div class="info-item-value">
                                <?php echo e(\Carbon\Carbon::parse($todayHours['open'])->format('h:i A')); ?>

                                —
                                <?php echo e(\Carbon\Carbon::parse($todayHours['close'])->format('h:i A')); ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <form id="booking-form" method="POST"
            action="<?php echo e(isset($branch) ? route('public.booking.store.branch', [$doctor->booking_slug, $branch->id]) : route('public.booking.store', $doctor->booking_slug)); ?>">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="alert-danger"
                    style="background: #fecaca; border: 1px solid #ef4444; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; font-size: 0.9rem;">
                    <div style="margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            style="flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>برجاء استكمال الحقول التالية لإتمام الحجز:</span>
                    </div>
                    <ul style="margin-right: 24px; list-style-type: disc; margin-top: 5px;">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card">
                <h2 class="card-title">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    اختر يوم الزيارة
                </h2>

                <?php if(! ($doctor->online_booking_enabled ?? true)): ?>
                    
                    <?php if(!empty($slots)): ?>
                        <div class="days-tabs" id="days-tabs">
                            <?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $times): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $dateObj = \Carbon\Carbon::parse($date)->locale('ar');
                                    $isFirst = $loop->first;
                                ?>
                                <button type="button" class="day-tab <?php echo e((old('appointment_date', array_key_first($slots)) === $date) || ($isFirst && !old('appointment_date')) ? 'active' : ''); ?>" data-date="<?php echo e($date); ?>"
                                    onclick="switchDay('<?php echo e($date); ?>')">
                                    <div class="day-name"><?php echo e($dateObj->isoFormat('ddd')); ?></div>
                                    <div class="day-date"><?php echo e($dateObj->isoFormat('D MMM')); ?></div>
                                </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    
                    <div style="background: #f0fdfa; border: 1.5px solid #0d9488; border-radius: 14px; padding: 20px; margin-top: 16px; text-align: center;">
                        <div style="font-weight: 800; color: #0f766e; font-size: 1.05rem; margin-bottom: 8px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span style="font-size: 22px;">🏥</span>
                            <span>تنويه العيادة ومواعيد العمل</span>
                        </div>
                        <p style="color: #0f172a; font-weight: 700; font-size: 0.98rem; line-height: 1.7;">
                            <?php echo e($doctor->clinic_working_hours_text ?: 'الحجز يتم في العيادة مباشرةً بحسب أسبقية الحضور.'); ?>

                        </p>
                    </div>

                    <?php
                        $firstDate = !empty($slots) ? array_key_first($slots) : today()->toDateString();
                    ?>
                    <input type="hidden" name="appointment_date" id="selected_date" value="<?php echo e(old('appointment_date', $firstDate)); ?>">
                    <input type="hidden" name="appointment_time" id="selected_time" value="<?php echo e(old('appointment_time', '12:00:00')); ?>">
                    <input type="hidden" name="idempotency_key" value="<?php echo e(\Illuminate\Support\Str::uuid()); ?>">
                    <input type="hidden" name="reschedule_appointment_id" id="reschedule_appointment_id" value="">
                    <input type="hidden" name="reschedule_token" id="reschedule_token" value="">
                <?php elseif(empty($slots)): ?>
                    <div class="no-slots-msg">
                        <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            style="margin:0 auto 12px;display:block;color:#94a3b8">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        لا توجد مواعيد متاحة خلال الأيام القادمة. يرجى التواصل مع العيادة مباشرةً.
                    </div>
                <?php else: ?>
                    
                    <div class="days-tabs" id="days-tabs">
                        <?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $times): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $dateObj = \Carbon\Carbon::parse($date)->locale('ar');
                                $isFirst = $loop->first;
                            ?>
                            <button type="button" class="day-tab <?php echo e($isFirst ? 'active' : ''); ?>" data-date="<?php echo e($date); ?>"
                                onclick="switchDay('<?php echo e($date); ?>')">
                                <div class="day-name"><?php echo e($dateObj->isoFormat('ddd')); ?></div>
                                <div class="day-date"><?php echo e($dateObj->isoFormat('D MMM')); ?></div>
                                <span class="day-slots-count"><?php echo e(count($times)); ?></span>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <?php $__currentLoopData = $slots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $times): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="slots-panel <?php echo e($loop->first ? 'active' : ''); ?>" id="panel-<?php echo e($date); ?>">
                            <div class="slots-grid">
                                <?php $__currentLoopData = $times; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $time): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button type="button"
                                        class="slot-btn <?php echo e(old('appointment_time') === $time && old('appointment_date') === $date ? 'selected' : ''); ?>"
                                        data-time="<?php echo e($time); ?>" data-date="<?php echo e($date); ?>"
                                        onclick="selectSlot(this, '<?php echo e($date); ?>', '<?php echo e($time); ?>')">
                                        <?php echo e(\Carbon\Carbon::parse($time)->format('h:i A')); ?>

                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <input type="hidden" name="appointment_date" id="selected_date" value="<?php echo e(old('appointment_date')); ?>">
                    <input type="hidden" name="appointment_time" id="selected_time" value="<?php echo e(old('appointment_time')); ?>">
                    <input type="hidden" name="idempotency_key" value="<?php echo e(\Illuminate\Support\Str::uuid()); ?>">
                    <input type="hidden" name="reschedule_appointment_id" id="reschedule_appointment_id" value="">
                    <input type="hidden" name="reschedule_token" id="reschedule_token" value="">

                    
                    <div class="selected-slot-display" id="slot-display"
                        style="<?php echo e(old('appointment_date') ? '' : 'display:none;'); ?>">
                        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="selected-slot-text" id="slot-display-text">
                            <?php if(old('appointment_date') && old('appointment_time')): ?>
                                <?php echo e(\Carbon\Carbon::parse(old('appointment_date'))->locale('ar')->isoFormat('dddd D MMMM')); ?>

                                —
                                <?php echo e(\Carbon\Carbon::parse(old('appointment_time'))->format('h:i A')); ?>

                            <?php endif; ?>
                        </span>
                    </div>

                    <?php $__errorArgs = ['appointment_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="error-msg"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="error-msg"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php endif; ?>
            </div>

            
            <div class="card">
                <h2 class="card-title">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    بياناتك
                </h2>

                
                <div class="form-group">
                    <label for="phone">رقم الهاتف <span class="required">*</span></label>
                    <div class="input-wrapper">
                        <input type="tel" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="01xxxxxxxxx"
                            dir="ltr" required oninput="onPhoneInput(this.value)">
                        <span class="input-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </span>
                    </div>
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group" id="name-field">
                    <label for="name">
                        الاسم الكامل
                        <span class="required" id="name-required">*</span>
                        <span class="optional" id="name-optional" style="display:none">— سيتم ملء بياناتك
                            تلقائياً</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>"
                            placeholder="مثال: أحمد محمد">
                        <span class="input-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group" id="address-field">
                    <label for="address">
                        العنوان
                        <span class="required" id="address-required">*</span>
                        <span class="optional" id="address-optional" style="display:none">— سيتم ملء بياناتك
                            تلقائياً</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" id="address" name="address" value="<?php echo e(old('address')); ?>"
                            placeholder="مثال: القاهرة، مدينة نصر">
                        <span class="input-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                    </div>
                    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group" id="gender-field">
                    <label for="gender">
                        النوع (الجنس)
                        <span class="required" id="gender-required">*</span>
                        <span class="optional" id="gender-optional" style="display:none">— سيتم ملء بياناتك
                            تلقائياً</span>
                    </label>
                    <div class="input-wrapper">
                        <select id="gender" name="gender">
                            <option value="" disabled <?php echo e(!old('gender') ? 'selected' : ''); ?>>اختر النوع...</option>
                            <option value="male" <?php echo e(old('gender') == 'male' ? 'selected' : ''); ?>>ذكر</option>
                            <option value="female" <?php echo e(old('gender') == 'female' ? 'selected' : ''); ?>>أنثى</option>
                        </select>
                        <span class="input-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label>نوع الزيارة <span class="optional">(اختياري)</span></label>
                    <div class="visit-type-group">
                        <button type="button"
                            class="visit-type-btn <?php echo e(old('type', 'first_visit') === 'first_visit' ? 'selected' : ''); ?>"
                            onclick="selectVisitType('first_visit', this)">
                            🩺 أول زيارة
                        </button>
                        <button type="button" class="visit-type-btn <?php echo e(old('type') === 'follow_up' ? 'selected' : ''); ?>"
                            onclick="selectVisitType('follow_up', this)">
                            🔄 متابعة
                        </button>
                    </div>
                    <input type="hidden" name="type" id="visit_type" value="<?php echo e(old('type', 'first_visit')); ?>">
                </div>

                
                <div class="form-group">
                    <label for="referred_by_doctor">الطبيب المرشِح /  <span class="optional">(اختياري)</span></label>
                    <div class="input-wrapper">
                        <input type="text" id="referred_by_doctor" name="referred_by_doctor" value="<?php echo e(old('referred_by_doctor')); ?>"
                            placeholder="اسم الدكتور الذي قام بترشيحك لهذه العيادة (إن وجد)">
                        <span class="input-icon">
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>
                    <?php $__errorArgs = ['referred_by_doctor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="form-group">
                    <label for="notes">ملاحظة للطبيب <span class="optional">(اختياري)</span></label>
                    <textarea id="notes" name="notes"
                        placeholder="يمكنك ذكر الشكوى الرئيسية أو أي ملاحظة تريد إيصالها للطبيب..."><?php echo e(old('notes')); ?></textarea>
                    <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Active Booking Card -->
                <div id="active-booking-card" class="card"
                    style="display: none; border-color: var(--primary); background: var(--primary-light); padding: 18px; margin-bottom: 20px;">
                    <h3 class="card-title"
                        style="color: var(--primary-dark); font-size: 1rem; border-bottom: 1px solid rgba(13, 148, 136, 0.15); margin-bottom: 12px; padding-bottom: 8px;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        لديك حجز بالفعل مع هذا الطبيب في هذا اليوم.
                    </h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px; font-weight: 500;">
                        يمكنك تعديل موعدك الحالي أو إلغاؤه قبل إنشاء حجز جديد.
                    </p>
                    <div
                        style="background: var(--surface); padding: 12px 16px; border-radius: var(--radius-md); border: 1px solid var(--border); margin-bottom: 15px; font-size: 0.9rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="font-weight: 600; color: var(--text-muted);">التاريخ:</span>
                            <span id="active-booking-date" style="font-weight: 700; color: var(--text);">—</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="font-weight: 600; color: var(--text-muted);">الوقت:</span>
                            <span id="active-booking-time" style="font-weight: 700; color: var(--text);">—</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; color: var(--text-muted);">حالة الحجز:</span>
                            <span id="active-booking-status" class="open-badge open"
                                style="padding: 2px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">—</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <a id="btn-active-view" href="#" target="_blank" class="visit-type-btn"
                            style="text-decoration: none; font-size: 0.8rem; padding: 10px; background: var(--surface);">
                            👁️ عرض
                        </a>
                        <button type="button" id="btn-active-reschedule" class="visit-type-btn"
                            style="font-size: 0.8rem; padding: 10px; color: var(--primary-dark); background: var(--surface);">
                            📅 تعديل
                        </button>
                        <button type="button" id="btn-active-cancel" class="visit-type-btn"
                            style="font-size: 0.8rem; padding: 10px; color: var(--danger); background: var(--surface);">
                            ❌ إلغاء
                        </button>
                    </div>
                </div>

                <!-- Rescheduling Banner -->
                <div id="reschedule-banner" class="selected-slot-display"
                    style="display: none; background: #fffbeb; border: 1px solid #f59e0b; justify-content: space-between; align-items: center; padding: 12px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#d97706"
                            style="flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span style="color: #b45309; font-weight: 700; font-size: 0.85rem;">
                            أنت تقوم الآن بتعديل موعدك الحالي. يرجى اختيار موعد جديد وتأكيد الحجز.
                        </span>
                    </div>
                    <button type="button" id="btn-cancel-reschedule" class="visit-type-btn"
                        style="background: var(--surface); padding: 4px 10px; font-size: 0.75rem; min-width: auto; border-color: #d97706; color: #b45309; font-weight: 700; flex-shrink: 0;">
                        إلغاء التعديل
                    </button>
                </div>

                <button type="submit" class="btn-submit" id="submit-btn">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    تأكيد الحجز
                </button>
            </div>

        </form>

    </div>

    <div class="booking-footer">
        مدعوم بواسطة نظام AI Clinic Assistant 🏥
    </div>

    <script>
        // ── Day tab switching ──
        function switchDay(date) {
            document.querySelectorAll('.day-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.slots-panel').forEach(p => p.classList.remove('active'));
            document.querySelector(`[data-date="${date}"].day-tab`)?.classList.add('active');
            document.getElementById(`panel-${date}`)?.classList.add('active');
            const selectedDateInput = document.getElementById('selected_date');
            if (selectedDateInput) {
                selectedDateInput.value = date;
            }
        }

        // ── Slot selection ──
        function selectSlot(btn, date, time) {
            document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            document.getElementById('selected_date').value = date;
            document.getElementById('selected_time').value = time;

            // Format display
            const dateStr = new Date(date).toLocaleDateString('ar-EG', { weekday: 'long', day: 'numeric', month: 'long' });
            const timeObj = new Date('1970-01-01T' + time);
            const timeStr = timeObj.toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('slot-display-text').textContent = dateStr + ' — ' + timeStr;
            document.getElementById('slot-display').style.display = 'flex';

            // Check active booking
            checkActiveBooking();
        }

        // ── Visit type selection ──
        function selectVisitType(value, btn) {
            document.querySelectorAll('.visit-type-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            document.getElementById('visit_type').value = value;
        }

        // ── Phone input: when user types, show/hide name field guidance ──
        // (server-side decides if patient exists; client-side just UX)
        function onPhoneInput(val) {
            // No AJAX lookup for simplicity — server handles it
        }

        // ── Form submit validation ──
        document.getElementById('booking-form')?.addEventListener('submit', function (e) {
            const date = document.getElementById('selected_date')?.value;
            const time = document.getElementById('selected_time')?.value;
            const phone = document.getElementById('phone')?.value;
            const isOnlineSlotsEnabled = <?php echo e(($doctor->online_booking_enabled ?? true) ? 'true' : 'false'); ?>;

            if (isOnlineSlotsEnabled && (!date || !time)) {
                e.preventDefault();
                alert('يرجى اختيار موعد أولاً.');
                return;
            }
            if (!isOnlineSlotsEnabled && !date) {
                e.preventDefault();
                alert('يرجى اختيار يوم الحجز أولاً.');
                return;
            }
            if (!phone) {
                e.preventDefault();
                alert('يرجى إدخال رقم الهاتف.');
                return;
            }
            document.getElementById('submit-btn').disabled = true;
            document.getElementById('submit-btn').textContent = 'جارٍ الحجز...';
        });

        // ── Check active booking via AJAX ──
        let activeBookingCheckTimeout = null;

        function checkActiveBooking() {
            const phone = document.getElementById('phone')?.value;
            const date = document.getElementById('selected_date')?.value;
            const doctorSlug = "<?php echo e($doctor->booking_slug); ?>";

            if (!phone || !date) {
                hideActiveBookingCard();
                return;
            }

            clearTimeout(activeBookingCheckTimeout);
            activeBookingCheckTimeout = setTimeout(() => {
                const url = `/book/${doctorSlug}/check-active?phone=${encodeURIComponent(phone)}&appointment_date=${encodeURIComponent(date)}`;

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.has_active) {
                            showActiveBookingCard(data.appointment, data.urls);
                        } else {
                            if (!document.getElementById('reschedule_appointment_id').value) {
                                hideActiveBookingCard();
                            }
                        }
                    })
                    .catch(err => console.error('Error checking active booking:', err));
            }, 300);
        }

        function showActiveBookingCard(appointment, urls) {
            document.getElementById('active-booking-date').textContent = appointment.date_formatted;
            document.getElementById('active-booking-time').textContent = appointment.time_formatted;
            document.getElementById('active-booking-status').textContent = appointment.status_label;

            // Show status badge color correctly
            const statusBadge = document.getElementById('active-booking-status');
            if (appointment.status === 'confirmed') {
                statusBadge.style.background = '#d1fae5';
                statusBadge.style.color = '#065f46';
            } else {
                statusBadge.style.background = '#fef3c7';
                statusBadge.style.color = '#d97706';
            }

            document.getElementById('btn-active-view').setAttribute('href', urls.view);
            document.getElementById('btn-active-cancel').setAttribute('data-url', urls.cancel);

            const rescheduleBtn = document.getElementById('btn-active-reschedule');
            rescheduleBtn.setAttribute('data-id', appointment.id);
            rescheduleBtn.setAttribute('data-token', appointment.share_token);

            document.getElementById('active-booking-card').style.display = 'block';
            document.getElementById('submit-btn').style.display = 'none';

            // Hide selected slot message while displaying active booking card
            document.getElementById('slot-display').style.display = 'none';
        }

        function hideActiveBookingCard() {
            document.getElementById('active-booking-card').style.display = 'none';
            document.getElementById('submit-btn').style.display = 'flex';

            if (document.getElementById('selected_date').value) {
                document.getElementById('slot-display').style.display = 'flex';
            }
        }

        // Attach listeners
        document.getElementById('phone')?.addEventListener('input', checkActiveBooking);

        // Reschedule action
        document.getElementById('btn-active-reschedule')?.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const token = this.getAttribute('data-token');

            document.getElementById('reschedule_appointment_id').value = id;
            document.getElementById('reschedule_token').value = token;

            document.getElementById('reschedule-banner').style.display = 'flex';
            document.getElementById('active-booking-card').style.display = 'none';

            const submitBtn = document.getElementById('submit-btn');
            submitBtn.style.display = 'flex';
            submitBtn.innerHTML = `
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 6H16"/></svg>
            تأكيد تعديل الموعد
        `;
        });

        // Cancel reschedule
        document.getElementById('btn-cancel-reschedule')?.addEventListener('click', function () {
            document.getElementById('reschedule_appointment_id').value = '';
            document.getElementById('reschedule_token').value = '';

            document.getElementById('reschedule-banner').style.display = 'none';
            document.getElementById('active-booking-card').style.display = 'block';
            document.getElementById('submit-btn').style.display = 'none';
        });

        // Cancel Booking AJAX action
        document.getElementById('btn-active-cancel')?.addEventListener('click', function () {
            if (!confirm('هل أنت متأكد من رغبتك في إلغاء هذا الموعد؟')) {
                return;
            }

            const cancelUrl = this.getAttribute('data-url');
            this.disabled = true;
            const oldText = this.textContent;
            this.textContent = 'جاري الإلغاء...';

            fetch(cancelUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert(data.error || 'حدث خطأ أثناء إلغاء الموعد.');
                        this.disabled = false;
                        this.textContent = oldText;
                    }
                })
                .catch(err => {
                    console.error('Error cancelling booking:', err);
                    alert('حدث خطأ أثناء الاتصال بالخادم.');
                    this.disabled = false;
                    this.textContent = oldText;
                });
        });
    </script>

</body>

</html><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/public/booking/show.blade.php ENDPATH**/ ?>