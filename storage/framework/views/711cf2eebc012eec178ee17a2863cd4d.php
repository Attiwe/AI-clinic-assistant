<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>الملف الطبي — <?php echo e($patient->name); ?> | <?php echo e($doctor->clinic_name); ?></title>
    <meta name="description" content="الملف الطبي الرقمي للمريض <?php echo e($patient->name); ?>">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="vapid-public-key" content="<?php echo e(config('medication.vapid.public_key')); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap"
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
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --primary-light: #e0f2fe;
            --accent: #8b5cf6;
            --accent-light: #ede9fe;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg: #f0f4f8;
            --card: #ffffff;
            --text: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --radius: 16px;
            --radius-sm: 10px;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 4px 12px rgba(0, 0, 0, 0.04);
            --shadow-lg: 0 4px 20px rgba(0, 0, 0, 0.08), 0 8px 32px rgba(0, 0, 0, 0.04);
            --font: 'IBM Plex Sans Arabic', 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            line-height: 1.7;
            min-height: 100vh;
        }

        /* ── Header ── */
        .portal-header {
            background: linear-gradient(135deg, #0ea5e9 0%, #8b5cf6 100%);
            color: white;
            padding: 24px 20px;
            position: relative;
            overflow: hidden;
        }

        .portal-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .header-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .clinic-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 12px;
        }

        .patient-name {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .patient-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .meta-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(255, 255, 255, 0.12);
            padding: 3px 10px;
            border-radius: 12px;
        }

        /* ── Container ── */
        .portal-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 16px;
            padding-bottom: 100px;
        }

        /* ── Cards ── */
        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 16px;
            overflow: hidden;
            transition: box-shadow 0.2s;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            user-select: none;
        }

        .card-header h2 {
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header .badge-count {
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 2px 10px;
            border-radius: 12px;
        }

        .card-header .chevron {
            transition: transform 0.3s;
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .card-header.collapsed .chevron {
            transform: rotate(-90deg);
        }

        .card-body {
            padding: 16px 20px;
        }

        .card-body.collapsed {
            display: none;
        }

        /* ── Medical Badges ── */
        .badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge-danger {
            background: #fef2f2;
            color: #b91c1c;
        }

        .badge-warning {
            background: #fffbeb;
            color: #b45309;
        }

        .badge-info {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .badge-purple {
            background: var(--accent-light);
            color: #6d28d9;
        }

        .badge-success {
            background: #ecfdf5;
            color: #047857;
        }

        /* ── Medical Info Section ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 480px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        .info-item {
            padding: 10px 14px;
            background: #f8fafc;
            border-radius: var(--radius-sm);
        }

        .info-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            font-weight: 500;
            margin-bottom: 2px;
        }

        .info-value {
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* ── Timeline ── */
        .timeline-item {
            display: flex;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .timeline-item:last-child {
            border-bottom: none;
        }

        .timeline-dot {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .timeline-dot.completed {
            background: #ecfdf5;
        }

        .timeline-dot.scheduled {
            background: var(--primary-light);
        }

        .timeline-dot.cancelled {
            background: #fef2f2;
        }

        .timeline-dot.missed {
            background: #fffbeb;
        }

        .timeline-content {
            flex: 1;
            min-width: 0;
        }

        .timeline-date {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-bottom: 2px;
        }

        .timeline-title {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .timeline-desc {
            font-size: 0.82rem;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .status-pill {
            display: inline-block;
            padding: 1px 8px;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .status-completed {
            background: #ecfdf5;
            color: #047857;
        }

        .status-scheduled {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .status-cancelled {
            background: #fef2f2;
            color: #b91c1c;
        }

        .status-missed {
            background: #fffbeb;
            color: #b45309;
        }

        /* ── Prescription Card ── */
        .rx-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 14px;
            background: #f8fafc;
            border-radius: var(--radius-sm);
            margin-bottom: 8px;
        }

        .rx-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary-light), #dbeafe);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .rx-name {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .rx-detail {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        /* ── Radiology Gallery ── */
        .radiology-item {
            padding: 14px;
            background: #f8fafc;
            border-radius: var(--radius-sm);
            margin-bottom: 10px;
        }

        .radiology-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .radiology-type-icon {
            font-size: 1.3rem;
        }

        .radiology-files {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .radiology-file-thumb {
            width: 64px;
            height: 64px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid white;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        .file-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            background: white;
            border-radius: 8px;
            font-size: 0.75rem;
            color: var(--text-secondary);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        .uploaded-by-patient {
            border-right: 3px solid var(--accent);
        }

        /* ── Upload Area ── */
        .upload-area {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #fafbfd;
        }

        .upload-area:hover,
        .upload-area.drag-over {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .upload-area .icon {
            font-size: 2.5rem;
            margin-bottom: 8px;
        }

        .upload-area p {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        .upload-form {
            margin-top: 16px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 4px;
            color: var(--text);
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: var(--font);
            font-size: 0.9rem;
            transition: border-color 0.2s;
            background: white;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 60px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-family: var(--font);
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-full {
            width: 100%;
        }

        /* ── Chat Widget ── */
        .chat-fab {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            border: none;
            cursor: pointer;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(14, 165, 233, 0.4);
            z-index: 1000;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .chat-fab:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 20px rgba(14, 165, 233, 0.5);
        }

        .chat-fab.active {
            background: #64748b;
        }

        .chat-panel {
            position: fixed;
            bottom: 86px;
            left: 20px;
            width: min(380px, calc(100vw - 40px));
            max-height: 500px;
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.15);
            z-index: 999;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.8);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.22, 0.68, 0, 1.1);
            transform-origin: bottom left;
        }

        .chat-panel.open {
            transform: scale(1);
            opacity: 1;
            pointer-events: auto;
        }

        .chat-header-bar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            padding: 14px 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-height: 200px;
            max-height: 320px;
        }

        .chat-msg {
            max-width: 85%;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 0.85rem;
            line-height: 1.6;
            animation: msgIn 0.3s ease;
        }

        @keyframes msgIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chat-msg.user {
            align-self: flex-end;
            background: var(--primary);
            color: white;
            border-bottom-left: 4px;
        }

        .chat-msg.assistant {
            align-self: flex-start;
            background: #f1f5f9;
            color: var(--text);
        }

        .chat-msg.doctor {
            align-self: flex-start;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            color: var(--text);
            border: 1px solid #86efac;
        }

        .chat-msg.system {
            align-self: center;
            background: #fffbeb;
            color: #92400e;
            font-size: 0.8rem;
            text-align: center;
            max-width: 95%;
        }

        .chat-msg a {
            color: inherit;
            text-decoration: underline;
            font-weight: 600;
            word-break: break-all;
        }

        .chat-msg a:hover {
            opacity: 0.85;
        }

        .chat-input-area {
            display: flex;
            gap: 8px;
            padding: 12px;
            border-top: 1px solid var(--border);
            background: #fafbfd;
        }

        .chat-input {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 20px;
            font-family: var(--font);
            font-size: 0.85rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .chat-input:focus {
            border-color: var(--primary);
        }

        .chat-send {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .chat-send:hover {
            background: var(--primary-dark);
        }

        .chat-send:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .chat-disabled-msg {
            padding: 16px;
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        .escalation-banner {
            background: #fef3c7;
            color: #92400e;
            padding: 10px 14px;
            font-size: 0.8rem;
            text-align: center;
            font-weight: 500;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 8px 14px;
            align-self: flex-start;
        }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: #94a3b8;
            border-radius: 50%;
            animation: typing 1.2s infinite;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {

            0%,
            60%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-6px);
            }
        }

        /* ── Upload Progress ── */
        .upload-progress {
            height: 4px;
            background: var(--border);
            border-radius: 2px;
            overflow: hidden;
            margin-top: 8px;
        }

        .upload-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.3s;
            border-radius: 2px;
        }

        /* ── Empty State ── */
        .empty-state {
            text-align: center;
            padding: 24px;
            color: var(--text-secondary);
        }

        .empty-state .icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        /* ── Alert ── */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            margin-bottom: 12px;
            font-size: 0.85rem;
        }

        .alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }

        /* ── Prominent Doctor Directions Styling ── */
        .card-prominent {
            border: 2px solid #a7f3d0 !important;
            background: linear-gradient(135deg, #ecfdf5, #f0fdf4) !important;
        }

        .card-prominent-header {
            border-bottom-color: #bbf7d0 !important;
        }

        .card-prominent-title {
            color: #065f46 !important;
        }

        .directive-item {
            background: white;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 10px;
            border: 1px solid #d1fae5;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        }

        .directive-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .directive-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
            color: white;
        }

        .directive-icon.chat {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .directive-icon.notes {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
        }

        .directive-icon.rad {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .directive-meta {
            font-size: 0.82rem;
            font-weight: 700;
        }

        .directive-meta.chat {
            color: #065f46;
        }

        .directive-meta.notes {
            color: #0c4a6e;
        }

        .directive-meta.rad {
            color: #4c1d95;
        }

        .directive-time {
            font-size: 0.72rem;
            color: #6b7280;
            margin-right: auto;
        }

        .directive-text {
            font-size: 0.88rem;
            color: #1e293b;
            line-height: 1.7;
            margin: 0;
            white-space: pre-line;
        }

        /* ── Form Actions Container ── */
        .form-actions {
            display: flex;
            gap: 8px;
        }

        /* ── Responsive Rules / Media Queries ── */
        @media (max-width: 768px) {
            .patient-name {
                font-size: 1.5rem;
            }

            .portal-header {
                padding: 20px 16px;
            }

            .portal-container {
                padding: 12px;
            }

            .card-header {
                padding: 14px 16px;
            }

            .card-body {
                padding: 14px 16px;
            }
        }

        @media (max-width: 480px) {
            .patient-name {
                font-size: 1.35rem;
            }

            .patient-meta {
                gap: 8px;
                font-size: 0.8rem;
            }

            .meta-item {
                padding: 2px 8px;
            }

            .clinic-badge {
                font-size: 0.75rem;
                padding: 4px 10px;
                margin-bottom: 10px;
            }

            .portal-header {
                padding: 16px 12px;
            }

            .portal-container {
                padding: 8px;
                padding-bottom: 80px;
            }

            .card {
                border-radius: 12px;
                margin-bottom: 12px;
            }

            .card-header {
                padding: 12px 14px;
            }

            .card-header h2 {
                font-size: 0.95rem;
                gap: 8px;
            }

            .card-body {
                padding: 12px 14px;
            }

            .timeline-dot {
                width: 32px;
                height: 32px;
                font-size: 0.95rem;
                border-radius: 10px;
            }

            .timeline-item {
                gap: 10px;
                padding: 12px 0;
            }

            .timeline-title {
                font-size: 0.85rem;
            }

            .timeline-desc {
                font-size: 0.78rem;
            }

            .rx-item {
                padding: 10px;
                gap: 10px;
                border-radius: 10px;
            }

            .rx-icon {
                width: 32px;
                height: 32px;
                font-size: 0.9rem;
                border-radius: 8px;
            }

            .rx-name {
                font-size: 0.85rem;
            }

            .rx-detail {
                font-size: 0.78rem;
            }

            .radiology-item {
                padding: 10px;
                border-radius: 10px;
            }

            .radiology-header {
                gap: 8px;
            }

            .upload-area {
                padding: 20px 14px;
                border-radius: 12px;
            }

            .upload-area .icon {
                font-size: 2rem;
            }

            .upload-area p {
                font-size: 0.8rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
            }

            .directive-item {
                padding: 10px 12px;
            }

            .directive-text {
                font-size: 0.82rem;
            }

            .chat-fab {
                bottom: 16px;
                left: 16px;
                width: 48px;
                height: 48px;
                font-size: 1.25rem;
            }

            .chat-panel {
                bottom: 74px;
                left: 16px;
                width: calc(100vw - 32px);
                max-height: 420px;
            }
        }

        /* ── Medication Reminders & Dose Tracking ── */
        .med-banner {
            background: linear-gradient(135deg, #e0f2fe 0%, #ede9fe 100%);
            border: 1px solid #bae6fd;
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dose-card-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 10px;
            transition: all 0.2s;
        }

        .dose-card-item:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .dose-btn-group {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .dose-action-btn {
            font-size: 0.78rem;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s;
        }

        .btn-dose-taken {
            background: #10b981;
            color: white;
        }
        .btn-dose-taken:hover {
            background: #059669;
        }

        .btn-dose-snooze {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }
        .btn-dose-snooze:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-dose-skip {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #fecdd3;
        }
        .btn-dose-skip:hover {
            background: #ffe4e6;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-box {
            background: white;
            border-radius: 16px;
            max-width: 420px;
            width: 100%;
            padding: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>
    <!-- ── Header ── -->
    <header class="portal-header">
        <div class="header-content">
            <div class="clinic-badge">
                🏥 <?php echo e($doctor->clinic_name ?? 'العيادة'); ?> — د. <?php echo e($doctor->name); ?>

            </div>
            <h1 class="patient-name"><?php echo e($patient->name); ?></h1>
            <div class="patient-meta">
                <?php if($patient->computed_age): ?>
                    <span class="meta-item">🎂 <?php echo e($patient->computed_age); ?> سنة</span>
                <?php endif; ?>
                <?php if($patient->gender): ?>
                    <span class="meta-item"><?php echo e($patient->gender === 'male' ? '👨' : '👩'); ?>

                        <?php echo e($patient->gender === 'male' ? 'ذكر' : 'أنثى'); ?></span>
                <?php endif; ?>
                <?php if($patient->blood_type): ?>
                    <span class="meta-item">🩸 <?php echo e($patient->blood_type); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="portal-container" x-data="portalApp()">

        <!-- ── Medical Info ── -->
        <?php
            $medInfo = $patient->medicalInfo;
            $chronicDiseases = $patient->all_chronic_diseases;
            $allergies = $patient->all_allergies;
        ?>

        <?php if(!empty($chronicDiseases) || !empty($allergies) || !empty($medInfo?->current_medications)): ?>
            <div class="card">
                <div class="card-header" @click="toggleSection('medical')">
                    <h2>🩺 المعلومات الطبية</h2>
                    <span class="chevron" :class="{ collapsed: !sections.medical }">▼</span>
                </div>
                <div class="card-body" x-show="sections.medical" x-transition>
                    <?php if(!empty($chronicDiseases)): ?>
                        <div class="form-label">الأمراض المزمنة</div>
                        <div class="badge-row">
                            <?php $__currentLoopData = $chronicDiseases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disease): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="badge badge-danger">🔴 <?php echo e($disease); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($allergies)): ?>
                        <div class="form-label">الحساسيات</div>
                        <div class="badge-row">
                            <?php $__currentLoopData = $allergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allergy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="badge badge-warning">⚠️ <?php echo e($allergy); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($medInfo?->current_medications)): ?>
                        <div class="form-label">الأدوية الحالية</div>
                        <div class="badge-row">
                            <?php $__currentLoopData = $medInfo->current_medications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="badge badge-info">💊 <?php echo e($med); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($medInfo?->previous_surgeries)): ?>
                        <div class="form-label" style="margin-top: 8px;">العمليات السابقة</div>
                        <div class="badge-row">
                            <?php $__currentLoopData = $medInfo->previous_surgeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $surgery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="badge badge-purple">🏥 <?php echo e($surgery); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        
        <?php
            $latestDoctorNotes = $appointments->where('status', 'completed')->whereNotNull('doctor_notes')->first();
            $radiologyDoctorNotes = $radiologies->whereNotNull('doctor_note');
        ?>

        <?php if($doctorDirectives->isNotEmpty() || $latestDoctorNotes || $radiologyDoctorNotes->isNotEmpty()): ?>
            <div class="card card-prominent">
                <div class="card-header card-prominent-header" @click="toggleSection('doctorDirections')">
                    <h2 class="card-prominent-title">💬 توجيهات الطبيب للمريض</h2>
                    <span class="chevron" :class="{ collapsed: !sections.doctorDirections }">▼</span>
                </div>
                <div class="card-body" x-show="sections.doctorDirections" x-transition>

                    
                    <?php $__currentLoopData = $doctorDirectives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $directive): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="directive-item">
                            <div class="directive-header">
                                <span class="directive-icon chat">🩺</span>
                                <span class="directive-meta chat">د. <?php echo e($doctor->name); ?></span>
                                <?php if(isset($directive['timestamp'])): ?>
                                    <span
                                        class="directive-time"><?php echo e(\Carbon\Carbon::parse($directive['timestamp'])->diffForHumans()); ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="directive-text"><?php echo e($directive['content']); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php if($latestDoctorNotes): ?>
                        <div class="directive-item">
                            <div class="directive-header">
                                <span class="directive-icon notes">📋</span>
                                <span class="directive-meta notes">ملاحظات الزيارة —
                                    <?php echo e($latestDoctorNotes->appointment_date?->translatedFormat('j F Y')); ?></span>
                            </div>
                            <p class="directive-text"><?php echo e($latestDoctorNotes->doctor_notes); ?></p>
                        </div>
                    <?php endif; ?>

                    
                    <?php $__currentLoopData = $radiologyDoctorNotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="directive-item">
                            <div class="directive-header">
                                <span class="directive-icon rad"><?php echo e($rad->type_icon); ?></span>
                                <span class="directive-meta rad">توجيه بخصوص: <?php echo e($rad->title); ?></span>
                                <span class="directive-time"><?php echo e($rad->radiology_date?->translatedFormat('j F Y')); ?></span>
                            </div>
                            <p class="directive-text"><?php echo e($rad->doctor_note); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- ── Appointments Timeline ── -->
        <div class="card">
            <div class="card-header" @click="toggleSection('appointments')">
                <h2>📅 سجل المواعيد <span class="badge-count"><?php echo e($appointments->count()); ?></span></h2>
                <span class="chevron" :class="{ collapsed: !sections.appointments }">▼</span>
            </div>
            <div class="card-body" x-show="sections.appointments" x-transition>
                <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="timeline-item">
                        <div class="timeline-dot <?php echo e($apt->status); ?>">
                            <?php echo e($apt->status === 'completed' ? '✅' : ($apt->status === 'cancelled' ? '❌' : ($apt->status === 'missed' ? '⏰' : '📋'))); ?>

                        </div>
                        <div class="timeline-content">
                            <div class="timeline-date">
                                <?php echo e($apt->appointment_date?->translatedFormat('j F Y')); ?>

                                · <?php echo e(\Carbon\Carbon::parse($apt->appointment_time)->format('h:i A')); ?>

                                <span class="status-pill status-<?php echo e($apt->status); ?>"><?php echo e($apt->status_label); ?></span>
                            </div>
                            <div class="timeline-title"><?php echo e($apt->type_label); ?></div>
                            <?php if($apt->diagnosis): ?>
                                <div class="timeline-desc">التشخيص: <?php echo e($apt->diagnosis); ?></div>
                            <?php endif; ?>
                            <?php if($apt->doctor_notes): ?>
                                <div class="timeline-desc">ملاحظات الطبيب: <?php echo e($apt->doctor_notes); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <div class="icon">📅</div>
                        <p>لا توجد مواعيد مسجلة بعد.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Medication Schedules & Dose Reminders ── -->
        <div class="card" id="medications-section">
            <div class="card-header" @click="toggleSection('medications')">
                <h2>💊 أدويتي وتذكيرات الجرعات <span class="badge-count" x-text="meds.doses ? meds.doses.length : 0"></span></h2>
                <span class="chevron" :class="{ collapsed: !sections.medications }">▼</span>
            </div>
            <div class="card-body" x-show="sections.medications" x-transition>

                
                <div class="med-banner">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 1.3rem;">🔔</span>
                        <div>
                            <div style="font-weight: 700; font-size: 0.85rem; color: #0369a1;">إشعارات تذكير الجرعات على جهازك</div>
                            <div style="font-size: 0.75rem; color: #64748b;" x-text="meds.has_push_subscription ? '✅ التنبيهات المجانية مفعلة على هذا المتصفح' : 'فعل التنبيهات لتصلك إشعارات في مواعيد الجرعات'"></div>
                        </div>
                    </div>
                    <div>
                        <button type="button" @click="togglePushNotifications" class="dose-action-btn"
                            :style="meds.has_push_subscription ? 'background:#e2e8f0; color:#475569;' : 'background:#0ea5e9; color:white;'"
                            :disabled="subscribingPush">
                            <span x-text="subscribingPush ? 'جاري الضبط...' : (meds.has_push_subscription ? 'إلغاء التفعيل' : 'تفعيل التنبيهات 🔔')"></span>
                        </button>
                    </div>
                </div>

                
                <template x-if="meds.whatsapp_available">
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 1.2rem;">💬</span>
                            <div>
                                <div style="font-weight: 700; font-size: 0.82rem; color: #166534;">تذكير عبر واتساب</div>
                                <div style="font-size: 0.72rem; color: #4ade80;">إرسال رسائل تذكير إلى هاتفك المسجل</div>
                            </div>
                        </div>
                        <label style="display: inline-flex; align-items: center; cursor: pointer; gap: 6px;">
                            <input type="checkbox" :checked="meds.preferences && meds.preferences.whatsapp_reminders_enabled" @change="toggleWhatsAppReminders($event.target.checked)" style="width: 16px; height: 16px; accent-color: #16a34a;">
                            <span style="font-size: 0.78rem; font-weight: 600; color: #166534;">موافقة وتفعيل</span>
                        </label>
                    </div>
                </template>

                
                <template x-if="meds.adherence && meds.adherence.overall_percentage !== null">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 1.1rem;">📊</span>
                            <span style="font-size: 0.82rem; font-weight: 600; color: #334155;">نسبة التزامك بالجرعات السابقة:</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <span style="font-size: 0.9rem; font-weight: 800;"
                                :style="meds.adherence.warning ? 'color:#d97706;' : 'color:#059669;'"
                                x-text="Math.round(meds.adherence.overall_percentage) + '%'">
                            </span>
                            <span style="font-size: 0.72rem; font-weight: 600; padding: 2px 6px; border-radius: 6px;"
                                :style="meds.adherence.warning ? 'background:#fef3c7; color:#b45309;' : 'background:#d1fae5; color:#065f46;'"
                                x-text="meds.adherence.warning ? 'يحتاج تحسين ⚠️' : 'ممتاز ✅'">
                            </span>
                        </div>
                    </div>
                </template>

                
                <div style="margin-top: 10px;">
                    <div style="font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 8px;">مواعيد الجرعات (اليوم والقادمة):</div>

                    <template x-if="meds.doses && meds.doses.length > 0">
                        <div>
                            <template x-for="dose in meds.doses" :key="dose.id">
                                <div class="dose-card-item">
                                    <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 8px;">
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <span style="font-size: 1rem;">💊</span>
                                                <span style="font-weight: 700; font-size: 0.92rem; color: #1e293b;" x-text="dose.medication_schedule ? dose.medication_schedule.medication_name : 'دواء مقرر'"></span>
                                                <template x-if="dose.medication_schedule && dose.medication_schedule.dosage">
                                                    <span class="badge badge-info" style="font-size: 0.72rem; padding: 2px 8px;" x-text="dose.medication_schedule.dosage"></span>
                                                </template>
                                            </div>
                                            <template x-if="dose.medication_schedule && dose.medication_schedule.instructions">
                                                <div style="font-size: 0.78rem; color: #0284c7; margin-top: 3px;" x-text="'📝 ' + dose.medication_schedule.instructions"></div>
                                            </template>
                                            <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;" x-text="'⏰ الموعد: ' + formatDoseTime(dose.scheduled_at)"></div>
                                            <template x-if="dose.status === 'snoozed' && dose.snooze_until">
                                                <div style="font-size: 0.72rem; color: #7c3aed; font-weight: 600; margin-top: 2px;" x-text="'⏳ مؤجلة حتى: ' + formatDoseTime(dose.snooze_until)"></div>
                                            </template>
                                        </div>

                                        
                                        <div>
                                            <span style="font-size: 0.72rem; font-weight: 700; padding: 3px 8px; border-radius: 6px; display: inline-block;"
                                                :style="getDoseBadgeStyle(dose.status)"
                                                x-text="getDoseStatusLabel(dose.status)">
                                            </span>
                                        </div>
                                    </div>

                                    
                                    <template x-if="dose.status === 'pending' || dose.status === 'sent' || dose.status === 'snoozed'">
                                        <div class="dose-btn-group">
                                            <button type="button" @click="confirmDose(dose.id)" class="dose-action-btn btn-dose-taken">
                                                ✅ تم تناولها
                                            </button>
                                            <button type="button" @click="snoozeDose(dose.id, 10)" class="dose-action-btn btn-dose-snooze">
                                                ⏰ تأجيل 10 دقائق
                                            </button>
                                            <button type="button" @click="openSkipModal(dose)" class="dose-action-btn btn-dose-skip">
                                                ⏭️ تخطي
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="!meds.doses || meds.doses.length === 0">
                        <div class="empty-state">
                            <div class="icon">💊</div>
                            <p>لا توجد جرعات مجدولة حالياً.</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        
        <div class="modal-overlay" x-show="skipModalOpen" x-transition style="display: none;">
            <div class="modal-box" @click.outside="skipModalOpen = false">
                <div style="font-weight: 700; font-size: 1rem; color: #0f172a; margin-bottom: 8px;">تخطي الجرعة الدوائية</div>
                <p style="font-size: 0.82rem; color: #64748b; margin-bottom: 12px;">
                    هل أنت متأكد من رغبتك في تخطي هذه الجرعة؟ يمكنك كتابة السبب لمساعدة طبيبك في متابعة حالتك.
                </p>
                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">سبب التخطي (اختياري)</label>
                    <input type="text" class="chat-input" x-model="skipReason" placeholder="مثال: أشعر بتحسن، أعراض جانبية، الدواء غير متوفر..." style="width: 100%; border-radius: 8px;">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                    <button type="button" @click="skipModalOpen = false" class="dose-action-btn" style="background: #f1f5f9; color: #475569;">إلغاء</button>
                    <button type="button" @click="submitSkipDose" class="dose-action-btn btn-dose-skip">تأكيد التخطي</button>
                </div>
            </div>
        </div>

        <!-- ── Prescriptions ── -->
        <div class="card">
            <div class="card-header" @click="toggleSection('prescriptions')">
                <h2>💊 الروشتات <span class="badge-count"><?php echo e($prescriptions->count()); ?></span></h2>
                <span class="chevron" :class="{ collapsed: !sections.prescriptions }">▼</span>
            </div>
            <div class="card-body" x-show="sections.prescriptions" x-transition>
                <?php $__empty_1 = true; $__currentLoopData = $prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rx-item">
                        <div class="rx-icon">💊</div>
                        <div>
                            <div class="rx-name"><?php echo e($rx->medication_name); ?></div>
                            <div class="rx-detail">
                                <?php echo e($rx->dosage); ?> · <?php echo e($rx->frequency); ?>

                                <?php if($rx->duration): ?> · <?php echo e($rx->duration); ?> <?php endif; ?>
                            </div>
                            <?php if($rx->instructions): ?>
                                <div class="rx-detail" style="margin-top:2px; color: var(--primary-dark);">📝
                                    <?php echo e($rx->instructions); ?>

                                </div>
                            <?php endif; ?>
                            <div class="rx-detail" style="font-size: 0.72rem; margin-top: 2px;">
                                <?php echo e($rx->prescription_date?->translatedFormat('j F Y')); ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <div class="icon">💊</div>
                        <p>لا توجد روشتات مسجلة.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Radiologies ── -->
        <div class="card">
            <div class="card-header" @click="toggleSection('radiologies')">
                <h2>🔬 الأشعة والتحاليل <span class="badge-count"><?php echo e($radiologies->count()); ?></span></h2>
                <span class="chevron" :class="{ collapsed: !sections.radiologies }">▼</span>
            </div>
            <div class="card-body" x-show="sections.radiologies" x-transition>
                <?php $__empty_1 = true; $__currentLoopData = $radiologies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="radiology-item <?php echo e($rad->uploaded_by === 'patient' ? 'uploaded-by-patient' : ''); ?>">
                        <div class="radiology-header">
                            <span class="radiology-type-icon"><?php echo e($rad->type_icon); ?></span>
                            <div>
                                <div style="font-weight:600; font-size:0.9rem;"><?php echo e($rad->title); ?></div>
                                <div style="font-size:0.78rem; color: var(--text-secondary);">
                                    <?php echo e($rad->type_label); ?> · <?php echo e($rad->radiology_date?->translatedFormat('j F Y')); ?>

                                    <?php if($rad->uploaded_by === 'patient'): ?>
                                        <span class="badge badge-purple" style="font-size:0.68rem;">رفعه المريض</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php if($rad->result): ?>
                            <div style="font-size:0.82rem; color: var(--text-secondary); margin-bottom: 6px;">النتيجة:
                                <?php echo e($rad->result); ?>

                            </div>
                        <?php endif; ?>
                        <?php if($rad->doctor_note): ?>
                            <div style="font-size:0.82rem; color: var(--success); margin-bottom: 6px;">ملاحظة الطبيب:
                                <?php echo e($rad->doctor_note); ?>

                            </div>
                        <?php endif; ?>
                        <?php if($rad->files->isNotEmpty()): ?>
                            <div class="radiology-files">
                                <?php $__currentLoopData = $rad->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('patient-portal.download-file', [$token, $file->id])); ?>" class="file-badge" style="text-decoration: none; display: inline-flex; align-items: center; gap: 4px; transition: opacity 0.2s;" onmouseover="this.style.opacity=0.7" onmouseout="this.style.opacity=1">
                                        📄 <?php echo e($file->original_name); ?> (<?php echo e($file->formatted_size); ?>) ⬇️
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <div class="icon">🔬</div>
                        <p>لا توجد أشعة أو تحاليل مسجلة.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>


        <!-- ── Upload Section ── -->
        <div class="card" id="upload-section">
            <div class="card-header" @click="toggleSection('upload')">
                <h2>📤 ارفع أشعة / تحليل</h2>
                <span class="chevron" :class="{ collapsed: !sections.upload }">▼</span>
            </div>
            <div class="card-body" x-show="sections.upload" x-transition>
                <div x-show="!uploadForm" class="upload-area" @click="uploadForm = true"
                    @dragover.prevent="$el.classList.add('drag-over')"
                    @dragleave.prevent="$el.classList.remove('drag-over')" @drop.prevent="handleDrop($event)">
                    <div class="icon">📁</div>
                    <p>اضغط هنا أو اسحب الملفات لرفعها</p>
                    <p style="font-size:0.75rem; margin-top:4px;">حد أقصى: 5 صور أو ملف PDF واحد — حتى 10 MB</p>
                </div>

                <form x-show="uploadForm" class="upload-form" @submit.prevent="submitUpload">
                    <div class="form-group">
                        <label class="form-label">نوع الملف *</label>
                        <select x-model="uploadData.type" class="form-select" required>
                            <option value="">اختر النوع</option>
                            <option value="xray">أشعة عادية (X-Ray)</option>
                            <option value="ct_scan">أشعة مقطعية (CT)</option>
                            <option value="mri">رنين مغناطيسي (MRI)</option>
                            <option value="ultrasound">موجات صوتية (سونار)</option>
                            <option value="lab_test">تحليل مخبري</option>
                            <option value="other">أخرى</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">عنوان / وصف *</label>
                        <input type="text" x-model="uploadData.title" class="form-input" placeholder="مثلاً: تحليل CBC"
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ملاحظات (اختياري)</label>
                        <textarea x-model="uploadData.notes" class="form-textarea"
                            placeholder="أي ملاحظات إضافية..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">الملفات *</label>
                        <input type="file" @change="handleFileSelect($event)" multiple accept="image/jpeg,image/png,image/gif,image/webp,.pdf"
                            class="form-input" required>
                        <p x-show="uploadFiles" class="upload-file-info" x-text="fileSelectionSummary" style="font-size:0.8rem; color: var(--text-secondary); margin-top:4px;"></p>
                    </div>

                    <div x-show="uploadAlert" class="alert"
                        :class="uploadAlertType === 'success' ? 'alert-success' : 'alert-error'" x-text="uploadAlert">
                    </div>

                    <div x-show="uploading" class="upload-progress">
                        <div class="upload-progress-bar" :style="'width:' + uploadProgress + '%'"></div>
                    </div>

                    <div class="form-actions" style="margin-top: 12px;">
                        <button type="submit" class="btn btn-primary btn-full" :disabled="uploading">
                            <span x-show="!uploading">📤 رفع الملف</span>
                            <span x-show="uploading">جاري الرفع...</span>
                        </button>
                        <button type="button" class="btn btn-full" style="background:#f1f5f9;"
                            @click="uploadForm = false">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- ── Chat Widget ── -->
    <?php if($chatEnabled): ?>
        <div x-data="chatWidget()" id="chat-widget">
            <button class="chat-fab" @click="toggleChat" :class="{ active: isOpen }">
                <span x-show="!isOpen">💬</span>
                <span x-show="isOpen">✕</span>
            </button>

            <div class="chat-panel" :class="{ open: isOpen }">
                <div class="chat-header-bar">
                    🏥 فريق متابعة العيادة — د. <?php echo e($doctor->name); ?>

                </div>

                <template x-if="escalated">
                    <div class="escalation-banner">
                        ⚠️ تم تحويل استفسارك للدكتور — سيتواصل معاك قريب
                    </div>
                </template>

                <div class="chat-messages" x-ref="chatMessages">
                    <template x-if="messages.length === 0 && !loading">
                        <div class="chat-msg system">
                            أهلاً يا <?php echo e($patient->name); ?>! 😊 من هنا تقدر تتواصل معانا بخصوص أي استفسار عن علاجك
                            ومتابعتك.
                        </div>
                    </template>

                    <template x-for="(msg, i) in messages" :key="i">
                        <div class="chat-msg" :class="msg.role">
                            <template x-if="msg.role === 'doctor'">
                                <div style="font-size: 0.72rem; font-weight: 700; color: #047857; margin-bottom: 4px;">
                                    👨‍⚕️ د. <?php echo e($doctor->name); ?>

                                </div>
                            </template>
                            <div x-html="linkify(msg.content)"></div>
                        </div>
                    </template>

                    <template x-if="sending">
                        <div class="typing-indicator">
                            <span></span><span></span><span></span>
                        </div>
                    </template>
                </div>

                <template x-if="chatClosed">
                    <div class="chat-disabled-msg">
                        فترة المتابعة انتهت. لو محتاج مساعدة، تواصل مع العيادة. 🏥
                    </div>
                </template>

                <template x-if="!chatClosed">
                    <div class="chat-input-area">
                        <input class="chat-input" x-model="newMessage" @keydown.enter="sendMessage"
                            placeholder="اكتب رسالتك..." :disabled="sending">
                        <button class="chat-send" @click="sendMessage" :disabled="sending || !newMessage.trim()">
                            ➤
                        </button>
                    </div>
                </template>
            </div>
        </div>
    <?php endif; ?>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        function portalApp() {
            return {
                sections: {
                    medications: true,
                    medical: true,
                    doctorDirections: true,
                    appointments: true,
                    prescriptions: false,
                    radiologies: true,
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
                    this.loadMedications();
                },

                async loadMedications() {
                    try {
                        const res = await fetch('<?php echo e(route("patient-portal.medications.index", $token)); ?>');
                        if (res.ok) {
                            const data = await res.json();
                            this.meds = data;
                        }
                    } catch (e) {
                        console.error('Failed loading medications:', e);
                    }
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
                        const res = await fetch('<?php echo e(route("patient-portal.medications.dose.confirm", $token)); ?>', {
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
                        const res = await fetch('<?php echo e(route("patient-portal.medications.dose.snooze", $token)); ?>', {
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
                        const res = await fetch('<?php echo e(route("patient-portal.medications.dose.skip", $token)); ?>', {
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
                                    await fetch('<?php echo e(route("patient-portal.push.unsubscribe", $token)); ?>', {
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
                        const res = await fetch('<?php echo e(route("patient-portal.push.subscribe", $token)); ?>', {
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
                        const res = await fetch('<?php echo e(route("patient-portal.notification-preferences.update", $token)); ?>', {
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

                toggleSection(name) {
                    this.sections[name] = !this.sections[name];
                },

                validateFiles(files) {
                    if (!files || files.length === 0) return false;

                    const fileList = Array.from(files);
                    const pdfFiles = fileList.filter(f => f.name.toLowerCase().endsWith('.pdf'));
                    const imageFiles = fileList.filter(f => !f.name.toLowerCase().endsWith('.pdf'));

                    // No mixing PDF with images
                    if (pdfFiles.length > 0 && imageFiles.length > 0) {
                        this.uploadAlert = 'لا يمكن رفع صور و PDF معاً. ارفع إما صور (حتى 5) أو ملف PDF واحد فقط.';
                        this.uploadAlertType = 'error';
                        return false;
                    }

                    // Max 1 PDF
                    if (pdfFiles.length > 1) {
                        this.uploadAlert = 'يمكنك رفع ملف PDF واحد فقط.';
                        this.uploadAlertType = 'error';
                        return false;
                    }

                    // Max 5 images
                    if (imageFiles.length > 5) {
                        this.uploadAlert = 'الحد الأقصى للصور هو 5 صور.';
                        this.uploadAlertType = 'error';
                        return false;
                    }

                    this.uploadAlert = '';

                    // Update summary text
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
                        xhr.open('POST', '<?php echo e(route("patient-portal.upload", $token)); ?>');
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

        function chatWidget() {
            return {
                isOpen: false,
                messages: [],
                newMessage: '',
                sending: false,
                loading: true,
                escalated: false,
                chatClosed: <?php echo json_encode($chatClosed ?? false, 15, 512) ?>,
                directivesHash: null,

                async init() {
                    await this.loadHistory();

                    // Poll chat history every 5 seconds to receive doctor instructions in real-time
                    setInterval(() => {
                        this.pollHistory();
                    }, 5000);
                },

                toggleChat() {
                    this.isOpen = !this.isOpen;
                    if (this.isOpen) {
                        this.$nextTick(() => this.scrollToBottom());
                    }
                },

                async loadHistory() {
                    try {
                        const res = await fetch('<?php echo e(route("patient-portal.chat.history", $token)); ?>?_t=' + Date.now());
                        const data = await res.json();
                        this.messages = data.messages || [];
                        this.escalated = data.escalated || false;
                        this.directivesHash = data.directives_hash || '';
                        this.chatClosed = data.chat_closed || false;
                    } catch (e) {
                        console.error('Failed to load chat history', e);
                    }
                    this.loading = false;
                },

                async pollHistory() {
                    if (this.sending) return;

                    try {
                        const res = await fetch('<?php echo e(route("patient-portal.chat.history", $token)); ?>?_t=' + Date.now());
                        if (!res.ok) return;

                        const data = await res.json();
                        const newMessages = data.messages || [];
                        const newDirectivesHash = data.directives_hash || '';

                        // If doctor's instructions (visit notes, radiology note) changed, refresh immediately
                        if (this.directivesHash !== null && newDirectivesHash !== this.directivesHash) {
                            location.reload();
                            return;
                        }
                        this.directivesHash = newDirectivesHash;

                        if (newMessages.length > this.messages.length) {
                            const currentDoctorMsgs = this.messages.filter(m => m.role === 'doctor').length;
                            const newDoctorMsgs = newMessages.filter(m => m.role === 'doctor').length;

                            this.messages = newMessages;
                            this.escalated = data.escalated || false;
                            this.chatClosed = data.chat_closed || false;
                            this.scrollToBottom();

                            // If a new reply from the doctor is found in chat, reload after 2 seconds
                            if (newDoctorMsgs > currentDoctorMsgs) {
                                setTimeout(() => {
                                    location.reload();
                                }, 2000);
                            }
                        } else {
                            this.escalated = data.escalated || false;
                            this.chatClosed = data.chat_closed || false;
                        }
                    } catch (e) {
                        console.error('Failed to poll chat history', e);
                    }
                },

                async sendMessage() {
                    const msg = this.newMessage.trim();
                    if (!msg || this.sending) return;

                    this.messages.push({ role: 'user', content: msg, timestamp: new Date().toISOString() });
                    this.newMessage = '';
                    this.sending = true;
                    this.scrollToBottom();

                    try {
                        const res = await fetch('<?php echo e(route("patient-portal.chat.send", $token)); ?>', {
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
                            this.messages.push({ role: 'assistant', content: data.reply, timestamp: new Date().toISOString() });
                        }
                        if (data.escalated) {
                            this.escalated = true;
                        }
                        if (data.chat_closed) {
                            this.chatClosed = true;
                        }
                    } catch (e) {
                        this.messages.push({
                            role: 'system',
                            content: 'حصل مشكلة في الاتصال. حاول تاني.',
                            timestamp: new Date().toISOString()
                        });
                    }

                    this.sending = false;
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
                    // Escape HTML first to prevent XSS
                    const escaped = text
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                    // Convert URLs to clickable links
                    return escaped.replace(
                        /(https?:\/\/[^\s<>"']+)/gi,
                        '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>'
                    );
                }
            };
        }
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/public/portal/show.blade.php ENDPATH**/ ?>