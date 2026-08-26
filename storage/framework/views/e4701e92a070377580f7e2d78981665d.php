<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الطبي الشامل — <?php echo e($patient->name); ?> | <?php echo e($doctor->clinic_name ?? $doctor->name); ?></title>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Cairo', sans-serif !important;
        }

        @page {
            size: A4 portrait;
            margin: 10mm 12mm 10mm 12mm;
        }

        body {
            background-color: #3b3f47;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.5;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ── Top Bar (Screen Only) ── */
        .screen-nav-bar {
            background: linear-gradient(135deg, #0b1f3a 0%, #0f3460 50%, #0b1f3a 100%);
            color: #ffffff;
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .screen-nav-title {
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .screen-nav-title svg {
            width: 22px;
            height: 22px;
            opacity: 0.9;
        }

        .screen-nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-print-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: #ffffff;
            font-weight: 800;
            font-size: 13px;
            padding: 9px 24px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.4);
            transition: all 0.2s ease;
        }

        .btn-print-action:hover {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.5);
        }

        .btn-print-action svg {
            width: 16px;
            height: 16px;
        }

        .btn-back-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            padding: 9px 18px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-back-action:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.35);
            transform: translateY(-1px);
        }

        .btn-back-action svg {
            width: 14px;
            height: 14px;
        }

        /* ── A4 Page Container ── */
        .a4-page-container {
            width: 210mm;
            min-height: 297mm;
            margin: 24px auto 48px auto;
            background: #ffffff;
            padding: 14mm 16mm;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.25), 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
            position: relative;
        }

        /* ── Header ── */
        .clinic-header-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: none;
            position: relative;
        }

        .clinic-header-wrap::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, #0284c7 20%, #0ea5e9 50%, #0284c7 80%, transparent 100%);
            border-radius: 2px;
        }

        .clinic-header-right {
            text-align: right;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .clinic-logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #0b1f3a 0%, #0f3460 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(11, 31, 58, 0.2);
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .clinic-logo-icon svg {
            width: 28px;
            height: 28px;
            color: #ffffff;
        }

        .clinic-main-title {
            font-size: 20px;
            font-weight: 900;
            color: #0b1f3a;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .clinic-doctor-sub {
            font-size: 13px;
            font-weight: 800;
            color: #0284c7;
            margin-bottom: 1px;
        }

        .clinic-spec-line {
            font-size: 10.5px;
            color: #475569;
            font-weight: 600;
        }

        .clinic-phone-line {
            font-size: 10.5px;
            color: #475569;
            margin-top: 1px;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .clinic-header-left {
            text-align: right;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 10.5px;
            color: #334155;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-width: 210px;
            line-height: 1.7;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        }

        .clinic-header-left strong {
            color: #0b1f3a;
        }

        .clinic-header-left .meta-line {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .clinic-header-left .meta-line svg {
            width: 12px;
            height: 12px;
            color: #64748b;
            flex-shrink: 0;
        }

        /* ── Title Banner ── */
        .report-banner {
            background: linear-gradient(135deg, #0b1f3a 0%, #0f3460 50%, #0b2a52 100%) !important;
            color: #ffffff !important;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 14px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            position: relative;
            overflow: hidden;
        }

        .report-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: repeating-linear-gradient(
                90deg,
                transparent 0px,
                transparent 20px,
                rgba(255, 255, 255, 0.02) 20px,
                rgba(255, 255, 255, 0.02) 21px
            );
            pointer-events: none;
        }

        .report-banner-ar {
            font-size: 14.5px;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        .report-banner-ar svg {
            width: 20px;
            height: 20px;
            opacity: 0.8;
        }

        .report-banner-en {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.08em;
            opacity: 0.7;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }

        /* ── Patient Card ── */
        .patient-info-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            padding: 12px 16px;
            margin-bottom: 14px;
            border-right: 4px solid #0284c7;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
        }

        .patient-grid-4col {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px 14px;
            text-align: right;
        }

        .p-cell {
            padding: 4px 0;
        }

        .p-cell-label {
            font-size: 9.5px;
            color: #94a3b8;
            font-weight: 700;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .p-cell-value {
            font-size: 12px;
            font-weight: 800;
            color: #0b1f3a;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .p-cell-value svg {
            width: 13px;
            height: 13px;
            color: #64748b;
            flex-shrink: 0;
        }

        .p-cell-value.name-large {
            font-size: 15px;
            font-weight: 900;
            color: #0b1f3a;
        }

        .badge-patient-id {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
            color: #ffffff !important;
            font-weight: 800;
            font-size: 10.5px;
            padding: 3px 9px;
            border-radius: 6px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .patient-tags-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
        }

        .patient-tag {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .patient-tag svg {
            width: 11px;
            height: 11px;
        }

        .patient-tag.blood {
            background: #e0f2fe !important;
            color: #0369a1 !important;
            border: 1px solid #bae6fd;
        }

        .patient-tag.chronic {
            background: #fee2e2 !important;
            color: #991b1b !important;
            border: 1px solid #fecaca;
        }

        .patient-tag.allergy {
            background: #fef3c7 !important;
            color: #92400e !important;
            border: 1px solid #fde68a;
        }

        /* ── Report Section ── */
        .report-block {
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .section-header-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 2px solid #f1f5f9;
        }

        .section-number-circle {
            width: 26px;
            height: 26px;
            background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%) !important;
            color: #ffffff !important;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 900;
            flex-shrink: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .section-header-title {
            font-size: 13px;
            font-weight: 900;
            color: #0b1f3a;
        }

        .pill-count-badge {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: linear-gradient(135deg, #eff6ff, #e0f2fe) !important;
            color: #0369a1 !important;
            border: 1px solid #bfdbfe;
            border-radius: 20px;
            padding: 2px 12px;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 8px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ── Tables ── */
        .table-container {
            border-radius: 8px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #e2e8f0;
            margin-bottom: 4px;
        }

        .data-table-custom {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .data-table-custom th {
            background: linear-gradient(135deg, #e2e8f0 0%, #f1f5f9 100%) !important;
            color: #0b1f3a;
            font-weight: 800;
            padding: 8px 10px;
            border-bottom: 2px solid #cbd5e1;
            text-align: center;
            font-size: 10.5px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .data-table-custom td {
            padding: 7px 10px;
            border-bottom: 1px solid #f1f5f9;
            color: #0f172a;
            vertical-align: middle;
            text-align: center;
        }

        .data-table-custom tr:nth-child(even) td {
            background: #fafbfc !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .data-table-custom tr:last-child td {
            border-bottom: none;
        }

        .badge-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 800;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .badge-status-pill.completed {
            background: #d1fae5 !important;
            color: #059669 !important;
            border: 1px solid #6ee7b7;
        }

        .badge-status-pill.scheduled,
        .badge-status-pill.pending {
            background: #e0f2fe !important;
            color: #0369a1 !important;
            border: 1px solid #bae6fd;
        }

        .badge-status-pill.cancelled {
            background: #fee2e2 !important;
            color: #991b1b !important;
            border: 1px solid #fecaca;
        }

        .doctor-notes-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%);
            border-right: 3px solid #0ea5e9;
        }

        .doctor-notes-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 800;
            font-size: 11px;
            color: #0b1f3a;
        }

        .doctor-notes-date {
            font-size: 10px;
            color: #64748b;
            font-weight: 600;
        }

        .doctor-notes-text {
            font-size: 11px;
            color: #334155;
            margin-top: 4px;
            line-height: 1.6;
        }

        .link-digital-file {
            color: #0284c7;
            font-size: 10.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        /* ── Footer ── */
        .official-footer-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 2px solid #f1f5f9;
            page-break-inside: avoid;
            position: relative;
        }

        .official-footer-wrap::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, #0284c7 20%, #0ea5e9 50%, #0284c7 80%, transparent 100%);
        }

        .footer-stamp-container {
            text-align: center;
            width: 180px;
            border: 2px dashed #94a3b8;
            border-radius: 10px;
            padding: 10px 12px;
            background: linear-gradient(135deg, #fafafa 0%, #f5f5f4 100%);
            position: relative;
        }

        .footer-stamp-container::before {
            content: '';
            position: absolute;
            inset: 3px;
            border: 1px dashed #cbd5e1;
            border-radius: 7px;
            pointer-events: none;
        }

        .stamp-head-text {
            font-size: 10.5px;
            font-weight: 800;
            color: #0b1f3a;
            margin-bottom: 28px;
        }

        .stamp-doc-name {
            font-size: 13px;
            font-weight: 900;
            color: #0284c7;
            border-top: 1.5px solid #cbd5e1;
            padding-top: 6px;
        }

        .footer-disclaimer-text {
            max-width: 440px;
            font-size: 8.5px;
            color: #64748b;
            line-height: 1.6;
            text-align: left;
        }

        .footer-disclaimer-text strong {
            color: #0b1f3a;
        }

        .footer-clinic-brand {
            margin-top: 6px;
            font-weight: 900;
            font-size: 9px;
            color: #0b1f3a;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .footer-clinic-brand svg {
            width: 12px;
            height: 12px;
            color: #0284c7;
        }

        /* ── Screen Responsive Optimization ── */
        @media screen and (max-width: 900px) {
            .a4-page-container {
                width: 94%;
                max-width: 210mm;
                min-height: auto;
                padding: 16px 18px;
                margin: 16px auto 32px auto;
            }

            .patient-grid-4col {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px 16px;
            }

            .data-table-custom {
                min-width: 580px;
            }
        }

        @media screen and (max-width: 640px) {
            body {
                font-size: 11px;
            }

            .screen-nav-bar {
                padding: 10px 12px;
                flex-direction: column;
                gap: 10px;
            }

            .screen-nav-title {
                font-size: 12.5px;
                justify-content: center;
                text-align: center;
            }

            .screen-nav-actions {
                width: 100%;
                display: flex;
                gap: 8px;
            }

            .btn-print-action,
            .btn-back-action {
                flex: 1;
                justify-content: center;
                padding: 8px 10px;
                font-size: 11.5px;
                border-radius: 8px;
            }

            .a4-page-container {
                width: 100%;
                margin: 0 0 24px 0;
                padding: 14px 12px;
                border-radius: 0;
                box-shadow: none;
                border: none;
            }

            .clinic-header-wrap {
                flex-direction: column;
                gap: 12px;
                align-items: stretch;
            }

            .clinic-header-right {
                align-items: center;
            }

            .clinic-main-title {
                font-size: 17px;
            }

            .clinic-header-left {
                width: 100%;
                min-width: 0;
                padding: 8px 10px;
                font-size: 10px;
            }

            .report-banner {
                flex-direction: column;
                gap: 4px;
                text-align: center;
                padding: 8px 12px;
            }

            .report-banner-ar {
                font-size: 13px;
                justify-content: center;
            }

            .report-banner-en {
                font-size: 8px;
            }

            .patient-grid-4col {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .p-cell {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px dashed #f1f5f9;
                padding: 4px 0;
            }

            .p-cell:last-child {
                border-bottom: none;
            }

            .p-cell-label {
                margin-bottom: 0;
            }

            .official-footer-wrap {
                flex-direction: column-reverse;
                gap: 16px;
                align-items: center;
            }

            .footer-disclaimer-text {
                text-align: center;
                font-size: 8px;
            }

            .footer-clinic-brand {
                justify-content: center;
            }

            .footer-stamp-container {
                width: 100%;
                max-width: 220px;
            }
        }

        /* ── Print Media Optimization ── */
        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm 10mm 8mm 10mm;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 10.5px;
            }

            .screen-nav-bar {
                display: none !important;
            }

            .a4-page-container {
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                border-radius: 0 !important;
            }

            /* Page break controls */
            .report-block { page-break-inside: avoid; }
            .data-table-custom tr { page-break-inside: avoid; }
            .official-footer-wrap { page-break-inside: avoid; }
            .doctor-notes-card { page-break-inside: avoid; }
            .clinic-header-wrap { page-break-after: avoid; }
            .report-banner { page-break-after: avoid; }

            /* Header gradient line */
            .clinic-header-wrap::after {
                background: linear-gradient(90deg, transparent 0%, #0284c7 20%, #0ea5e9 50%, #0284c7 80%, transparent 100%) !important;
            }

            /* Logo icon */
            .clinic-logo-icon {
                background: linear-gradient(135deg, #0b1f3a 0%, #0f3460 100%) !important;
            }

            /* Header meta box */
            .clinic-header-left {
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%) !important;
                border: 1px solid #e2e8f0 !important;
            }

            /* Title banner */
            .report-banner {
                background: linear-gradient(135deg, #0b1f3a 0%, #0f3460 50%, #0b2a52 100%) !important;
                color: #ffffff !important;
            }

            /* Patient card */
            .patient-info-card {
                border: 1px solid #e2e8f0 !important;
                border-right: 4px solid #0284c7 !important;
            }

            .badge-patient-id {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
                color: #ffffff !important;
            }

            /* Patient tags */
            .patient-tag.blood {
                background: #e0f2fe !important;
                color: #0369a1 !important;
                border: 1px solid #bae6fd !important;
            }

            .patient-tag.chronic {
                background: #fee2e2 !important;
                color: #991b1b !important;
                border: 1px solid #fecaca !important;
            }

            .patient-tag.allergy {
                background: #fef3c7 !important;
                color: #92400e !important;
                border: 1px solid #fde68a !important;
            }

            /* Section headers */
            .section-number-circle {
                background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%) !important;
                color: #ffffff !important;
            }

            .pill-count-badge {
                background: linear-gradient(135deg, #eff6ff, #e0f2fe) !important;
                color: #0369a1 !important;
                border: 1px solid #bfdbfe !important;
            }

            /* Tables */
            .table-container {
                border: 1px solid #e2e8f0 !important;
            }

            .data-table-custom th {
                background: linear-gradient(135deg, #e2e8f0 0%, #f1f5f9 100%) !important;
                border-bottom: 2px solid #cbd5e1 !important;
                color: #0b1f3a !important;
            }

            .data-table-custom td {
                border-bottom: 1px solid #f1f5f9 !important;
            }

            .data-table-custom tr:nth-child(even) td {
                background: #fafbfc !important;
            }

            /* Status badges */
            .badge-status-pill.completed {
                background: #d1fae5 !important;
                color: #059669 !important;
                border: 1px solid #6ee7b7 !important;
            }

            .badge-status-pill.scheduled,
            .badge-status-pill.pending {
                background: #e0f2fe !important;
                color: #0369a1 !important;
                border: 1px solid #bae6fd !important;
            }

            .badge-status-pill.cancelled {
                background: #fee2e2 !important;
                color: #991b1b !important;
                border: 1px solid #fecaca !important;
            }

            /* Doctor notes cards */
            .doctor-notes-card {
                border: 1px solid #e2e8f0 !important;
                border-right: 3px solid #0ea5e9 !important;
                background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%) !important;
            }

            /* Footer */
            .footer-stamp-container {
                border: 2px dashed #94a3b8 !important;
                background: linear-gradient(135deg, #fafafa 0%, #f5f5f4 100%) !important;
            }

            .footer-stamp-container::before {
                border: 1px dashed #cbd5e1 !important;
            }

            .official-footer-wrap::before {
                background: linear-gradient(90deg, transparent 0%, #0284c7 20%, #0ea5e9 50%, #0284c7 80%, transparent 100%) !important;
            }

            /* Links */
            a {
                text-decoration: none !important;
                color: inherit !important;
            }
        }
    </style>
</head>

<body>

    <!-- ── Top Action Bar (Screen Only) ── -->
    <div class="screen-nav-bar">
        <div class="screen-nav-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <polyline points="10 9 9 9 8 9"/>
            </svg>
            <span>الملف الطبي الشامل — <?php echo e($patient->name); ?></span>
        </div>
        <div class="screen-nav-actions">
            <button type="button" class="btn-print-action" onclick="window.print()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                <span>طباعة / حفظ كـ PDF (A4)</span>
            </button>
            <a href="<?php echo e(route('patient-portal.show', $token)); ?>" class="btn-back-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                <span>العودة للملف الرقمي</span>
            </a>
        </div>
    </div>

    <!-- ── A4 Document Page ── -->
    <div class="a4-page-container">

        <!-- ── 1. Clinic Header ── -->
        <div class="clinic-header-wrap">
            <div class="clinic-header-right">
                <div class="clinic-logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                    </svg>
                </div>
                <div>
                    <h1 class="clinic-main-title"><?php echo e($doctor->clinic_name ?? 'عيادة د. ' . $doctor->name); ?></h1>
                    <div class="clinic-doctor-sub">د. <?php echo e($doctor->name); ?></div>
                    <div class="clinic-spec-line"><?php echo e($doctor->specialty ?? 'باطنة عامة وخبرة إكلينيكية'); ?></div>
                    <?php if($doctor->phone): ?>
                        <div class="clinic-phone-line">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:11px;height:11px;">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            هاتف العيادة: <?php echo e($doctor->phone); ?>

                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="clinic-header-left">
                <div class="meta-line">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span><strong>تاريخ الاستخراج:</strong> <?php echo e(now()->translatedFormat('j F Y — h:i A')); ?></span>
                </div>
                <div class="meta-line">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <span><strong>رقم الملف الطبي:</strong> #<?php echo e(str_pad($patient->id, 5, '0', STR_PAD_LEFT)); ?></span>
                </div>
                <div class="meta-line">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span><strong>حالة الملف:</strong> نشط ومعتمد رسمياً</span>
                </div>
            </div>
        </div>

        <!-- ── 2. Report Banner ── -->
        <div class="report-banner">
            <div class="report-banner-ar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>
                </svg>
                تقرير السجل الطبي الشامل للمريض
            </div>
            <div class="report-banner-en">COMPREHENSIVE PATIENT MEDICAL RECORD</div>
        </div>

        <!-- ── 3. Patient Information Card ── -->
        <?php
            $chronicDiseases = $patient->medicalInfo?->chronic_diseases ?? [];
            $allergies = $patient->all_allergies ?? [];
        ?>
        <div class="patient-info-card">
            <div class="patient-grid-4col">
                <div class="p-cell">
                    <div class="p-cell-label">اسم المريض</div>
                    <div class="p-cell-value name-large"><?php echo e($patient->name); ?></div>
                </div>
                <div class="p-cell">
                    <div class="p-cell-label">النوع / الجنس</div>
                    <div class="p-cell-value"><?php echo e($patient->gender === 'male' ? 'ذكر' : ($patient->gender === 'female' ? 'أنثى' : '—')); ?></div>
                </div>
                <div class="p-cell">
                    <div class="p-cell-label">العمر</div>
                    <div class="p-cell-value"><?php echo e($patient->computed_age ? $patient->computed_age . ' سنة' : '—'); ?></div>
                </div>
                <div class="p-cell">
                    <div class="p-cell-label">فصيلة الدم</div>
                    <div class="p-cell-value"><?php echo e($patient->blood_type ?? '—'); ?></div>
                </div>

                <div class="p-cell">
                    <div class="p-cell-label">رقم الهاتف</div>
                    <div class="p-cell-value" dir="ltr" style="text-align: right; justify-content: flex-end;"><?php echo e($patient->phone ?? '—'); ?></div>
                </div>
                <div class="p-cell">
                    <div class="p-cell-label">الرقم القومي / الهوية</div>
                    <div class="p-cell-value"><?php echo e($patient->national_id ?? '—'); ?></div>
                </div>
                <div class="p-cell">
                    <div class="p-cell-label">تاريخ آخر زيارة</div>
                    <div class="p-cell-value"><?php echo e($patient->last_visit_date?->translatedFormat('j F Y') ?? '—'); ?></div>
                </div>
                <div class="p-cell">
                    <div class="p-cell-label">الرمز التعريفي</div>
                    <div class="p-cell-value">
                        <span class="badge-patient-id">PAT-<?php echo e(str_pad($patient->id, 5, '0', STR_PAD_LEFT)); ?></span>
                    </div>
                </div>
            </div>

            <?php if(!empty($chronicDiseases) || !empty($allergies) || $patient->blood_type): ?>
                <div class="patient-tags-list">
                    <?php if($patient->blood_type): ?>
                        <span class="patient-tag blood">
                            <svg viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                            فصيلة الدم: <?php echo e($patient->blood_type); ?>

                        </span>
                    <?php endif; ?>
                    <?php $__currentLoopData = $chronicDiseases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $disease): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="patient-tag chronic">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            مرض مزمن: <?php echo e($disease); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $allergies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allergy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="patient-tag allergy">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            حساسية: <?php echo e($allergy); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ── 4. Doctor Notes & Directives ── -->
        <?php
            $latestDoctorNotes = $appointments->where('status', 'completed')->whereNotNull('doctor_notes')->first();
        ?>

        <?php if($doctorDirectives->isNotEmpty() || $latestDoctorNotes): ?>
            <div class="report-block">
                <div class="section-header-wrap">
                    <div class="section-header-title">ملاحظات وتوجيهات الطبيب المعالج</div>
                </div>

                <?php if($latestDoctorNotes): ?>
                    <div class="doctor-notes-card">
                        <div class="doctor-notes-head">
                            <span>ملاحظات الزيارة الطبية</span>
                            <span class="doctor-notes-date"><?php echo e($latestDoctorNotes->appointment_date?->translatedFormat('j F Y')); ?></span>
                        </div>
                        <?php if($latestDoctorNotes->doctor_notes): ?>
                            <div class="doctor-notes-text"><?php echo e($latestDoctorNotes->doctor_notes); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php $__currentLoopData = $doctorDirectives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $directive): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="doctor-notes-card">
                        <div class="doctor-notes-head">
                            <span>توجيه مباشر من د. <?php echo e($doctor->name); ?></span>
                            <span class="doctor-notes-date"><?php echo e(\Carbon\Carbon::parse($directive['timestamp'] ?? now())->translatedFormat('j F Y — h:i A')); ?></span>
                        </div>
                        <div class="doctor-notes-text"><?php echo e($directive['content']); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <!-- ── 5. Appointments ── -->
        <div class="report-block">
            <div class="section-header-wrap">
                <div class="section-number-circle">1</div>
                <div class="section-header-title">سجل المواعيد والزيارات الطبية</div>
            </div>
            <div>
                <span class="pill-count-badge"><?php echo e($appointments->count()); ?> زيارة</span>
            </div>

            <?php if($appointments->isNotEmpty()): ?>
                <div class="table-container">
                    <table class="data-table-custom">
                        <thead>
                            <tr>
                                <th style="width: 17%;">تاريخ الموعد</th>
                                <th style="width: 11%;">الوقت</th>
                                <th style="width: 16%;">نوع الكشف</th>
                                <th style="width: 13%;">الحالة</th>
                                <th style="width: 43%;">التشخيص وملاحظات الطبيب</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><strong><?php echo e($apt->appointment_date?->translatedFormat('j F Y')); ?></strong></td>
                                    <td><?php echo e($apt->appointment_time ? \Carbon\Carbon::parse($apt->appointment_time)->translatedFormat('h:i ص') : '—'); ?></td>
                                    <td><?php echo e($apt->type_label ?? $apt->type); ?></td>
                                    <td>
                                        <span class="badge-status-pill <?php echo e($apt->status); ?>">
                                            <?php echo e($apt->status_label ?? $apt->status); ?>

                                        </span>
                                    </td>
                                    <td style="text-align: right;">
                                        <?php if($apt->diagnosis): ?>
                                            <div><strong>التشخيص:</strong> <?php echo e($apt->diagnosis); ?></div>
                                        <?php endif; ?>
                                        <?php if($apt->doctor_notes): ?>
                                            <div style="color: #475569; font-size: 10px; margin-top: 2px;"><?php echo e($apt->doctor_notes); ?></div>
                                        <?php endif; ?>
                                        <?php if(!$apt->diagnosis && !$apt->doctor_notes): ?>
                                            <span style="color: #94a3b8;">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: #94a3b8; font-size: 11px; padding: 6px;">لا توجد مواعيد مسجلة.</p>
            <?php endif; ?>
        </div>

        <!-- ── 6. Prescriptions ── -->
        <div class="report-block">
            <div class="section-header-wrap">
                <div class="section-number-circle">2</div>
                <div class="section-header-title">سجل الروشتات والوصفات الطبية</div>
            </div>
            <div>
                <span class="pill-count-badge"><?php echo e($prescriptions->count()); ?> صنف</span>
            </div>

            <?php if($prescriptions->isNotEmpty()): ?>
                <div class="table-container">
                    <table class="data-table-custom">
                        <thead>
                            <tr>
                                <th style="width: 16%;">تاريخ الروشتة</th>
                                <th style="width: 23%;">اسم الدواء</th>
                                <th style="width: 15%;">الجرعة</th>
                                <th style="width: 23%;">التكرار والمواعيد</th>
                                <th style="width: 23%;">المدة والتعليمات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><strong><?php echo e($rx->prescription_date?->translatedFormat('j F Y') ?? $rx->created_at->translatedFormat('j F Y')); ?></strong></td>
                                    <td><strong style="color: #0b1f3a;"><?php echo e($rx->medication_name); ?></strong></td>
                                    <td><?php echo e($rx->dosage ?? '—'); ?></td>
                                    <td style="text-align: right;"><?php echo e($rx->frequency ?? '—'); ?></td>
                                    <td style="text-align: right;">
                                        <?php if($rx->duration): ?>
                                            <div><strong>المدة:</strong> <?php echo e($rx->duration); ?></div>
                                        <?php endif; ?>
                                        <?php if($rx->instructions): ?>
                                            <div style="font-size: 10px; color: #475569;"><?php echo e($rx->instructions); ?></div>
                                        <?php endif; ?>
                                        <?php if(!$rx->duration && !$rx->instructions): ?>
                                            <span style="color: #94a3b8;">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: #94a3b8; font-size: 11px; padding: 6px;">لا توجد روشتات مسجلة.</p>
            <?php endif; ?>
        </div>

        <!-- ── 7. Continuous Medication Schedules ── -->
        <?php if(isset($medicationSchedules) && $medicationSchedules->isNotEmpty()): ?>
            <div class="report-block">
                <div class="section-header-wrap">
                    <div class="section-number-circle">3</div>
                    <div class="section-header-title">جدول الأدوية والمواعيد الحالية المستمرة</div>
                </div>
                <div>
                    <span class="pill-count-badge"><?php echo e($medicationSchedules->count()); ?> دواء نشط</span>
                </div>

                <div class="table-container">
                    <table class="data-table-custom">
                        <thead>
                            <tr>
                                <th style="width: 28%;">اسم الدواء</th>
                                <th style="width: 22%;">الجرعة والتكرار</th>
                                <th style="width: 22%;">فترة العلاج</th>
                                <th style="width: 28%;">التعليمات وتذكير الجرعات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $medicationSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><strong style="color: #0b1f3a;"><?php echo e($sch->medication_name); ?></strong></td>
                                    <td><?php echo e($sch->dosage); ?> (<?php echo e($sch->frequency); ?>)</td>
                                    <td><?php echo e($sch->start_date?->translatedFormat('j M Y')); ?> — <?php echo e($sch->end_date?->translatedFormat('j M Y') ?? 'مستمر'); ?></td>
                                    <td><?php echo e($sch->instructions ?? 'تذكير نشط'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- ── 8. Radiology & Laboratory ── -->
        <div class="report-block">
            <div class="section-header-wrap">
                <div class="section-number-circle">4</div>
                <div class="section-header-title">سجل الأشعة والتحاليل المخبرية</div>
            </div>
            <div>
                <span class="pill-count-badge"><?php echo e($radiologies->count()); ?> فحص</span>
            </div>

            <?php if($radiologies->isNotEmpty()): ?>
                <div class="table-container">
                    <table class="data-table-custom">
                        <thead>
                            <tr>
                                <th style="width: 16%;">تاريخ الإجراء</th>
                                <th style="width: 22%;">نوع الفحص / الأشعة</th>
                                <th style="width: 18%;">المركز / المعمل</th>
                                <th style="width: 44%;">التقرير وملاحظات الطبيب</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $radiologies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><strong><?php echo e($rad->radiology_date?->translatedFormat('j F Y')); ?></strong></td>
                                    <td><strong><?php echo e($rad->type_label ?? $rad->type); ?></strong></td>
                                    <td><?php echo e($rad->center_name ?? '—'); ?></td>
                                    <td style="text-align: right;">
                                        <?php if($rad->doctor_note): ?>
                                            <div style="font-weight: 700; color: #0b1f3a; margin-bottom: 2px;"><?php echo e($rad->doctor_note); ?></div>
                                        <?php endif; ?>
                                        <?php if($rad->notes): ?>
                                            <div style="font-size: 10px; color: #475569;"><?php echo e($rad->notes); ?></div>
                                        <?php endif; ?>
                                        <?php if($rad->files->isNotEmpty()): ?>
                                            <div class="link-digital-file" style="margin-top: 3px;">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:11px;height:11px;"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                                مرفق عدد (<?php echo e($rad->files->count()); ?>) ملف رقمي
                                            </div>
                                        <?php endif; ?>
                                        <?php if(!$rad->doctor_note && !$rad->notes && $rad->files->isEmpty()): ?>
                                            <span style="color: #94a3b8;">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: #94a3b8; font-size: 11px; padding: 6px;">لا توجد فحوصات أو أشعة مسجلة.</p>
            <?php endif; ?>
        </div>

        <!-- ── 9. Official Footer ── -->
        <div class="official-footer-wrap">
            <div class="footer-stamp-container">
                <div class="stamp-head-text">ختم واعتماد الطبيب المعالج</div>
                <div class="stamp-doc-name">د. <?php echo e($doctor->name); ?></div>
            </div>

            <div class="footer-disclaimer-text">
                <strong>إخلاء مسؤولية واعتماد:</strong> هذا التقرير الطبي صادر إلكترونياً من بوابة المريض الرقمية الخاصة بالعيادة، يحتوي التقرير على السجلات الطبية المسجلة حتى تاريخ إصداره، وهو معتمد للاستخدام والمتابعة الطبية.
                <div class="footer-clinic-brand">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                    </svg>
                    منظومة المساعد الطبي الذكي — <?php echo e($doctor->clinic_name ?? 'عيادة د. ' . $doctor->name); ?>

                </div>
            </div>
        </div>

    </div>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/public/portal/print-pdf.blade.php ENDPATH**/ ?>