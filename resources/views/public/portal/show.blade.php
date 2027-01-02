<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>الملف الطبي — {{ $patient->name }} | {{ $doctor->clinic_name ?? 'العيادة' }}</title>
    <meta name="description" content="الملف الطبي الرقمي للمريض {{ $patient->name }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="vapid-public-key" content="{{ config('medication.vapid.public_key') }}">

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900;950&display=swap" rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        :root {
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --primary-light: #e0f2fe;
            --primary-surface: #f0f9ff;
            --navy-dark: #0b1f3a;
            --navy-card: #082142;
            --navy-hover: #132f55;
            --accent-blue: #38bdf8;
            --success: #10b981;
            --success-light: #ecfdf5;
            --warning: #f59e0b;
            --warning-light: #fffbeb;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --bg: #f0f4f8;
            --card: #ffffff;
            --card-subtle: #f8fafc;
            --card-hover: #f1f5f9;
            --text: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --radius-xl: 20px;
            --radius: 14px;
            --radius-sm: 10px;
            --shadow-xs: 0 1px 3px rgba(0, 0, 0, 0.04);
            --shadow-sm: 0 2px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.03);
            --shadow: 0 4px 12px -1px rgba(0, 0, 0, 0.06), 0 2px 6px -1px rgba(0, 0, 0, 0.04);
            --shadow-lg: 0 12px 32px -4px rgba(0, 0, 0, 0.1), 0 4px 8px -2px rgba(0, 0, 0, 0.05);
            --font: 'Cairo', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --top-nav-height: 64px;
        }

        /* Dark Theme Support — Refined Medical Slate Palette (Harmonized with System) */
        body.dark-mode {
            --bg: #090e17;
            --card: #111a28;
            --card-subtle: #172235;
            --card-hover: #1c2b42;
            --text: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border: #1e2e44;
            --border-light: #162335;
            --primary-light: rgba(37, 99, 235, 0.18);
            --primary-surface: rgba(37, 99, 235, 0.10);
            --shadow-xs: 0 1px 3px rgba(0, 0, 0, 0.4);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.45);
            --shadow: 0 4px 16px rgba(0, 0, 0, 0.55);
            --shadow-lg: 0 14px 36px rgba(0, 0, 0, 0.65);
        }

        body, button, input, select, textarea {
            font-family: var(--font);
        }

        body {
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* ── Top Navigation Bar ── */
        .top-navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--top-nav-height);
            background: var(--card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
            backdrop-filter: blur(12px);
        }

        body.dark-mode .top-navbar {
            background: rgba(17, 26, 40, 0.92);
            backdrop-filter: blur(16px);
            border-bottom-color: rgba(30, 46, 68, 0.8);
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.3);
        }

        .nav-right-brand {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .brand-title-text {
            font-size: 1.2rem;
            font-weight: 900;
            color: var(--navy-dark);
            letter-spacing: -0.01em;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: color 0.2s ease;
        }

        body.dark-mode .brand-title-text {
            color: #f1f5f9;
        }

        .nav-links-menu {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link-anchor {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--text-secondary);
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 10px;
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .nav-link-anchor:hover {
            color: var(--primary-dark);
            background: var(--primary-surface);
        }

        body.dark-mode .nav-link-anchor:hover {
            background: rgba(56, 189, 248, 0.08);
            color: var(--accent-blue);
        }

        .nav-link-anchor.active {
            color: var(--primary-dark);
            font-weight: 800;
            background: var(--primary-light);
        }

        body.dark-mode .nav-link-anchor.active {
            color: var(--accent-blue);
            background: rgba(56, 189, 248, 0.12);
        }

        .nav-link-anchor.active::after {
            content: '';
            position: absolute;
            bottom: -16px;
            right: 50%;
            transform: translateX(50%);
            width: 24px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent-blue));
            border-radius: 3px 3px 0 0;
        }

        .nav-left-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-icon-circle-btn {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--card-subtle);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.92rem;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-icon-circle-btn:hover {
            color: var(--text);
            border-color: var(--primary);
            background: var(--primary-surface);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        body.dark-mode .nav-icon-circle-btn:hover {
            background: rgba(56, 189, 248, 0.08);
            border-color: rgba(56, 189, 248, 0.3);
        }

        .nav-badge-ping {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            border: 2px solid var(--card);
            animation: pulseRing 2s infinite;
        }

        .nav-avatar-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.92rem;
            font-weight: 900;
            border: 2px solid rgba(147, 197, 253, 0.4);
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
        }

        /* ── Main Layout: Sidebar on RIGHT, Content on LEFT (in RTL) ── */
        .portal-layout-wrapper {
            max-width: 1320px;
            margin: 0 auto;
            padding: 24px 24px 80px 24px;
            display: flex;
            flex-direction: row; /* In RTL, first child appears on the RIGHT */
            gap: 24px;
            align-items: flex-start;
        }

        /* ── Sidebar (On the RIGHT in RTL) ── */
        .portal-sidebar-col {
            width: 280px;
            flex-shrink: 0;
            position: sticky;
            top: calc(var(--top-nav-height) + 24px);
        }

        .sidebar-inner-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 24px 16px;
            box-shadow: var(--shadow-sm);
        }

        .sidebar-patient-header {
            text-align: center;
            padding-bottom: 20px;
            margin-bottom: 16px;
        }

        .sidebar-avatar-lg {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #0284c7 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 900;
            margin: 0 auto 12px auto;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.3);
            border: 2px solid rgba(147, 197, 253, 0.35);
        }

        .sidebar-name-title {
            font-size: 1.15rem;
            font-weight: 900;
            color: var(--navy-dark);
            margin-bottom: 4px;
            line-height: 1.3;
        }

        body.dark-mode .sidebar-name-title {
            color: #f1f5f9;
        }

        .sidebar-active-status {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .status-dot-pulse {
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
            animation: pulseRing 2s infinite;
        }

        @keyframes pulseRing {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
            }
            70% {
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .btn-new-appointment {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 800;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
            margin-bottom: 16px;
        }

        .btn-new-appointment:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45);
        }

        .sidebar-nav-items {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-link-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text-secondary);
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: right;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .sidebar-link-btn:hover {
            background: var(--card-hover);
            color: var(--text);
            transform: translateX(-2px);
        }

        .sidebar-link-btn.active {
            background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
            color: #ffffff;
            font-weight: 800;
            box-shadow: 0 4px 14px rgba(56, 189, 248, 0.35);
        }

        .sidebar-link-btn.active .sidebar-icon-wrap {
            color: #ffffff;
        }

        .sidebar-btn-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-icon-wrap {
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-bottom-section {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid var(--border-light);
        }

        .sidebar-settings-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-secondary);
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .sidebar-settings-btn:hover {
            color: var(--text);
            background: var(--card-hover);
        }

        /* ── Main Content Area (On the LEFT in RTL) ── */
        .portal-main-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        /* ── Hero Banner Card (Deep Navy Elegant Banner) ── */
        .hero-main-card {
            background: linear-gradient(135deg, #061e3a 0%, #072a53 25%, #034b8c 50%, #06386e 75%, #0b2a52 100%);
            border-radius: var(--radius-xl);
            padding: 34px 28px 30px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 36px rgba(7, 42, 83, 0.32), 0 4px 12px rgba(0, 0, 0, 0.12);
            text-align: center;
        }

        body.dark-mode .hero-main-card {
            background: linear-gradient(135deg, #0d1726 0%, #14233a 50%, #0d1a2d 100%);
            border: 1px solid rgba(56, 189, 248, 0.22);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.5), 0 0 35px rgba(37, 99, 235, 0.08);
        }

        body.dark-mode .hero-main-card::before {
            background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, transparent 60%);
        }

        .hero-main-card::before {
            content: '';
            position: absolute;
            top: -60%;
            left: 15%;
            width: 70%;
            height: 220%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.12) 0%, transparent 55%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-main-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                repeating-linear-gradient(
                    0deg,
                    transparent 0px,
                    transparent 40px,
                    rgba(255, 255, 255, 0.015) 40px,
                    rgba(255, 255, 255, 0.015) 41px
                ),
                repeating-linear-gradient(
                    90deg,
                    transparent 0px,
                    transparent 40px,
                    rgba(255, 255, 255, 0.015) 40px,
                    rgba(255, 255, 255, 0.015) 41px
                );
            pointer-events: none;
        }

        .hero-clinic-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 5px 16px;
            border-radius: 24px;
            font-size: 0.76rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .hero-patient-name-big {
            font-size: 2.2rem;
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 14px;
            letter-spacing: -0.02em;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .hero-meta-capsules {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .hero-capsule-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 5px 14px;
            border-radius: 14px;
            font-size: 0.82rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.95);
            transition: all 0.2s ease;
        }

        .hero-capsule-item:hover {
            background: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.22);
            transform: translateY(-1px);
        }

        /* ── Modern Accordion Section Cards ── */
        .accordion-section-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xs);
            overflow: hidden;
            transition: all 0.25s ease;
            border-right: 3px solid transparent;
        }

        .accordion-section-card:hover {
            box-shadow: var(--shadow);
            border-right-color: var(--primary);
        }

        body.dark-mode .accordion-section-card:hover {
            border-right-color: var(--accent-blue);
        }

        .accordion-header-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            background: var(--card);
            cursor: pointer;
            user-select: none;
            transition: background-color 0.2s ease;
        }

        .accordion-header-btn:hover {
            background: var(--card-hover);
        }

        .accordion-header-btn.is-open {
            border-bottom: 1px solid var(--border);
        }

        .accordion-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
            font-weight: 800;
            color: var(--text);
        }

        .accordion-title-icon {
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }

        .accordion-info-circle {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0284c7, #0ea5e9);
            color: white;
            font-size: 0.65rem;
            font-weight: 900;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 4px;
        }

        .accordion-badge-pill {
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 0.74rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 12px;
        }

        body.dark-mode .accordion-badge-pill {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .accordion-chevron-icon {
            font-size: 0.75rem;
            color: var(--text-muted);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .accordion-chevron-icon.rotate-closed {
            transform: rotate(-90deg);
        }

        .accordion-body-content {
            padding: 22px;
            background: var(--card);
        }

        /* ── Specific Item Styles Inside Accordions ── */
        .visit-note-card {
            background: var(--card-subtle);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            transition: all 0.2s ease;
        }

        .visit-note-card:hover {
            background: var(--card);
            border-color: #cbd5e1;
            box-shadow: var(--shadow-sm);
            transform: translateY(-1px);
        }

        .visit-note-card:last-child {
            margin-bottom: 0;
        }

        .visit-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.12);
        }

        body.dark-mode .visit-icon-box {
            background: rgba(37, 99, 235, 0.16);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.25);
        }

        .visit-note-info {
            flex: 1;
        }

        .visit-note-title {
            font-size: 0.92rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 3px;
        }

        .visit-note-text {
            font-size: 0.86rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Appointment Card Item */
        .appointment-timeline-box {
            background: var(--card-subtle);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            border-right: 3px solid var(--primary);
            transition: all 0.2s ease;
        }

        .appointment-timeline-box:hover {
            background: var(--card);
            box-shadow: var(--shadow-sm);
            transform: translateY(-1px);
        }

        .appointment-timeline-box:last-child {
            margin-bottom: 0;
        }

        .apt-date-time-line {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }

        .apt-title-big {
            font-size: 1.05rem;
            font-weight: 900;
            color: var(--text);
            margin-bottom: 3px;
        }

        .apt-diag-line {
            font-size: 0.84rem;
            color: var(--text-secondary);
        }

        .apt-status-tag {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 8px;
            font-size: 0.74rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .apt-status-tag.completed {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .apt-status-tag.scheduled {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .apt-status-tag.cancelled {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .apt-status-tag.missed {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        /* ── Medication Reminders Inside Accordion ── */
        .med-push-alert-banner {
            background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%);
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        body.dark-mode .med-push-alert-banner {
            background: linear-gradient(135deg, #131e30 0%, #17273e 100%);
            border-color: rgba(56, 189, 248, 0.25);
        }

        .btn-push-action {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-push-action.active-style {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .btn-push-action.inactive-style {
            background: #0284c7;
            color: white;
            box-shadow: 0 2px 6px rgba(2, 132, 199, 0.3);
        }

        .adherence-metric-bar {
            background: var(--card-subtle);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 16px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dose-schedule-card {
            background: var(--card-subtle);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 10px;
            transition: all 0.15s ease;
        }

        .dose-schedule-card:hover {
            background: var(--card);
            border-color: #cbd5e1;
        }

        .dose-main-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .dose-title-text {
            font-size: 0.95rem;
            font-weight: 900;
            color: var(--text);
        }

        .dose-frequency-pill {
            background: #e0f2fe;
            color: #0369a1;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 6px;
        }

        body.dark-mode .dose-frequency-pill {
            background: rgba(37, 99, 235, 0.2);
            color: #7dd3fc;
            border: 1px solid rgba(59, 130, 246, 0.25);
        }

        .dose-actions-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .btn-dose-ctrl {
            font-size: 0.78rem;
            font-weight: 800;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s ease;
        }

        .btn-dose-ctrl.taken {
            background: #10b981;
            color: white;
        }

        .btn-dose-ctrl.taken:hover {
            background: #059669;
        }

        .btn-dose-ctrl.snooze {
            background: var(--card);
            color: var(--text-secondary);
            border-color: var(--border);
        }

        .btn-dose-ctrl.snooze:hover {
            background: var(--card-hover);
            color: var(--text);
        }

        .btn-dose-ctrl.skip {
            background: #fff1f2;
            color: #e11d48;
            border-color: #fecdd3;
        }

        .btn-dose-ctrl.skip:hover {
            background: #ffe4e6;
        }

        /* ── Floating AI Clinic Assistant (Bottom-Left) ── */
        .chat-floating-wrap {
            position: fixed;
            bottom: 22px;
            left: 22px;
            z-index: 1000;
        }

        /* ── Animated Speech Bubble with Bouncing Dots ── */
        .animated-speech-bubble {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: speechBubbleFloat 2.8s infinite ease-in-out;
        }

        .speech-bubble-svg {
            display: block;
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.12));
        }

        .bubble-anim-dot {
            animation: chatDotBounce 1.3s infinite ease-in-out both;
            transform-origin: center;
        }

        .bubble-anim-dot.dot-1 {
            animation-delay: 0s;
        }

        .bubble-anim-dot.dot-2 {
            animation-delay: 0.2s;
        }

        .bubble-anim-dot.dot-3 {
            animation-delay: 0.4s;
        }

        @keyframes chatDotBounce {
            0%, 80%, 100% {
                transform: translateY(0);
                opacity: 0.35;
            }
            40% {
                transform: translateY(-3.5px);
                opacity: 1;
            }
        }

        @keyframes speechBubbleFloat {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-2.5px) scale(1.04);
            }
        }

        .chat-floating-button {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb 0%, #0284c7 60%, #0ea5e9 100%);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.25);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.45);
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: chatBtnPulse 3s infinite;
        }

        @keyframes chatBtnPulse {
            0%, 100% {
                box-shadow: 0 8px 24px rgba(37, 99, 235, 0.45);
                transform: scale(1);
            }
            50% {
                box-shadow: 0 8px 28px rgba(37, 99, 235, 0.65), 0 0 0 8px rgba(37, 99, 235, 0.15);
                transform: scale(1.03);
            }
        }

        .chat-floating-button:hover {
            transform: scale(1.08);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.55);
            animation: none;
        }

        .chat-popup-window {
            position: fixed;
            bottom: 90px;
            left: 22px;
            width: 375px;
            max-width: calc(100vw - 32px);
            height: 520px;
            max-height: calc(100vh - 120px);
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 999;
            transform-origin: bottom left;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body.dark-mode .chat-popup-window {
            background: #111a28;
            border-color: #1e2e44;
            box-shadow: 0 25px 50px -10px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.07);
        }

        .chat-popup-header {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #0284c7 100%);
            color: white;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        body.dark-mode .chat-popup-header {
            background: linear-gradient(135deg, #0f1c30 0%, #172a48 50%, #1a365d 100%);
            border-bottom: 1px solid rgba(56, 189, 248, 0.15);
        }

        .chat-header-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chat-header-avatar {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            color: white;
            flex-shrink: 0;
        }

        .chat-online-badge-dot {
            position: absolute;
            bottom: -2px;
            right: -2px;
            width: 10px;
            height: 10px;
            background: #22c55e;
            border: 2px solid white;
            border-radius: 50%;
        }

        body.dark-mode .chat-online-badge-dot {
            border-color: #111a28;
        }

        .chat-header-text {
            display: flex;
            flex-direction: column;
            text-align: right;
        }

        .chat-header-main-title {
            font-size: 0.92rem;
            font-weight: 800;
            line-height: 1.25;
            color: #ffffff;
            letter-spacing: -0.01em;
        }

        .chat-header-sub-title {
            font-size: 0.72rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 2px;
        }

        .chat-status-pulse {
            width: 6px;
            height: 6px;
            background: #4ade80;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 6px #4ade80;
        }

        .chat-close-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            flex-shrink: 0;
        }

        .chat-close-icon-btn:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: scale(1.05);
        }

        .chat-messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 16px 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: var(--bg);
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.35) transparent;
        }

        .chat-messages-container::-webkit-scrollbar {
            width: 5px;
        }

        .chat-messages-container::-webkit-scrollbar-track {
            background: transparent;
        }

        .chat-messages-container::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.35);
            border-radius: 9999px;
        }

        .chat-messages-container::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.6);
        }

        .chat-bubble-item {
            max-width: 86%;
            padding: 10px 14px;
            font-size: 0.85rem;
            line-height: 1.6;
            word-break: break-word;
            position: relative;
            transition: all 0.2s ease;
        }

        .chat-bubble-item.user {
            align-self: flex-end;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            border-radius: 16px 16px 4px 16px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }

        .chat-bubble-item.assistant {
            align-self: flex-start;
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            border-radius: 16px 16px 16px 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        body.dark-mode .chat-bubble-item.assistant {
            background: #172235;
            color: #f1f5f9;
            border-color: #1e2e44;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .chat-bubble-item.doctor {
            align-self: flex-start;
            background: #f0fdf4;
            color: #14532d;
            border: 1px solid #bbf7d0;
            border-radius: 16px 16px 16px 4px;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.06);
        }

        body.dark-mode .chat-bubble-item.doctor {
            background: rgba(16, 185, 129, 0.12);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, 0.25);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .chat-sender-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .chat-sender-label.assistant-label {
            color: #2563eb;
        }

        body.dark-mode .chat-sender-label.assistant-label {
            color: #60a5fa;
        }

        .chat-sender-label.doctor-label {
            color: #059669;
        }

        body.dark-mode .chat-sender-label.doctor-label {
            color: #34d399;
        }

        .badge-role {
            font-size: 0.65rem;
            padding: 1px 6px;
            border-radius: 6px;
            background: rgba(16, 185, 129, 0.15);
            color: #047857;
            font-weight: 700;
        }

        body.dark-mode .badge-role {
            background: rgba(16, 185, 129, 0.25);
            color: #6ee7b7;
        }

        .typing-bubble {
            display: inline-flex !important;
            align-items: center;
            gap: 7px;
            padding: 11px 16px !important;
            width: auto !important;
            border-radius: 16px 16px 16px 4px !important;
            background: var(--card) !important;
            border: 1px solid var(--border) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2563eb;
            display: inline-block;
            animation: typingWave 1.3s infinite ease-in-out both;
        }

        body.dark-mode .typing-dot {
            background: #60a5fa;
        }

        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typingWave {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.35;
            }
            30% {
                transform: translateY(-6px);
                opacity: 1;
            }
        }

        .chat-input-bar-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            background: var(--card);
            border-top: 1px solid var(--border);
        }

        .chat-input-styled {
            flex: 1;
            padding: 10px 16px;
            border: 1.5px solid var(--border);
            border-radius: 24px;
            font-family: var(--font);
            font-size: 0.86rem;
            background: var(--card-subtle);
            color: var(--text);
            outline: none;
            transition: all 0.2s ease;
        }

        .chat-input-styled:focus {
            border-color: #2563eb;
            background: var(--card);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .chat-send-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
            flex-shrink: 0;
        }

        .chat-send-icon-btn:hover:not(:disabled) {
            transform: scale(1.08);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.5);
        }

        .chat-send-icon-btn:active:not(:disabled) {
            transform: scale(0.95);
        }

        .chat-send-icon-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* ── Modal Dialog ── */
        .modal-screen-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-popup-panel {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            max-width: 440px;
            width: 100%;
            padding: 24px;
            box-shadow: var(--shadow-lg);
            color: var(--text);
        }

        .form-ctrl-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--card);
            color: var(--text);
            font-family: var(--font);
            font-size: 0.88rem;
            outline: none;
        }

        .form-ctrl-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.12);
        }

        /* ── Hamburger 3-Bars Button for Mobile/Tablet ── */
        .mobile-hamburger-btn {
            display: none;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--card-subtle);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 0;
            flex-shrink: 0;
        }

        .hamburger-bar {
            width: 18px;
            height: 2.2px;
            background: var(--text);
            border-radius: 2px;
            transition: all 0.2s ease;
        }

        .mobile-hamburger-btn:hover {
            background: var(--card-hover);
            border-color: var(--primary);
        }

        .mobile-drawer-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1100;
        }

        .mobile-drawer-close-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .drawer-badge-tag {
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--primary-dark);
            background: var(--primary-light);
            padding: 3px 10px;
            border-radius: 8px;
        }

        body.dark-mode .drawer-badge-tag {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .drawer-close-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--card-subtle);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 800;
        }

        .drawer-close-btn:hover {
            color: var(--text);
            background: var(--card-hover);
        }

        /* ── Responsive Styling for All Screens ── */
        @media (max-width: 1024px) {
            .mobile-hamburger-btn {
                display: flex;
            }

            .mobile-drawer-backdrop {
                display: block;
            }

            .mobile-drawer-close-bar {
                display: flex;
            }

            .portal-layout-wrapper {
                flex-direction: column;
                padding: 18px 16px 90px 16px;
                gap: 18px;
                max-width: 100%;
            }

            .portal-sidebar-col {
                position: fixed;
                top: 0;
                right: 0;
                bottom: 0;
                width: 320px;
                max-width: 85vw;
                height: 100vh;
                z-index: 1200;
                background: var(--card);
                box-shadow: -6px 0 30px rgba(0, 0, 0, 0.25);
                overflow-y: auto;
                transform: translateX(105%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .portal-sidebar-col.drawer-open {
                transform: translateX(0);
            }

            .sidebar-inner-card {
                border: none;
                box-shadow: none;
                border-radius: 0;
                padding: 20px 16px;
                min-height: 100vh;
            }

            .portal-main-col {
                width: 100%;
                max-width: 100%;
            }

            .nav-links-menu {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .top-navbar {
                padding: 0 12px;
                height: 58px;
            }

            .nav-right-brand {
                gap: 12px;
            }

            .nav-left-actions {
                gap: 6px;
            }

            .nav-icon-circle-btn {
                width: 34px;
                height: 34px;
                font-size: 0.85rem;
                border-radius: 8px;
            }

            .nav-avatar-icon {
                width: 34px;
                height: 34px;
                font-size: 0.85rem;
                border-radius: 8px;
            }

            .portal-layout-wrapper {
                padding: 12px 10px 90px 10px;
                gap: 14px;
            }

            .brand-title-text {
                font-size: 1rem;
                max-width: 160px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .hero-main-card {
                padding: 20px 14px;
                border-radius: 16px;
            }

            .hero-clinic-tag {
                font-size: 0.72rem;
                padding: 4px 10px;
                margin-bottom: 10px;
            }

            .hero-patient-name-big {
                font-size: 1.5rem;
                margin-bottom: 10px;
                word-break: break-word;
            }

            .hero-meta-capsules {
                gap: 6px;
            }

            .hero-capsule-item {
                font-size: 0.76rem;
                padding: 4px 10px;
            }

            .accordion-section-card {
                border-radius: 14px;
            }

            .accordion-header-btn {
                padding: 14px 14px;
                font-size: 0.92rem;
            }

            .accordion-title-icon {
                font-size: 1.15rem;
            }

            .accordion-chevron-icon {
                font-size: 0.82rem;
            }

            .accordion-body-content {
                padding: 14px 12px;
            }

            .appointment-timeline-box {
                flex-direction: column;
                gap: 10px;
                padding: 14px;
            }

            .med-push-alert-banner {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
                gap: 10px;
            }

            .btn-push-action {
                width: 100%;
                padding: 8px;
            }

            .dose-actions-row {
                flex-direction: column;
                width: 100%;
            }

            .btn-dose-ctrl {
                width: 100%;
                justify-content: center;
                padding: 8px;
            }

            .chat-floating-wrap {
                bottom: 16px;
                left: 16px;
            }

            .chat-floating-button {
                width: 48px;
                height: 48px;
                font-size: 1.25rem;
            }

            .chat-popup-window {
                position: fixed;
                bottom: 74px;
                left: 8px;
                right: 8px;
                width: auto;
                max-width: none;
                height: calc(100vh - 110px);
                max-height: 560px;
                border-radius: 16px;
            }

            .modal-popup-panel {
                padding: 18px 14px;
                border-radius: 14px;
                max-width: 92vw;
            }
        }
    </style>
</head>

<body x-data="portalApp()">
    @php
        $latestDoctorNotes = $appointments->where('status', 'completed')->whereNotNull('doctor_notes')->first();
        $radiologyDoctorNotes = $radiologies->whereNotNull('doctor_note');
    @endphp

    <!-- ── Top Navigation Bar ── -->
    <header class="top-navbar">
        <!-- Right: Hamburger (☰) for Mobile + Brand Name (Patient / Doctor) & Quick Nav Links -->
        <div class="nav-right-brand">
            <!-- 3-Bars Hamburger Button (Mobile / Tablet Only) -->
            <button type="button" class="mobile-hamburger-btn" @click="mobileSidebarOpen = true" title="القائمة الرئيسية" aria-label="القائمة">
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
            </button>

            <a href="#" class="brand-title-text">
                {{ $patient->name }}
            </a>

            <nav class="nav-links-menu">
                <a href="#hero-section" class="nav-link-anchor" :class="{ active: activeNav === 'home' }" @click="activeNav = 'home'">الرئيسية</a>
                <a href="#appointments-section" class="nav-link-anchor" :class="{ active: activeNav === 'appointments' }" @click="activeNav = 'appointments'; sections.appointments = true;">المواعيد</a>
                <a href="#medications-section" class="nav-link-anchor" :class="{ active: activeNav === 'medications' }" @click="activeNav = 'medications'; sections.medications = true;">الأدوية</a>
                <a href="#radiologies-section" class="nav-link-anchor" :class="{ active: activeNav === 'radiologies' }" @click="activeNav = 'radiologies'; sections.radiologies = true;">النتائج</a>
            </nav>
        </div>

        <!-- Left: Action Tools (Avatar, Print PDF, Bell, Dark Mode, Globe) -->
        <div class="nav-left-actions">
            <!-- Print Medical Record PDF -->
            <a href="{{ route('patient-portal.print-pdf', $token) }}" target="_blank" class="nav-icon-circle-btn" title="طباعة / تحميل الملف الطبي الشامل PDF" aria-label="Print Medical File PDF" style="text-decoration: none;">
                📄
            </a>

            <!-- Language (Globe) -->
            <button type="button" class="nav-icon-circle-btn" title="اللغة: العربية" aria-label="Language">
                🌐
            </button>

            <!-- Theme Toggle (Moon / Sun) -->
            <button type="button" class="nav-icon-circle-btn" @click="toggleTheme()" title="تبديل المظهر الليلي" aria-label="Toggle Dark Mode">
                <span x-text="darkMode ? '☀️' : '🌙'"></span>
            </button>

            <!-- Notification Bell Icon -->
            <button type="button" class="nav-icon-circle-btn" @click="openSettingsModal = true" title="التنبيهات والإعدادات" aria-label="Notifications">
                🔔
                <template x-if="meds.has_push_subscription">
                    <span class="nav-badge-ping"></span>
                </template>
            </button>

            <!-- Avatar -->
            <div class="nav-avatar-icon" title="{{ $patient->name }}">
                {{ mb_substr($patient->name, 0, 1, 'UTF-8') }}
            </div>
        </div>
    </header>

    <!-- ── Main Grid Layout Wrapper: In RTL, 1st child is on RIGHT, 2nd child is on LEFT ── -->
    <div class="portal-layout-wrapper">

        <!-- ── 1. Right Sidebar (Desktop: Right Column, Mobile: Offcanvas Drawer with ☰) ── -->
        <!-- Mobile Drawer Backdrop -->
        <div class="mobile-drawer-backdrop" x-show="mobileSidebarOpen" @click="mobileSidebarOpen = false" x-transition.opacity style="display: none;"></div>

        <aside class="portal-sidebar-col" :class="{ 'drawer-open': mobileSidebarOpen }">
            <div class="sidebar-inner-card">
                <!-- Mobile Drawer Header with Close Button -->
                <div class="mobile-drawer-close-bar">
                    <div class="drawer-badge-tag">القائمة الرئيسية</div>
                    <button type="button" class="drawer-close-btn" @click="mobileSidebarOpen = false" aria-label="إغلاق">✕</button>
                </div>

                <!-- Patient Profile Summary -->
                <div class="sidebar-patient-header">
                    <div class="sidebar-avatar-lg">{{ mb_substr($patient->name, 0, 1, 'UTF-8') }}</div>
                    <h2 class="sidebar-name-title">{{ $patient->name }}</h2>
                    <div class="sidebar-active-status">
                        <span class="status-dot-pulse"></span>
                        <span>الملف الطبي النشط</span>
                    </div>
                </div>

                <!-- Book New Appointment CTA Button -->
                @if($doctor->booking_slug)
                    <a href="{{ url('/book/' . $doctor->booking_slug) }}" target="_blank" @click="mobileSidebarOpen = false" class="btn-new-appointment">
                        <span>حجز موعد جديد</span>
                    </a>
                @else
                    <button type="button" @click="mobileSidebarOpen = false; toggleChatWithBookingPrompt()" class="btn-new-appointment">
                        <span>حجز موعد جديد</span>
                    </button>
                @endif

                <!-- Vertical Navigation Menu -->
                <ul class="sidebar-nav-items">
                    @if($doctorDirectives->isNotEmpty() || $latestDoctorNotes || $radiologyDoctorNotes->isNotEmpty())
                        <li>
                            <button type="button" class="sidebar-link-btn" :class="{ active: sections.doctorDirections }" @click="mobileSidebarOpen = false; toggleSection('doctorDirections', 'directives-section')">
                                <div class="sidebar-btn-content">
                                    <span class="sidebar-icon-wrap">💬</span>
                                    <span>توجيهات الطبيب</span>
                                </div>
                            </button>
                        </li>
                    @endif
                    <li>
                        <button type="button" class="sidebar-link-btn" :class="{ active: sections.appointments }" @click="mobileSidebarOpen = false; toggleSection('appointments', 'appointments-section')">
                            <div class="sidebar-btn-content">
                                <span class="sidebar-icon-wrap">📅</span>
                                <span>سجل المواعيد</span>
                            </div>
                            <span class="accordion-badge-pill">{{ $appointments->count() }}</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="sidebar-link-btn" :class="{ active: sections.medications }" @click="mobileSidebarOpen = false; toggleSection('medications', 'medications-section')">
                            <div class="sidebar-btn-content">
                                <span class="sidebar-icon-wrap">💊</span>
                                <span>أدويتي</span>
                            </div>
                            <span class="accordion-badge-pill" x-text="meds.doses ? meds.doses.length : 0"></span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="sidebar-link-btn" :class="{ active: sections.prescriptions }" @click="mobileSidebarOpen = false; toggleSection('prescriptions', 'prescriptions-section')">
                            <div class="sidebar-btn-content">
                                <span class="sidebar-icon-wrap">📋</span>
                                <span>الروشتات</span>
                            </div>
                            <span class="accordion-badge-pill">{{ $prescriptions->count() }}</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="sidebar-link-btn" :class="{ active: sections.radiologies }" @click="mobileSidebarOpen = false; toggleSection('radiologies', 'radiologies-section')">
                            <div class="sidebar-btn-content">
                                <span class="sidebar-icon-wrap">🔬</span>
                                <span>الأشعة والتحاليل</span>
                            </div>
                            <span class="accordion-badge-pill">{{ $radiologies->count() }}</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="sidebar-link-btn" :class="{ active: sections.upload }" @click="mobileSidebarOpen = false; toggleSection('upload', 'upload-section'); uploadForm = true;">
                            <div class="sidebar-btn-content">
                                <span class="sidebar-icon-wrap">📤</span>
                                <span>رفع تقارير</span>
                            </div>
                        </button>
                    </li>
                    <li>
                        <a href="{{ route('patient-portal.print-pdf', $token) }}" target="_blank" @click="mobileSidebarOpen = false" class="sidebar-link-btn" style="text-decoration: none;">
                            <div class="sidebar-btn-content">
                                <span class="sidebar-icon-wrap">📄</span>
                                <span>طباعة الملف الطبي (PDF)</span>
                            </div>
                            <span class="accordion-badge-pill" style="background: #0284c7; color: #ffffff; font-size: 0.72rem;">PDF</span>
                        </a>
                    </li>
                    <li>
                        <button type="button" class="sidebar-link-btn" :class="{ active: chatOpen }" @click="mobileSidebarOpen = false; chatOpen = true; $nextTick(() => scrollToBottom())">
                            <div class="sidebar-btn-content">
                                <span class="sidebar-icon-wrap">
                                    <span class="animated-speech-bubble" style="color: var(--primary);">
                                        <svg class="speech-bubble-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 22px; height: 22px;">
                                            <path d="M19.5 12C19.5 7.85786 16.1421 4.5 12 4.5C7.85786 4.5 4.5 7.85786 4.5 12C4.5 13.8058 5.13847 15.464 6.20815 16.7648C6.39865 16.9965 6.44498 17.3168 6.32688 17.5921L5.27599 20.0441C5.10931 20.433 5.48835 20.812 5.87728 20.6454L8.32924 19.5945C8.60454 19.4764 8.92489 19.5227 9.15655 19.7132C10.0213 20.4239 11.0028 20.5 12 20.5C16.1421 20.5 19.5 17.1421 19.5 12Z" fill="currentColor"/>
                                            <circle class="bubble-anim-dot dot-1" cx="8.5" cy="12" r="1.4" fill="#ffffff"/>
                                            <circle class="bubble-anim-dot dot-2" cx="12" cy="12" r="1.4" fill="#ffffff"/>
                                            <circle class="bubble-anim-dot dot-3" cx="15.5" cy="12" r="1.4" fill="#ffffff"/>
                                        </svg>
                                    </span>
                                </span>
                                <span>التحدث مع فريق متابعة العيادة</span>
                            </div>
                        </button>
                    </li>
                </ul>

                <!-- Bottom Actions: Settings only (Logout removed as requested) -->
                <div class="sidebar-bottom-section">
                    <button type="button" @click="mobileSidebarOpen = false; openSettingsModal = true" class="sidebar-settings-btn">
                        <span>⚙️</span>
                        <span>الإعدادات</span>
                    </button>
                </div>
            </div>
        </aside>

        <!-- ── 2. Main Content Column (In RTL, appears on the LEFT) ── -->
        <main class="portal-main-col">

            <!-- ── Hero Banner Card ── -->
            @if(\App\Models\OncologyProfile::withoutGlobalScopes()->where('patient_id', $patient->id)->exists())
                <a href="{{ route('patient-portal.symptoms.create', $token) }}" style="display:block;padding:16px;margin-bottom:16px;border-radius:16px;background:#fef2f2;border:2px solid #dc2626;color:#991b1b;font-weight:800;text-align:center">سجّل أعراضك (حرارة، قيء، إسهال)</a>
            @endif
            <section class="hero-main-card" id="hero-section">
                <div class="hero-clinic-tag">
                    🏥 {{ $doctor->clinic_name ?? 'عيادة الشفاء الطبية المتكاملة' }} — د. {{ $doctor->name }}
                </div>
                <h1 class="hero-patient-name-big">{{ $patient->name }}</h1>
                <div class="hero-meta-capsules">
                    @if($patient->gender)
                        <span class="hero-capsule-item">
                            {{ $patient->gender === 'male' ? '👨 ذكر' : '👩 أنثى' }}
                        </span>
                    @endif
                    @if($patient->computed_age)
                        <span class="hero-capsule-item">
                            🎂 {{ $patient->computed_age }} سنة
                        </span>
                    @endif
                    @if($patient->blood_type)
                        <span class="hero-capsule-item">
                            🩸 {{ $patient->blood_type }}
                        </span>
                    @endif
                </div>
            </section>

            <!-- ── Accordion 1: Doctor Directions (Default Closed) ── -->
            @php
                $latestDoctorNotes = $appointments->where('status', 'completed')->whereNotNull('doctor_notes')->first();
                $radiologyDoctorNotes = $radiologies->whereNotNull('doctor_note');
            @endphp

            @if($doctorDirectives->isNotEmpty() || $latestDoctorNotes || $radiologyDoctorNotes->isNotEmpty())
                <section class="accordion-section-card" id="directives-section">
                    <div class="accordion-header-btn" :class="{ 'is-open': sections.doctorDirections }" @click="toggleSection('doctorDirections')">
                        <span class="accordion-chevron-icon" :class="{ 'rotate-closed': !sections.doctorDirections }">▼</span>
                        <div class="accordion-title-wrap">
                            <span class="accordion-title-icon" style="display: inline-flex; align-items: center;">
                                <span class="animated-speech-bubble" style="color: var(--primary);">
                                    <svg class="speech-bubble-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 22px; height: 22px;">
                                        <path d="M19.5 12C19.5 7.85786 16.1421 4.5 12 4.5C7.85786 4.5 4.5 7.85786 4.5 12C4.5 13.8058 5.13847 15.464 6.20815 16.7648C6.39865 16.9965 6.44498 17.3168 6.32688 17.5921L5.27599 20.0441C5.10931 20.433 5.48835 20.812 5.87728 20.6454L8.32924 19.5945C8.60454 19.4764 8.92489 19.5227 9.15655 19.7132C10.0213 20.4239 11.0028 20.5 12 20.5C16.1421 20.5 19.5 17.1421 19.5 12Z" fill="currentColor"/>
                                        <circle class="bubble-anim-dot dot-1" cx="8.5" cy="12" r="1.4" fill="#ffffff"/>
                                        <circle class="bubble-anim-dot dot-2" cx="12" cy="12" r="1.4" fill="#ffffff"/>
                                        <circle class="bubble-anim-dot dot-3" cx="15.5" cy="12" r="1.4" fill="#ffffff"/>
                                    </svg>
                                </span>
                            </span>
                            <span>توجيهات الطبيب للمريض</span>
                        </div>
                    </div>
                    <div class="accordion-body-content" x-show="sections.doctorDirections" x-transition style="display: none;">
                        {{-- Latest visit notes --}}
                        @if($latestDoctorNotes)
                            <div class="visit-note-card">
                                <div class="visit-icon-box">📄</div>
                                <div class="visit-note-info">
                                    <div class="visit-note-title">ملاحظات الزيارة — {{ $latestDoctorNotes->appointment_date?->translatedFormat('j F Y') }}</div>
                                    <p class="visit-note-text">{{ $latestDoctorNotes->doctor_notes }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Doctor replies from AI chat --}}
                        @foreach($doctorDirectives as $directive)
                            <div class="visit-note-card">
                                <div class="visit-icon-box" style="background:#dcfce7; color:#16a34a;">🩺</div>
                                <div class="visit-note-info">
                                    <div class="visit-note-title">د. {{ $doctor->name }}</div>
                                    <p class="visit-note-text">{{ $directive['content'] }}</p>
                                </div>
                            </div>
                        @endforeach

                        {{-- Radiology Doctor notes --}}
                        @foreach($radiologyDoctorNotes as $rad)
                            <div class="visit-note-card">
                                <div class="visit-icon-box" style="background:#ede9fe; color:#7c3aed;">{{ $rad->type_icon }}</div>
                                <div class="visit-note-info">
                                    <div class="visit-note-title">توجيه بخصوص: {{ $rad->title }}</div>
                                    <p class="visit-note-text">{{ $rad->doctor_note }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- ── Accordion 2: Appointments History (Default Closed) ── -->
            <section class="accordion-section-card" id="appointments-section">
                <div class="accordion-header-btn" :class="{ 'is-open': sections.appointments }" @click="toggleSection('appointments')">
                    <span class="accordion-chevron-icon" :class="{ 'rotate-closed': !sections.appointments }">▼</span>
                    <div class="accordion-title-wrap">
                        <span class="accordion-info-circle">i</span>
                        <span class="accordion-title-icon">📅</span>
                        <span>سجل المواعيد</span>
                    </div>
                </div>
                <div class="accordion-body-content" x-show="sections.appointments" x-transition style="display: none;">
                    @forelse($appointments as $apt)
                        <div class="appointment-timeline-box">
                            <div>
                                <div class="apt-date-time-line">
                                    {{ $apt->appointment_date?->translatedFormat('j F Y') }} — {{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}
                                </div>
                                <div class="apt-title-big">{{ $apt->type_label }}</div>
                                @if($apt->diagnosis)
                                    <div class="apt-diag-line">التشخيص: {{ $apt->diagnosis }}</div>
                                @endif
                                @if($apt->doctor_notes)
                                    <div class="apt-diag-line" style="color: var(--primary-dark); font-weight: 600; margin-top: 2px;">
                                        ملاحظات الطبيب: {{ $apt->doctor_notes }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <span class="apt-status-tag {{ $apt->status }}">
                                    {{ $apt->status_label }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <p>لا توجد مواعيد مسجلة بعد.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- ── Accordion 3: Medications & Dose Reminders (Default Closed) ── -->
            <section class="accordion-section-card" id="medications-section">
                <div class="accordion-header-btn" :class="{ 'is-open': sections.medications }" @click="toggleSection('medications')">
                    <span class="accordion-chevron-icon" :class="{ 'rotate-closed': !sections.medications }">▼</span>
                    <div class="accordion-title-wrap">
                        <span class="accordion-info-circle">i</span>
                        <span class="accordion-title-icon">💊</span>
                        <span>أدويتي وتذكيرات الجرعات</span>
                    </div>
                </div>
                <div class="accordion-body-content" x-show="sections.medications" x-transition style="display: none;">

                    <!-- Device Notifications Alert Banner -->
                    <div class="med-push-alert-banner">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 1.3rem;">🔔</span>
                            <div>
                                <div style="font-weight: 800; font-size: 0.88rem; color: #0369a1;">إشعارات تذكير الجرعات على جهازك</div>
                                <div style="font-size: 0.76rem; color: var(--text-secondary);" x-text="meds.has_push_subscription ? 'التنبيهات المجانية مفعلة على هذا المتصفح' : 'فعل التنبيهات لتصلك إشعارات في مواعيد الجرعات'"></div>
                            </div>
                        </div>
                        <div>
                            <button type="button" @click="togglePushNotifications" class="btn-push-action"
                                :class="meds.has_push_subscription ? 'active-style' : 'inactive-style'"
                                :disabled="subscribingPush">
                                <span x-text="subscribingPush ? 'جاري الضبط...' : (meds.has_push_subscription ? 'إلغاء التفعيل' : 'تفعيل التنبيهات 🔔')"></span>
                            </button>
                        </div>
                    </div>

                    <!-- WhatsApp Reminders (if available) -->
                    <template x-if="meds.whatsapp_available">
                        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="font-size: 1.2rem;">💬</span>
                                <div>
                                    <div style="font-weight: 800; font-size: 0.82rem; color: #166534;">تذكير عبر واتساب</div>
                                    <div style="font-size: 0.72rem; color: #15803d;">إرسال رسائل تذكير إلى هاتفك المسجل</div>
                                </div>
                            </div>
                            <label style="display: inline-flex; align-items: center; cursor: pointer; gap: 6px;">
                                <input type="checkbox" :checked="meds.preferences && meds.preferences.whatsapp_reminders_enabled" @change="toggleWhatsAppReminders($event.target.checked)" style="width: 16px; height: 16px; accent-color: #16a34a;">
                                <span style="font-size: 0.78rem; font-weight: 700; color: #166534;">موافقة وتفعيل</span>
                            </label>
                        </div>
                    </template>

                    <!-- Adherence Percentage Metric Bar -->
                    <template x-if="meds.adherence && meds.adherence.overall_percentage !== null">
                        <div class="adherence-metric-bar">
                            <div style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 700;">
                                <span>📊</span>
                                <span>نسبة الالتزام بالجرعات السابقة:</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <span style="font-size: 0.95rem; font-weight: 900;"
                                    :style="meds.adherence.warning ? 'color:#d97706;' : 'color:#059669;'"
                                    x-text="Math.round(meds.adherence.overall_percentage) + '%'">
                                </span>
                                <span style="font-size: 0.72rem; font-weight: 800; padding: 2px 8px; border-radius: 6px;"
                                    :style="meds.adherence.warning ? 'background:#fef3c7; color:#b45309;' : 'background:#d1fae5; color:#065f46;'"
                                    x-text="meds.adherence.warning ? 'يحتاج تحسين ⚠️' : 'ممتاز ✅'">
                                </span>
                            </div>
                        </div>
                    </template>

                    <!-- Dose List for Today and Upcoming -->
                    <div style="margin-top: 12px;">
                        <div style="font-size: 0.84rem; font-weight: 800; color: var(--text-secondary); margin-bottom: 10px;">
                            مواعيد الجرعات (اليوم والقادمة):
                        </div>

                        <template x-if="meds.doses && meds.doses.length > 0">
                            <div>
                                <template x-for="dose in meds.doses" :key="dose.id">
                                    <div class="dose-schedule-card">
                                        <div class="dose-main-header">
                                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                <span class="dose-title-text" x-text="dose.medication_schedule ? dose.medication_schedule.medication_name : 'دواء مقرر'"></span>
                                                <template x-if="dose.medication_schedule && dose.medication_schedule.dosage">
                                                    <span class="dose-frequency-pill" x-text="dose.medication_schedule.dosage"></span>
                                                </template>
                                                <span>🔗</span>
                                            </div>
                                            <div>
                                                <span style="font-size: 0.72rem; font-weight: 800; padding: 3px 8px; border-radius: 6px;"
                                                    :style="getDoseBadgeStyle(dose.status)"
                                                    x-text="getDoseStatusLabel(dose.status)">
                                                </span>
                                            </div>
                                        </div>

                                        <template x-if="dose.medication_schedule && dose.medication_schedule.instructions">
                                            <div style="font-size: 0.78rem; color: var(--primary-dark); margin-top: 2px;" x-text="'📝 ' + dose.medication_schedule.instructions"></div>
                                        </template>

                                        <div style="font-size: 0.78rem; color: var(--text-secondary); margin-top: 3px;" x-text="'⏰ الموعد: ' + formatDoseTime(dose.scheduled_at)"></div>

                                        <template x-if="dose.status === 'snoozed' && dose.snooze_until">
                                            <div style="font-size: 0.74rem; color: #7c3aed; font-weight: 700; margin-top: 2px;" x-text="'⏳ مؤجلة حتى: ' + formatDoseTime(dose.snooze_until)"></div>
                                        </template>

                                        <!-- Action Buttons -->
                                        <template x-if="dose.status === 'pending' || dose.status === 'sent' || dose.status === 'snoozed'">
                                            <div class="dose-actions-row">
                                                <button type="button" @click="confirmDose(dose.id)" class="btn-dose-ctrl taken">
                                                    ✅ تم تناولها
                                                </button>
                                                <button type="button" @click="snoozeDose(dose.id, 10)" class="btn-dose-ctrl snooze">
                                                    ⏰ تأجيل 10 دقائق
                                                </button>
                                                <button type="button" @click="openSkipModal(dose)" class="btn-dose-ctrl skip">
                                                    ❌ تخطي
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="!meds.doses || meds.doses.length === 0">
                            <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                                <p>لا توجد جرعات مجدولة حالياً.</p>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- ── Accordion 4: Prescriptions (Default Closed) ── -->
            <section class="accordion-section-card" id="prescriptions-section">
                <div class="accordion-header-btn" :class="{ 'is-open': sections.prescriptions }" @click="toggleSection('prescriptions')">
                    <span class="accordion-chevron-icon" :class="{ 'rotate-closed': !sections.prescriptions }">▼</span>
                    <div class="accordion-title-wrap">
                        <span class="accordion-title-icon">📋</span>
                        <span>الروشتات الطبية</span>
                        <span class="accordion-badge-pill">{{ $prescriptions->count() }}</span>
                    </div>
                </div>
                <div class="accordion-body-content" x-show="sections.prescriptions" x-transition style="display: none;">
                    @forelse($prescriptions as $rx)
                        <div class="visit-note-card">
                            <div class="visit-icon-box">💊</div>
                            <div class="visit-note-info">
                                <div class="visit-note-title">{{ $rx->medication_name }}</div>
                                <div style="font-size: 0.82rem; color: var(--text-secondary);">
                                    {{ $rx->dosage }} · {{ $rx->frequency }}
                                    @if($rx->duration) · {{ $rx->duration }} @endif
                                </div>
                                @if($rx->instructions)
                                    <div style="font-size: 0.78rem; color: var(--primary-dark); margin-top: 2px;">📝 {{ $rx->instructions }}</div>
                                @endif
                                <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 4px;">
                                    🗓️ {{ $rx->prescription_date?->translatedFormat('j F Y') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <p>لا توجد روشتات مسجلة.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- ── Accordion 5: Radiologies & Labs (Default Closed) ── -->
            <section class="accordion-section-card" id="radiologies-section">
                <div class="accordion-header-btn" :class="{ 'is-open': sections.radiologies }" @click="toggleSection('radiologies')">
                    <span class="accordion-chevron-icon" :class="{ 'rotate-closed': !sections.radiologies }">▼</span>
                    <div class="accordion-title-wrap">
                        <span class="accordion-title-icon">🔬</span>
                        <span>الأشعة والتحاليل</span>
                        <span class="accordion-badge-pill">{{ $radiologies->count() }}</span>
                    </div>
                </div>
                <div class="accordion-body-content" x-show="sections.radiologies" x-transition style="display: none;">
                    @forelse($radiologies as $rad)
                        <div class="visit-note-card">
                            <div class="visit-icon-box" style="background:#ede9fe; color:#7c3aed;">{{ $rad->type_icon }}</div>
                            <div class="visit-note-info">
                                <div class="visit-note-title">{{ $rad->title }}</div>
                                <div style="font-size: 0.78rem; color: var(--text-secondary); margin-bottom: 4px;">
                                    {{ $rad->type_label }} · {{ $rad->radiology_date?->translatedFormat('j F Y') }}
                                    @if($rad->uploaded_by === 'patient')
                                        <span style="background: #ede9fe; color: #6d28d9; padding: 1px 6px; border-radius: 4px; font-size: 0.7rem;">رفعه المريض</span>
                                    @endif
                                </div>
                                @if($rad->result)
                                    <div style="font-size: 0.84rem; color: var(--text-secondary); margin-bottom: 4px;">
                                        النتيجة: {{ $rad->result }}
                                    </div>
                                @endif
                                @if($rad->doctor_note)
                                    <div style="font-size: 0.84rem; color: #16a34a; font-weight: 600; margin-bottom: 6px;">
                                        ملاحظة الطبيب: {{ $rad->doctor_note }}
                                    </div>
                                @endif
                                @if($rad->files->isNotEmpty())
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 6px;">
                                        @foreach($rad->files as $file)
                                            <a href="{{ route('patient-portal.download-file', [$token, $file->id]) }}"
                                                style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: var(--card); border: 1px solid var(--border); border-radius: 6px; font-size: 0.78rem; font-weight: 700; color: var(--text); text-decoration: none;">
                                                📄 {{ $file->original_name }} ({{ $file->formatted_size }}) ⬇️
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <p>لا توجد أشعة أو تحاليل مسجلة.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- ── Accordion 6: Medical Info Badges (Default Closed) ── -->
            @php
                $medInfo = $patient->medicalInfo;
                $chronicDiseases = $patient->all_chronic_diseases;
                $allergies = $patient->all_allergies;
            @endphp

            @if(!empty($chronicDiseases) || !empty($allergies) || !empty($medInfo?->current_medications))
                <section class="accordion-section-card" id="medical-info-section">
                    <div class="accordion-header-btn" :class="{ 'is-open': sections.medical }" @click="toggleSection('medical')">
                        <span class="accordion-chevron-icon" :class="{ 'rotate-closed': !sections.medical }">▼</span>
                        <div class="accordion-title-wrap">
                            <span class="accordion-title-icon">🩺</span>
                            <span>المعلومات الطبية والحساسية</span>
                        </div>
                    </div>
                    <div class="accordion-body-content" x-show="sections.medical" x-transition style="display: none;">
                        @if(!empty($chronicDiseases))
                            <div style="font-size: 0.82rem; font-weight: 800; margin-bottom: 6px;">الأمراض المزمنة</div>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px;">
                                @foreach($chronicDiseases as $disease)
                                    <span style="background: #fef2f2; color: #b91c1c; padding: 3px 10px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;">🔴 {{ $disease }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($allergies))
                            <div style="font-size: 0.82rem; font-weight: 800; margin-bottom: 6px;">الحساسيات</div>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px;">
                                @foreach($allergies as $allergy)
                                    <span style="background: #fffbeb; color: #b45309; padding: 3px 10px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;">⚠️ {{ $allergy }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($medInfo?->current_medications))
                            <div style="font-size: 0.82rem; font-weight: 800; margin-bottom: 6px;">الأدوية الحالية المستمرة</div>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                @foreach($medInfo->current_medications as $med)
                                    <span style="background: #e0f2fe; color: #0284c7; padding: 3px 10px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;">💊 {{ $med }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            <!-- ── Accordion 7: Upload Medical Files (Default Closed) ── -->
            <section class="accordion-section-card" id="upload-section">
                <div class="accordion-header-btn" :class="{ 'is-open': sections.upload }" @click="toggleSection('upload')">
                    <span class="accordion-chevron-icon" :class="{ 'rotate-closed': !sections.upload }">▼</span>
                    <div class="accordion-title-wrap">
                        <span class="accordion-title-icon">📤</span>
                        <span>ارفع تقرير / أشعة / تحليل</span>
                    </div>
                </div>
                <div class="accordion-body-content" x-show="sections.upload" x-transition style="display: none;">
                    <div x-show="!uploadForm" style="border: 2px dashed var(--border); border-radius: 12px; padding: 26px 20px; text-align: center; cursor: pointer; background: var(--card-subtle);"
                        @click="uploadForm = true"
                        @dragover.prevent="$el.style.borderColor = 'var(--primary)'"
                        @dragleave.prevent="$el.style.borderColor = 'var(--border)'"
                        @drop.prevent="handleDrop($event)">
                        <div style="font-size: 2.2rem; margin-bottom: 6px;">📁</div>
                        <div style="font-weight: 800; font-size: 0.95rem; color: var(--text);">اضغط هنا أو اسحب الملفات لرفعها مباشرة</div>
                        <div style="font-size: 0.76rem; color: var(--text-secondary); margin-top: 4px;">حد أقصى: 5 صور أو ملف PDF واحد (حتى 10 MB)</div>
                    </div>

                    <form x-show="uploadForm" @submit.prevent="submitUpload" style="margin-top: 14px;">
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; margin-bottom: 4px;">نوع الملف *</label>
                            <select x-model="uploadData.type" class="form-ctrl-input" required>
                                <option value="">اختر النوع</option>
                                <option value="xray">أشعة عادية (X-Ray)</option>
                                <option value="ct_scan">أشعة مقطعية (CT)</option>
                                <option value="mri">رنين مغناطيسي (MRI)</option>
                                <option value="ultrasound">موجات صوتية (سونار)</option>
                                <option value="lab_test">تحليل مخبري</option>
                                <option value="other">أخرى</option>
                            </select>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; margin-bottom: 4px;">عنوان / وصف الملف *</label>
                            <input type="text" x-model="uploadData.title" class="form-ctrl-input" placeholder="مثال: تحليل دم شامل أو سونار البطن" required>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; margin-bottom: 4px;">ملاحظات إضافية (اختياري)</label>
                            <textarea x-model="uploadData.notes" class="form-ctrl-input" placeholder="أي تفاصيل ترغب في إضافتها للطبيب..." style="min-height: 70px; resize: vertical;"></textarea>
                        </div>
                        <div style="margin-bottom: 14px;">
                            <label style="display: block; font-size: 0.82rem; font-weight: 800; margin-bottom: 4px;">الملفات المرفقة *</label>
                            <input type="file" @change="handleFileSelect($event)" multiple accept="image/jpeg,image/png,image/gif,image/webp,.pdf" class="form-ctrl-input" required>
                            <p x-show="uploadFiles" x-text="fileSelectionSummary" style="font-size: 0.78rem; color: var(--text-secondary); margin-top: 4px;"></p>
                        </div>

                        <div x-show="uploadAlert" style="padding: 10px 14px; border-radius: 8px; font-size: 0.82rem; margin-bottom: 12px;"
                            :style="uploadAlertType === 'success' ? 'background:#ecfdf5; color:#047857; border:1px solid #a7f3d0;' : 'background:#fef2f2; color:#b91c1c; border:1px solid #fca5a5;'"
                            x-text="uploadAlert">
                        </div>

                        <div x-show="uploading" style="height: 5px; background: var(--border); border-radius: 4px; overflow: hidden; margin-bottom: 12px;">
                            <div style="height: 100%; background: var(--primary); transition: width 0.3s;" :style="'width:' + uploadProgress + '%'"></div>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-push-action inactive-style" style="flex: 1; padding: 10px; justify-content: center; font-size: 0.9rem;" :disabled="uploading">
                                <span x-show="!uploading">📤 رفع الملف للعيادة</span>
                                <span x-show="uploading">جاري الرفع...</span>
                            </button>
                            <button type="button" class="btn-push-action active-style" style="padding: 10px 18px;" @click="uploadForm = false">إلغاء</button>
                        </div>
                    </form>
                </div>
            </section>

        </main>

    </div>

    <!-- ── Skip Dose Modal Dialog ── -->
    <div class="modal-screen-backdrop" x-show="skipModalOpen" x-transition style="display: none;">
        <div class="modal-popup-panel" @click.outside="skipModalOpen = false">
            <div style="font-weight: 900; font-size: 1.05rem; margin-bottom: 8px;">تخطي الجرعة الدوائية</div>
            <p style="font-size: 0.84rem; color: var(--text-secondary); margin-bottom: 14px;">
                هل أنت متأكد من رغبتك في تخطي هذه الجرعة؟ يمكنك كتابة السبب لمساعدة طبيبك في المتابعة.
            </p>
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 800; margin-bottom: 4px;">سبب التخطي (اختياري)</label>
                <input type="text" class="form-ctrl-input" x-model="skipReason" placeholder="مثال: أشعر بتحسن، أعراض جانبية...">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                <button type="button" @click="skipModalOpen = false" class="btn-dose-ctrl snooze">إلغاء</button>
                <button type="button" @click="submitSkipDose" class="btn-dose-ctrl skip">تأكيد التخطي</button>
            </div>
        </div>
    </div>

    <!-- ── Settings Modal Dialog ── -->
    <div class="modal-screen-backdrop" x-show="openSettingsModal" x-transition style="display: none;">
        <div class="modal-popup-panel" @click.outside="openSettingsModal = false">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                <div style="font-weight: 900; font-size: 1.1rem;">⚙️ إعدادات البوابة والتنبيهات</div>
                <button type="button" @click="openSettingsModal = false" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-secondary);">✕</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <!-- Dark Mode -->
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px; background: var(--card-subtle); border-radius: 10px;">
                    <div>
                        <div style="font-weight: 800; font-size: 0.88rem;">المظهر الليلي (Dark Mode)</div>
                        <div style="font-size: 0.76rem; color: var(--text-secondary);">تفعيل أو تعطيل الوضع المظلم</div>
                    </div>
                    <button type="button" @click="toggleTheme()" class="btn-push-action" :class="darkMode ? 'inactive-style' : 'active-style'">
                        <span x-text="darkMode ? 'مفعل 🌙' : 'معطل ☀️'"></span>
                    </button>
                </div>

                <!-- Push Notifications -->
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px; background: var(--card-subtle); border-radius: 10px;">
                    <div>
                        <div style="font-weight: 800; font-size: 0.88rem;">إشعارات المتصفح للجرعات</div>
                        <div style="font-size: 0.76rem; color: var(--text-secondary);" x-text="meds.has_push_subscription ? 'الإشعارات مفعلة' : 'الإشعارات معطلة'"></div>
                    </div>
                    <button type="button" @click="togglePushNotifications" class="btn-push-action" :class="meds.has_push_subscription ? 'active-style' : 'inactive-style'">
                        <span x-text="meds.has_push_subscription ? 'إلغاء' : 'تفعيل'"></span>
                    </button>
                </div>

                <!-- Clinic Details -->
                <div style="padding: 10px; background: var(--card-subtle); border-radius: 10px; font-size: 0.82rem; color: var(--text-secondary);">
                    <div>🏥 العيادة: {{ $doctor->clinic_name ?? 'العيادة' }}</div>
                    <div>👨‍⚕️ الطبيب المعالج: د. {{ $doctor->name }}</div>
                </div>
            </div>

            <div style="margin-top: 18px; text-align: left;">
                <button type="button" @click="openSettingsModal = false" class="btn-push-action inactive-style" style="width: 100%; justify-content: center; padding: 10px;">إغلاق</button>
            </div>
        </div>
    </div>

    <!-- ── Floating AI Clinic Assistant (Bottom-Left) ── -->
    <div id="chat-widget" class="chat-floating-wrap">

        <!-- FAB Button -->
        <button class="chat-floating-button" @click="chatOpen = !chatOpen; if(chatOpen) $nextTick(() => scrollToBottom())" :class="{ active: chatOpen }" title="فريق متابعة العيادة والمساعد الذكي" aria-label="Open Chat">
            <span x-show="!chatOpen" style="display: flex; align-items: center; justify-content: center;">
                <span class="animated-speech-bubble">
                    <svg class="speech-bubble-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 28px; height: 28px;">
                        <path d="M19.5 12C19.5 7.85786 16.1421 4.5 12 4.5C7.85786 4.5 4.5 7.85786 4.5 12C4.5 13.8058 5.13847 15.464 6.20815 16.7648C6.39865 16.9965 6.44498 17.3168 6.32688 17.5921L5.27599 20.0441C5.10931 20.433 5.48835 20.812 5.87728 20.6454L8.32924 19.5945C8.60454 19.4764 8.92489 19.5227 9.15655 19.7132C10.0213 20.4239 11.0028 20.5 12 20.5C16.1421 20.5 19.5 17.1421 19.5 12Z" fill="#ffffff"/>
                        <circle class="bubble-anim-dot dot-1" cx="8.5" cy="12" r="1.4" fill="#2563eb"/>
                        <circle class="bubble-anim-dot dot-2" cx="12" cy="12" r="1.4" fill="#2563eb"/>
                        <circle class="bubble-anim-dot dot-3" cx="15.5" cy="12" r="1.4" fill="#2563eb"/>
                    </svg>
                </span>
            </span>
            <span x-show="chatOpen" style="display: flex; align-items: center; justify-content: center;">
                <svg style="width: 22px; height: 22px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </span>
        </button>

        <!-- Popup Window -->
        <div class="chat-popup-window" x-show="chatOpen" x-transition style="display: none;">
            <div class="chat-popup-header">
                <div class="chat-header-info">
                    <div class="chat-header-avatar">
                        <span class="animated-speech-bubble">
                            <svg class="speech-bubble-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 22px; height: 22px;">
                                <path d="M19.5 12C19.5 7.85786 16.1421 4.5 12 4.5C7.85786 4.5 4.5 7.85786 4.5 12C4.5 13.8058 5.13847 15.464 6.20815 16.7648C6.39865 16.9965 6.44498 17.3168 6.32688 17.5921L5.27599 20.0441C5.10931 20.433 5.48835 20.812 5.87728 20.6454L8.32924 19.5945C8.60454 19.4764 8.92489 19.5227 9.15655 19.7132C10.0213 20.4239 11.0028 20.5 12 20.5C16.1421 20.5 19.5 17.1421 19.5 12Z" fill="#ffffff"/>
                                <circle class="bubble-anim-dot dot-1" cx="8.5" cy="12" r="1.4" fill="#0284c7"/>
                                <circle class="bubble-anim-dot dot-2" cx="12" cy="12" r="1.4" fill="#0284c7"/>
                                <circle class="bubble-anim-dot dot-3" cx="15.5" cy="12" r="1.4" fill="#0284c7"/>
                            </svg>
                        </span>
                        <span class="chat-online-badge-dot" title="متصل"></span>
                    </div>
                    <div class="chat-header-text">
                        <div class="chat-header-main-title">فريق متابعة العيادة</div>
                        <div class="chat-header-sub-title">
                            <span class="chat-status-pulse"></span>
                            المساعد الطبي الذكي • متصل الآن
                        </div>
                    </div>
                </div>
                <button type="button" class="chat-close-icon-btn" @click="chatOpen = false" title="إغلاق النافذة" aria-label="Close Chat">
                    <svg style="width: 17px; height: 17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <template x-if="chatEscalated">
                <div style="background: rgba(245, 158, 11, 0.12); color: #d97706; border-bottom: 1px solid rgba(245, 158, 11, 0.25); padding: 9px 14px; font-size: 0.78rem; font-weight: 700; text-align: center; display: flex; align-items: center; justify-content: center; gap: 6px;">
                    <span>⚠️ تم تحويل استفسارك للدكتور — سيتواصل معاك قريب</span>
                </div>
            </template>

            <div class="chat-messages-container" x-ref="chatMessages">
                <template x-if="chatMessages.length === 0 && !chatLoading">
                    <div class="chat-bubble-item assistant" style="align-self: center; text-align: center; max-width: 92%; border-radius: 16px; margin: auto 0;">
                        <div style="font-size: 1.8rem; margin-bottom: 6px;">👋</div>
                        <div style="font-weight: 800; margin-bottom: 4px; color: var(--primary-dark);">أهلاً بك يا {{ $patient->name }}!</div>
                        <div style="font-size: 0.82rem; color: var(--text-secondary); line-height: 1.5;">
                            من هنا تقدر تسأل وتستفسر عن أدويتك ومواعيدك ومتابعتك الطبية مباشرة مع العيادة.
                        </div>
                    </div>
                </template>

                <template x-for="(msg, i) in chatMessages" :key="i">
                    <div class="chat-bubble-item" :class="msg.role">
                        <template x-if="msg.role === 'doctor'">
                            <div class="chat-sender-label doctor-label">
                                <span>👨‍⚕️ د. {{ $doctor->name }}</span>
                                <span class="badge-role">طبيب العيادة</span>
                            </div>
                        </template>
                        <template x-if="msg.role === 'assistant'">
                            <div class="chat-sender-label assistant-label">
                                <span>🤖 المساعد الطبي</span>
                            </div>
                        </template>
                        <div class="chat-bubble-text" x-html="linkify(msg.content)"></div>
                    </div>
                </template>

                <template x-if="chatSending">
                    <div class="chat-bubble-item assistant typing-bubble">
                        <span class="typing-dot"></span>
                        <span class="typing-dot"></span>
                        <span class="typing-dot"></span>
                    </div>
                </template>
            </div>

            <template x-if="chatClosed">
                <div style="padding: 14px; text-align: center; color: var(--text-secondary); font-size: 0.82rem; border-top: 1px solid var(--border); background: var(--card-subtle);">
                    فترة المتابعة انتهت. لو محتاج مساعدة، يرجى التواصل مع العيادة. 🏥
                </div>
            </template>

            <template x-if="!chatClosed">
                <div class="chat-input-bar-wrap">
                    <input class="chat-input-styled" x-model="newChatMessage" @keydown.enter="sendChatMessage"
                        placeholder="اكتب استفسارك الطبي هنا..." :disabled="chatSending">
                    <button class="chat-send-icon-btn" @click="sendChatMessage" :disabled="chatSending || !newChatMessage.trim()" title="إرسال" aria-label="Send">
                        <svg style="width: 17px; height: 17px; transform: rotate(-90deg);" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                        </svg>
                    </button>
                </div>
            </template>
        </div>

    </div>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        function portalApp() {
            return {
                darkMode: localStorage.getItem('portal_theme') === 'dark',
                activeNav: 'home',
                openSettingsModal: false,
                mobileSidebarOpen: false,
                chatOpen: false,
                chatMessages: [],
                newChatMessage: '',
                chatSending: false,
                chatLoading: true,
                chatEscalated: false,
                chatClosed: @json($chatClosed ?? false),
                directivesHash: null,
                // All accordions default to CLOSED as requested by user
                sections: {
                    medications: false,
                    medical: false,
                    doctorDirections: false,
                    appointments: false,
                    prescriptions: false,
                    radiologies: false,
                    upload: false,
                },
                meds: {
                    schedules: [],
                    doses: [],
                    preferences: {},
                    has_push_subscription: false,
                    adherence: { overall_percentage: null },
                    vapid_public_key: document.querySelector('meta[name="vapid-public-key"]')?.content || '',
                    whatsapp_available: false
                },
                subscribingPush: false,
                skipModalOpen: false,
                selectedDoseForSkip: null,
                skipReason: '',
                uploadForm: false,
                uploading: false,
                uploadProgress: 0,
                uploadAlert: '',
                uploadAlertType: '',
                uploadData: { type: '', title: '', notes: '' },
                uploadFiles: null,
                fileSelectionSummary: '',

                init() {
                    if (this.darkMode) {
                        document.body.classList.add('dark-mode');
                    }
                    this.loadMedications();
                    this.loadChatHistory();

                    setInterval(() => {
                        this.pollChatHistory();
                    }, 5000);
                },

                toggleTheme() {
                    this.darkMode = !this.darkMode;
                    if (this.darkMode) {
                        document.body.classList.add('dark-mode');
                        localStorage.setItem('portal_theme', 'dark');
                    } else {
                        document.body.classList.remove('dark-mode');
                        localStorage.setItem('portal_theme', 'light');
                    }
                },

                toggleSection(name, sectionId = null) {
                    this.sections[name] = !this.sections[name];
                    if (this.sections[name] && sectionId) {
                        this.$nextTick(() => {
                            const el = document.getElementById(sectionId);
                            if (el) {
                                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        });
                    }
                },

                toggleChatWithBookingPrompt() {
                    this.chatOpen = true;
                    this.$nextTick(() => this.scrollToBottom());
                },

                async loadMedications() {
                    try {
                        const res = await fetch('{{ route("patient-portal.medications.index", $token) }}');
                        if (res.ok) {
                            const data = await res.json();
                            this.meds = data;
                        }
                    } catch (e) {
                        console.error('Failed loading medications:', e);
                    }
                },

                async loadChatHistory() {
                    try {
                        const res = await fetch('{{ route("patient-portal.chat.history", $token) }}?_t=' + Date.now());
                        const data = await res.json();
                        this.chatMessages = data.messages || [];
                        this.chatEscalated = data.escalated || false;
                        this.directivesHash = data.directives_hash || '';
                        this.chatClosed = data.chat_closed || false;
                    } catch (e) {
                        console.error('Failed to load chat history', e);
                    }
                    this.chatLoading = false;
                },

                async pollChatHistory() {
                    if (this.chatSending) return;

                    try {
                        const res = await fetch('{{ route("patient-portal.chat.history", $token) }}?_t=' + Date.now());
                        if (!res.ok) return;

                        const data = await res.json();
                        const newMessages = data.messages || [];
                        const newDirectivesHash = data.directives_hash || '';

                        if (this.directivesHash !== null && newDirectivesHash !== this.directivesHash) {
                            location.reload();
                            return;
                        }
                        this.directivesHash = newDirectivesHash;

                        if (newMessages.length > this.chatMessages.length) {
                            const currentDoctorMsgs = this.chatMessages.filter(m => m.role === 'doctor').length;
                            const newDoctorMsgs = newMessages.filter(m => m.role === 'doctor').length;

                            this.chatMessages = newMessages;
                            this.chatEscalated = data.escalated || false;
                            this.chatClosed = data.chat_closed || false;
                            this.scrollToBottom();

                            if (newDoctorMsgs > currentDoctorMsgs) {
                                setTimeout(() => {
                                    location.reload();
                                }, 2000);
                            }
                        } else {
                            this.chatEscalated = data.escalated || false;
                            this.chatClosed = data.chat_closed || false;
                        }
                    } catch (e) {
                        console.error('Failed to poll chat history', e);
                    }
                },

                async sendChatMessage() {
                    const msg = this.newChatMessage.trim();
                    if (!msg || this.chatSending) return;

                    this.chatMessages.push({ role: 'user', content: msg, timestamp: new Date().toISOString() });
                    this.newChatMessage = '';
                    this.chatSending = true;
                    this.scrollToBottom();

                    try {
                        const res = await fetch('{{ route("patient-portal.chat.send", $token) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ message: msg }),
                        });

                        const data = await res.json();

                        if (data.reply) {
                            this.chatMessages.push({ role: 'assistant', content: data.reply, timestamp: new Date().toISOString() });
                        }
                        if (data.escalated) {
                            this.chatEscalated = true;
                        }
                        if (data.chat_closed) {
                            this.chatClosed = true;
                        }
                    } catch (e) {
                        this.chatMessages.push({
                            role: 'system',
                            content: 'حصل مشكلة في الاتصال. حاول تاني.',
                            timestamp: new Date().toISOString()
                        });
                    }

                    this.chatSending = false;
                    this.scrollToBottom();
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        const container = this.$refs.chatMessages;
                        if (container) container.scrollTop = container.scrollHeight;
                    });
                },

                linkify(text) {
                    if (!text) return '';
                    const escaped = text
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                    return escaped.replace(
                        /(https?:\/\/[^\s<>"']+)/gi,
                        '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>'
                    );
                },

                formatDoseTime(dateStr) {
                    if (!dateStr) return '';
                    try {
                        const d = new Date(dateStr);
                        return d.toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' }) + ' (' + d.toLocaleDateString('ar-EG', { month: 'short', day: 'numeric' }) + ')';
                    } catch (e) {
                        return dateStr;
                    }
                },

                getDoseStatusLabel(status) {
                    const labels = {
                        'pending': 'في الانتظار ⏳',
                        'sent': 'تم إرسال التنبيه 🔔',
                        'taken': 'تم التناول ✅',
                        'snoozed': 'مؤجلة ⏰',
                        'skipped': 'تم التخطي ⏭️'
                    };
                    return labels[status] || status;
                },

                getDoseBadgeStyle(status) {
                    const styles = {
                        'pending': 'background:#fffbeb; color:#b45309; border:1px solid #fde68a;',
                        'sent': 'background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd;',
                        'taken': 'background:#ecfdf5; color:#047857; border:1px solid #a7f3d0;',
                        'snoozed': 'background:#f5f3ff; color:#6d28d9; border:1px solid #ddd6fe;',
                        'skipped': 'background:#fff1f2; color:#be123c; border:1px solid #fecdd3;'
                    };
                    return styles[status] || 'background:#f1f5f9; color:#475569;';
                },

                async confirmDose(doseId) {
                    try {
                        const res = await fetch('{{ route("patient-portal.medications.dose.confirm", $token) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ dose_id: doseId })
                        });
                        const data = await res.json();
                        if (data.success) {
                            await this.loadMedications();
                        }
                    } catch (e) {
                        alert('حدث خطأ في الاتصال، حاول مرة أخرى.');
                    }
                },

                async snoozeDose(doseId, minutes = 10) {
                    try {
                        const res = await fetch('{{ route("patient-portal.medications.dose.snooze", $token) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ dose_id: doseId, minutes: minutes })
                        });
                        const data = await res.json();
                        if (data.success) {
                            await this.loadMedications();
                        }
                    } catch (e) {
                        alert('حدث خطأ في الاتصال، حاول مرة أخرى.');
                    }
                },

                openSkipModal(dose) {
                    this.selectedDoseForSkip = dose;
                    this.skipReason = '';
                    this.skipModalOpen = true;
                },

                async submitSkipDose() {
                    if (!this.selectedDoseForSkip) return;
                    try {
                        const res = await fetch('{{ route("patient-portal.medications.dose.skip", $token) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                dose_id: this.selectedDoseForSkip.id,
                                reason: this.skipReason
                            })
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.skipModalOpen = false;
                            this.selectedDoseForSkip = null;
                            await this.loadMedications();
                        }
                    } catch (e) {
                        alert('حدث خطأ في الاتصال.');
                    }
                },

                async togglePushNotifications() {
                    if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                        alert('متصفحك لا يدعم إشعارات الويب Push Notifications.');
                        return;
                    }

                    if (this.meds.has_push_subscription) {
                        // Unsubscribe
                        this.subscribingPush = true;
                        try {
                            const reg = await navigator.serviceWorker.getRegistration('/sw-medication.js');
                            if (reg) {
                                const sub = await reg.pushManager.getSubscription();
                                if (sub) {
                                    await fetch('{{ route("patient-portal.push.unsubscribe", $token) }}', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                        },
                                        body: JSON.stringify({ endpoint: sub.endpoint })
                                    });
                                    await sub.unsubscribe();
                                }
                            }
                            this.meds.has_push_subscription = false;
                        } catch (e) {
                            console.error('Error unsubscribing:', e);
                        }
                        this.subscribingPush = false;
                        return;
                    }

                    // Subscribe
                    this.subscribingPush = true;
                    try {
                        const permission = await Notification.requestPermission();
                        if (permission !== 'granted') {
                            alert('تم رفض إذن الإشعارات من المتصفح.');
                            this.subscribingPush = false;
                            return;
                        }

                        const reg = await navigator.serviceWorker.register('/sw-medication.js');
                        await navigator.serviceWorker.ready;

                        const vapidKey = this.meds.vapid_public_key || document.querySelector('meta[name="vapid-public-key"]')?.content;
                        if (!vapidKey) {
                            alert('مفاتيح VAPID غير مهيأة على الخادم.');
                            this.subscribingPush = false;
                            return;
                        }

                        const sub = await reg.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: this.urlBase64ToUint8Array(vapidKey)
                        });

                        const subJson = sub.toJSON();
                        const res = await fetch('{{ route("patient-portal.push.subscribe", $token) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                endpoint: sub.endpoint,
                                public_key: subJson.keys?.p256dh || '',
                                auth_token: subJson.keys?.auth || '',
                                content_encoding: 'aes128gcm'
                            })
                        });

                        if (res.ok) {
                            this.meds.has_push_subscription = true;
                        }
                    } catch (e) {
                        console.error('Push subscribe error:', e);
                        alert('تعذر تفعيل الإشعارات: ' + e.message);
                    }
                    this.subscribingPush = false;
                },

                urlBase64ToUint8Array(base64String) {
                    const padding = '='.repeat((4 - base64String.length % 4) % 4);
                    const base64 = (base64String + padding)
                        .replace(/\-/g, '+')
                        .replace(/_/g, '/');
                    const rawData = window.atob(base64);
                    const outputArray = new Uint8Array(rawData.length);
                    for (let i = 0; i < rawData.length; ++i) {
                        outputArray[i] = rawData.charCodeAt(i);
                    }
                    return outputArray;
                },

                async toggleWhatsAppReminders(checked) {
                    try {
                        const res = await fetch('{{ route("patient-portal.notification-preferences.update", $token) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ whatsapp_reminders_enabled: checked })
                        });
                        const data = await res.json();
                        if (data.success && this.meds.preferences) {
                            this.meds.preferences.whatsapp_reminders_enabled = checked;
                        }
                    } catch (e) {
                        console.error('Failed toggling WhatsApp:', e);
                    }
                },

                validateFiles(files) {
                    if (!files || files.length === 0) return false;

                    const fileList = Array.from(files);
                    const pdfFiles = fileList.filter(f => f.name.toLowerCase().endsWith('.pdf'));
                    const imageFiles = fileList.filter(f => !f.name.toLowerCase().endsWith('.pdf'));

                    if (pdfFiles.length > 0 && imageFiles.length > 0) {
                        this.uploadAlert = 'لا يمكن رفع صور و PDF معاً. ارفع إما صور (حتى 5) أو ملف PDF واحد فقط.';
                        this.uploadAlertType = 'error';
                        return false;
                    }

                    if (pdfFiles.length > 1) {
                        this.uploadAlert = 'يمكنك رفع ملف PDF واحد فقط.';
                        this.uploadAlertType = 'error';
                        return false;
                    }

                    if (imageFiles.length > 5) {
                        this.uploadAlert = 'الحد الأقصى للصور هو 5 صور.';
                        this.uploadAlertType = 'error';
                        return false;
                    }

                    this.uploadAlert = '';

                    if (pdfFiles.length === 1) {
                        this.fileSelectionSummary = '📄 ملف PDF واحد';
                    } else {
                        this.fileSelectionSummary = `🖼️ ${imageFiles.length} ${imageFiles.length === 1 ? 'صورة' : 'صور'} (الحد الأقصى 5)`;
                    }

                    return true;
                },

                handleFileSelect(e) {
                    const files = e.target.files;
                    if (this.validateFiles(files)) {
                        this.uploadFiles = files;
                    } else {
                        e.target.value = '';
                        this.uploadFiles = null;
                        this.fileSelectionSummary = '';
                    }
                },

                handleDrop(e) {
                    this.uploadForm = true;
                    const files = e.dataTransfer.files;
                    if (this.validateFiles(files)) {
                        this.uploadFiles = files;
                    } else {
                        this.uploadFiles = null;
                        this.fileSelectionSummary = '';
                    }
                },

                async submitUpload() {
                    if (!this.uploadFiles || !this.uploadData.type || !this.uploadData.title) {
                        this.uploadAlert = 'يرجى ملء جميع الحقول المطلوبة';
                        this.uploadAlertType = 'error';
                        return;
                    }

                    this.uploading = true;
                    this.uploadProgress = 0;
                    this.uploadAlert = '';

                    const formData = new FormData();
                    formData.append('type', this.uploadData.type);
                    formData.append('title', this.uploadData.title);
                    formData.append('notes', this.uploadData.notes || '');
                    for (let f of this.uploadFiles) {
                        formData.append('files[]', f);
                    }

                    try {
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', '{{ route("patient-portal.upload", $token) }}');
                        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);

                        xhr.upload.onprogress = (e) => {
                            if (e.lengthComputable) {
                                this.uploadProgress = Math.round((e.loaded / e.total) * 100);
                            }
                        };

                        xhr.onload = () => {
                            this.uploading = false;
                            const res = JSON.parse(xhr.responseText);
                            if (xhr.status >= 200 && xhr.status < 300) {
                                this.uploadAlert = res.message || 'تم الرفع بنجاح!';
                                this.uploadAlertType = 'success';
                                this.uploadData = { type: '', title: '', notes: '' };
                                this.uploadFiles = null;
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                this.uploadAlert = res.message || 'حدث خطأ أثناء الرفع.';
                                this.uploadAlertType = 'error';
                            }
                        };

                        xhr.onerror = () => {
                            this.uploading = false;
                            this.uploadAlert = 'فشل الاتصال. حاول مرة أخرى.';
                            this.uploadAlertType = 'error';
                        };

                        xhr.send(formData);
                    } catch (e) {
                        this.uploading = false;
                        this.uploadAlert = 'حدث خطأ غير متوقع.';
                        this.uploadAlertType = 'error';
                    }
                }
            };
        }
    </script>
</body>

</html>