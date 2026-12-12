
@extends('layouts.app')

@section('title', 'Reports and Analytics')
@section('page-heading', 'Reports and Analytics')

@section('content')
@php
    $summary = $report['summary'] ?? [];
    $rows = collect($report['rows'] ?? []);
    $daily = collect($report['daily'] ?? []);
    $schedules = collect($report['schedules'] ?? []);
    $students = collect($report['students'] ?? []);
    $history = collect($report['history'] ?? []);

    $reportType = $filters['report_type'] ?? 'overview';

    $statusClasses = [
        'Present' => 'success',
        'Late' => 'warning',
        'Absent' => 'danger',
        'Excused' => 'info',
        'Not Yet Scanned' => 'secondary',
    ];

    $exceptionRows = collect($report['exceptions'] ?? []);

    $exportUrl = route('reports.export', $filters);

    $attendanceLabels = [
        'Present',
        'Late',
        'Absent',
        'Excused',
        'Not Yet Scanned',
    ];

    $attendanceValues = $reportType === 'exceptions'
        ? [
            0,
            $exceptionRows->where('status', 'Late')->count(),
            $exceptionRows->where('status', 'Absent')->count(),
            $exceptionRows->where('status', 'Excused')->count(),
            0,
        ]
        : [
            (int) ($summary['present'] ?? 0),
            (int) ($summary['late'] ?? 0),
            (int) ($summary['absent'] ?? 0),
            (int) ($summary['excused'] ?? 0),
            (int) ($summary['not_scanned'] ?? 0),
        ];

    $dateFrom = $filters['date_from'] ?? now('Asia/Manila')->toDateString();
    $dateTo = $filters['date_to'] ?? now('Asia/Manila')->toDateString();
@endphp

<style>
    .management-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding-bottom: 32px;
        font-size: 14.5px;
        color: #334155;
    }

    .management-page,
    .management-page * {
        box-sizing: border-box;
    }

    .management-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 32px;
        border-radius: 18px;
        background: linear-gradient(120deg, #172033, #263b59);
        color: #fff;
        margin-bottom: 20px;
    }

    .management-hero::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -65px;
        top: -125px;
        pointer-events: none;
    }

    .management-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 30px solid rgba(255,255,255,.045);
        border-radius: 50%;
        right: 85px;
        bottom: -145px;
        pointer-events: none;
    }

    .hero-heading {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .hero-icon {
        color: #f4a259;
        font-size: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .management-hero h2 {
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 6px;
        letter-spacing: -.35px;
        color: #fff;
    }

    .management-hero p {
        font-size: 14px;
        color: rgba(255,255,255,.78);
        margin: 0;
        line-height: 1.6;
    }

    .management-card,
    .summary-card,
    .chart-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(0,0,0,.035);
    }

    .management-card {
        padding: 22px 24px;
        margin-bottom: 18px;
    }

    .management-card.p-0 {
        padding: 22px 24px !important;
    }

    .report-section {
        margin-top: 20px;
        width: 100%;
    }

    #reportPdfContent[data-report-type="overview"] .report-daily,
    #reportPdfContent[data-report-type="overview"] .report-exceptions,
    #reportPdfContent[data-report-type="overview"] .report-detailed,
    #reportPdfContent[data-report-type="overview"] .report-history {
        display: none !important;
    }

    #reportPdfContent[data-report-type="daily"] .report-section:not(.report-analytics):not(.report-daily),
    #reportPdfContent[data-report-type="schedule"] .report-section:not(.report-analytics):not(.report-schedule),
    #reportPdfContent[data-report-type="student"] .report-section:not(.report-analytics):not(.report-student),
    #reportPdfContent[data-report-type="exceptions"] .report-section:not(.report-analytics):not(.report-exceptions),
    #reportPdfContent[data-report-type="detailed"] .report-section:not(.report-detailed) {
        display: none !important;
    }

    #reportPdfContent[data-report-type="daily"] [data-report-chart="schedule"],
    #reportPdfContent[data-report-type="daily"] [data-report-chart="student"],
    #reportPdfContent[data-report-type="schedule"] [data-report-chart="trend"],
    #reportPdfContent[data-report-type="schedule"] [data-report-chart="status"],
    #reportPdfContent[data-report-type="schedule"] [data-report-chart="student"],
    #reportPdfContent[data-report-type="student"] [data-report-chart="trend"],
    #reportPdfContent[data-report-type="student"] [data-report-chart="status"],
    #reportPdfContent[data-report-type="student"] [data-report-chart="schedule"],
    #reportPdfContent[data-report-type="exceptions"] [data-report-chart="trend"],
    #reportPdfContent[data-report-type="exceptions"] [data-report-chart="schedule"],
    #reportPdfContent[data-report-type="exceptions"] [data-report-chart="student"] {
        display: none !important;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        min-width: 0;
    }

    .section-icon {
        color: #e87924;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        line-height: 1;
        flex-shrink: 0;
    }

    .section-heading h3 {
        font-size: 18px;
        font-weight: 750;
        margin: 0;
        color: #172033;
    }

    .section-heading p {
        font-size: 13.5px;
        color: #64748b;
        margin: 3px 0 0;
        line-height: 1.5;
    }

    .result-count {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin-left: auto;
        white-space: nowrap;
    }

    .filter-grid {
        display: grid;
        grid-template-columns:
            minmax(180px, 1.4fr)
            minmax(180px, 1.2fr)
            repeat(2, minmax(145px, 1fr))
            auto;
        align-items: end;
        gap: 14px;
    }

    .filter-field {
        min-width: 0;
    }

    .filter-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .filter-field input,
    .filter-field select {
        width: 100%;
        height: 44px;
        border: 1px solid #dbe1e8;
        border-radius: 9px;
        padding: 0 13px;
        font-size: 13.5px;
        color: #334155;
        background: #fff;
        outline: none;
    }

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: #e87924;
        box-shadow: 0 0 0 3px rgba(232,121,36,.12);
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .btn-orange,
    .btn-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 0 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s;
    }

    .btn-orange {
        color: #fff;
        background: #e87924;
    }

    .btn-orange:hover {
        background: #d96816;
        color: #fff;
    }

    .btn-light {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-light:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .report-toolbar {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }

    .report-toolbar .btn {
        min-height: 41px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .report-toolbar .btn-pdf {
        color: #fff;
        background: #e87924;
        border: 1px solid #e87924;
    }

    .report-toolbar .btn-pdf:hover {
        color: #fff;
        background: #d96816;
        border-color: #d96816;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .summary-card {
        padding: 18px 20px;
        margin: 0;
        min-width: 0;
        height: 100%;
    }

    .summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .summary-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 650;
    }

    .summary-value {
        color: #172033;
        font-size: 28px;
        font-weight: 750;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .summary-note {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .summary-icon {
        font-size: 21px;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(290px, .9fr);
        gap: 15px;
    }

    .charts-grid-equal {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    #reportPdfContent[data-report-type="schedule"] .charts-grid-equal,
    #reportPdfContent[data-report-type="student"] .charts-grid-equal,
    #reportPdfContent[data-report-type="exceptions"] .charts-grid {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .chart-card {
        padding: 20px 21px;
        min-width: 0;
    }

    .chart-card-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .chart-card-heading h4 {
        font-size: 15px;
        font-weight: 750;
        margin: 0;
        color: #172033;
    }

    .chart-card-heading p {
        font-size: 12.5px;
        color: #64748b;
        margin: 4px 0 0;
        line-height: 1.45;
    }

    .chart-wrap {
        height: 285px;
        position: relative;
        width: 100%;
    }

    .chart-wrap.compact {
        height: 250px;
    }

    .chart-wrap canvas,
    .chart-wrap img {
        max-width: 100%;
    }

    .table-wrap {
        overflow-x: auto;
        width: 100%;
        border-radius: 9px;
    }

    .audit-table {
        width: 100%;
        min-width: 920px;
        border-collapse: collapse;
        table-layout: auto;
        white-space: nowrap;
        margin: 0;
    }

    .audit-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 750;
        padding: 13px 12px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .audit-table td {
        padding: 13.5px 12px;
        font-size: 13px;
        color: #475569;
        border-bottom: 1px solid #edf0f4;
        vertical-align: middle;
    }

    .audit-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .audit-table tbody tr:hover {
        background: #fffaf5;
    }

    .audit-table .empty-row td {
        padding: 0;
        border-bottom: 0;
    }

    .primary-cell {
        font-weight: 750;
        color: #172033 !important;
    }

    .sub-text {
        display: block;
        color: #94a3b8;
        font-size: 11.5px;
        margin-top: 3px;
        font-weight: 400;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-success {
        color: #198754;
        background: rgba(25,135,84,.10);
    }

    .status-warning {
        color: #a66a00;
        background: rgba(255,193,7,.16);
    }

    .status-danger {
        color: #dc3545;
        background: rgba(220,53,69,.10);
    }

    .status-info {
        color: #087990;
        background: rgba(13,202,240,.12);
    }

    .status-secondary {
        color: #6c757d;
        background: rgba(108,117,125,.12);
    }

    .rate {
        font-weight: 750;
    }

    .rate-good {
        color: #198754;
    }

    .rate-average {
        color: #d08a00;
    }

    .rate-low {
        color: #dc3545;
    }

    .report-progress {
        height: 9px;
        border-radius: 20px;
        background: #edf0f3;
        overflow: hidden;
        min-width: 90px;
    }

    .report-progress span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: var(--bar-color, #e87924);
    }

    .empty-state {
        min-height: 170px;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 30px 20px !important;
        color: #64748b;
        box-sizing: border-box;
        white-space: normal;
    }

    .empty-state i {
        display: block;
        font-size: 32px;
        color: #cbd5e1;
        margin-bottom: 10px;
        line-height: 1;
    }

    .empty-state-title {
        font-size: 15px;
        font-weight: 750;
        color: #334155;
        margin: 0 0 5px;
    }

    .empty-state-text {
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
        max-width: 400px;
        color: #888;
    }

    .report-footnote {
        margin-top: 12px;
        color: #94a3b8;
        font-size: 12px;
        text-align: right;
    }

    @media(max-width: 1200px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media(max-width: 900px) {
        .charts-grid,
        .charts-grid-equal {
            grid-template-columns: 1fr;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 767px) {
        .management-hero {
            padding: 20px;
        }

        .hero-icon {
            font-size: 28px;
        }

        .management-hero h2 {
            font-size: 21px;
        }

        .management-card,
        .management-card.p-0,
        .chart-card {
            padding: 16px !important;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            grid-column: auto;
        }

        .filter-actions .btn-orange,
        .filter-actions .btn-light {
            flex: 1;
        }

        .section-heading {
            flex-wrap: wrap;
        }

        .result-count {
            width: 100%;
            margin-left: 36px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .summary-card {
            padding: 14px;
        }

        .summary-value {
            font-size: 23px;
        }

        .chart-wrap {
            height: 235px;
        }

        .report-toolbar {
            width: 100%;
        }
    }

    .pdf-export {
        width: 1060px !important;
        max-width: 1060px !important;
        min-width: 1060px !important;
        margin: 0 !important;
        padding: 18px !important;
        background: #ffffff !important;
        color: #172033 !important;
        box-sizing: border-box !important;
    }

    .pdf-export .management-page {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        color: #334155 !important;
    }

    .pdf-export .report-section {
        width: 100% !important;
        margin: 0 0 12px !important;
        break-inside: auto !important;
        page-break-inside: auto !important;
    }

    .pdf-export .management-card {
        width: 100% !important;
        padding: 14px 16px !important;
        margin-bottom: 10px !important;
        overflow: visible !important;
        border: 1px solid #dbe1e8 !important;
        border-radius: 9px !important;
        background: #ffffff !important;
        box-shadow: none !important;
    }

    .pdf-export .section-heading {
        margin-bottom: 11px !important;
        break-after: avoid !important;
        page-break-after: avoid !important;
    }

    .pdf-export .summary-grid {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 8px !important;
    }

    .pdf-export .summary-card,
    .pdf-export .chart-card {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
        box-shadow: none !important;
    }

    .pdf-export .chart-card {
        padding: 12px 14px !important;
    }

    .pdf-export .charts-grid {
        display: grid !important;
        grid-template-columns: 1.4fr .9fr !important;
        gap: 10px !important;
    }

    .pdf-export .charts-grid-equal {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 10px !important;
        margin-top: 10px !important;
    }

    .pdf-export .chart-wrap {
        height: 205px !important;
    }

    .pdf-export .chart-wrap.compact {
        height: 185px !important;
    }

    .pdf-export .table-wrap {
        width: 100% !important;
        overflow: visible !important;
        border-radius: 0 !important;
    }

    .pdf-export .audit-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: auto !important;
        white-space: normal !important;
        border-collapse: collapse !important;
        font-size: 11px !important;
    }

    .pdf-export .audit-table thead {
        display: table-header-group !important;
    }

    .pdf-export .audit-table th {
        padding: 8px 7px !important;
        font-size: 9px !important;
        line-height: 1.25 !important;
        white-space: normal !important;
        vertical-align: top !important;
    }

    .pdf-export .audit-table td {
        padding: 8px 7px !important;
        font-size: 10px !important;
        line-height: 1.3 !important;
        vertical-align: top !important;
    }

    .pdf-export .audit-table tr {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    .pdf-export .audit-table th,
    .pdf-export .audit-table td {
        white-space: normal !important;
        overflow-wrap: anywhere !important;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 9mm;
        }

        html,
        body {
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
            background: #fff !important;
        }

        body {
            color: #172033 !important;
            font-size: 10.5px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        nav,
        aside,
        .navbar,
        .sidebar,
        .app-sidebar,
        .app-header,
        .top-bar,
        .topbar,
        .main-sidebar,
        .management-breadcrumb,
        .management-filters,
        .report-toolbar,
        .no-print,
        .no-pdf,
        [data-html2canvas-ignore="true"],
        .btn,
        .btn-close {
            display: none !important;
        }

        #app,
        .app,
        .app-wrapper,
        .app-content,
        .main-content,
        .content-wrapper,
        .page-content,
        .container,
        .container-fluid,
        main,
        article {
            display: block !important;
            position: static !important;
            width: 100% !important;
            max-width: none !important;
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .management-page,
        #reportPdfContent {
            display: block !important;
            position: static !important;
            width: 100% !important;
            max-width: none !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        .management-hero {
            display: block !important;
            width: 100% !important;
            margin: 0 0 10px !important;
            padding: 15px 18px !important;
            border-radius: 8px !important;
            background: #172033 !important;
            color: #fff !important;
            break-after: avoid !important;
            page-break-after: avoid !important;
        }

        .management-hero h2 {
            font-size: 18px !important;
        }

        .management-hero p {
            font-size: 10.5px !important;
        }

        .hero-icon {
            font-size: 25px !important;
        }

        .report-section {
            display: block !important;
            position: static !important;
            width: 100% !important;
            margin: 8px 0 0 !important;
            padding: 0 !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            break-before: auto !important;
            page-break-before: auto !important;
        }

        .management-card,
        .management-card.p-0 {
            display: block !important;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            overflow: visible !important;
            padding: 12px 14px !important;
            margin: 0 0 9px !important;
            border: 1px solid #dbe1e8 !important;
            border-radius: 7px !important;
            box-shadow: none !important;
            background: #fff !important;
            break-inside: auto !important;
            page-break-inside: auto !important;
        }

        .section-heading {
            display: flex !important;
            margin: 0 0 9px !important;
            padding: 0 !important;
            break-after: avoid !important;
            page-break-after: avoid !important;
        }

        .section-heading h3 {
            font-size: 13.5px !important;
        }

        .section-heading p {
            font-size: 9.5px !important;
        }

        .section-icon {
            font-size: 18px !important;
        }

        .result-count {
            font-size: 9.5px !important;
        }

        .summary-grid {
            display: grid !important;
            grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            gap: 7px !important;
        }

        .summary-card {
            padding: 9px 11px !important;
            margin: 0 !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 6px !important;
            box-shadow: none !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .summary-label {
            font-size: 9.5px !important;
        }

        .summary-value {
            font-size: 20px !important;
        }

        .summary-note {
            font-size: 8.5px !important;
        }

        .summary-icon {
            font-size: 16px !important;
        }

        .charts-grid {
            display: grid !important;
            grid-template-columns: 1.4fr .9fr !important;
            gap: 8px !important;
        }

        .charts-grid-equal {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-top: 8px !important;
        }

        .chart-card {
            display: block !important;
            padding: 10px 12px !important;
            margin: 0 !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 6px !important;
            box-shadow: none !important;
            background: #fff !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .chart-card-heading {
            margin-bottom: 8px !important;
        }

        .chart-card-heading h4 {
            font-size: 11px !important;
        }

        .chart-card-heading p {
            font-size: 8.5px !important;
        }

        .chart-wrap {
            height: 180px !important;
            min-height: 0 !important;
            width: 100% !important;
        }

        .chart-wrap.compact {
            height: 165px !important;
        }

        .chart-wrap canvas,
        .chart-wrap img {
            max-width: 100% !important;
            max-height: 100% !important;
        }

        .report-progress {
            height: 7px !important;
        }

        .table-wrap {
            display: block !important;
            width: 100% !important;
            overflow: visible !important;
            height: auto !important;
        }

        .audit-table {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: auto !important;
            white-space: normal !important;
            border-collapse: collapse !important;
            font-size: 8.5px !important;
        }

        .audit-table thead {
            display: table-header-group !important;
        }

        .audit-table tfoot {
            display: table-footer-group !important;
        }

        .audit-table tr {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .audit-table th {
            padding: 6px 6px !important;
            font-size: 8px !important;
            background: #f1f5f9 !important;
            color: #334155 !important;
            white-space: normal !important;
            border: 1px solid #dbe1e8 !important;
        }

        .audit-table td {
            padding: 6px 6px !important;
            font-size: 8.5px !important;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
            border: 1px solid #e5e7eb !important;
        }

        .status-pill {
            padding: 3px 6px !important;
            font-size: 7.5px !important;
            white-space: normal !important;
        }

        .empty-state {
            min-height: 80px !important;
            padding: 12px !important;
        }

        .empty-state i {
            font-size: 22px !important;
            margin-bottom: 5px !important;
        }

        .empty-state-title {
            font-size: 10.5px !important;
        }

        .empty-state-text {
            font-size: 8.5px !important;
        }

        .report-footnote {
            font-size: 8.5px !important;
            margin-top: 8px !important;
        }

        * {
            max-height: none !important;
            text-shadow: none !important;
        }

        .management-page,
        #reportPdfContent,
        .report-section,
        .management-card,
        .table-wrap {
            overflow: visible !important;
        }

        a {
            color: inherit !important;
            text-decoration: none !important;
        }

        body .management-page .management-filters {
            display: none !important;
        }
    }
</style>

<div class="management-page">

    <div class="management-card management-filters no-print" data-html2canvas-ignore="true">

        <div class="section-heading">
            <div class="section-icon">
                <i class="bi bi-funnel"></i>
            </div>

            <div>
                <h3>Find Reports</h3>
                <p>Select the class schedule, report category, and reporting period.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.index') }}">
            <div class="filter-grid">

                <div class="filter-field">
                    <label for="schedule_id">Class / Schedule</label>

                    <select name="schedule_id" id="schedule_id" class="sched">
                        <option value="">All Classes and Schedules</option>

                        @foreach($report['available_schedules'] ?? [] as $schedule)
                            <option
                                value="{{ $schedule->id }}"
                                @selected((int)($filters['schedule_id'] ?? 0) === (int)$schedule->id)
                            >
                                {{ $schedule->name }}
                                —
                                {{ $schedule->classroom ?: 'No Classroom' }}
                                ({{ $schedule->course ?: 'Course not set' }}
                                /
                                {{ $schedule->year_level ?: 'Year not set' }}
                                {{ $schedule->section ?: '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="report_type">Report Type</label>

                    <select name="report_type" id="report_type">
                        @foreach($reportTypes as $key => $label)
                            <option value="{{ $key }}" @selected($reportType === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="date_from">Date From</label>
                    <input type="date" name="date_from" id="date_from" value="{{ $dateFrom }}" required>
                </div>

                <div class="filter-field">
                    <label for="date_to">Date To</label>
                    <input type="date" name="date_to" id="date_to" value="{{ $dateTo }}" required>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-orange">
                        <i class="bi bi-search me-1"></i>
                        Apply
                    </button>

                    <a href="{{ route('reports.index') }}" class="btn-light">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    <div
        id="reportPdfContent"
        data-report-type="{{ $report['active_section'] ?? $reportType }}"
    >

        <div class="management-hero">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                <div class="hero-heading">
                    <div class="hero-icon">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>

                    <div>
                        <h2>Reports and Analytics</h2>
                        <p>
                            Review attendance performance, class summaries,
                            and student attendance records.
                        </p>
                    </div>
                </div>

                <div class="report-toolbar no-print" data-html2canvas-ignore="true">

                    <a href="{{ $exportUrl }}" class="btn btn-light px-3 py-2">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                        Export CSV
                    </a>

                    <button type="button" id="printReport" class="btn btn-light px-3 py-2">
                        <i class="bi bi-printer me-1"></i>
                        Print
                    </button>

                    <button type="button" id="downloadReportPdf" class="btn btn-pdf px-3 py-2">
                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        Download PDF
                    </button>

                </div>
            </div>
        </div>

        <div class="management-breadcrumb mb-4" style="font-size:13.5px;color:#64748b">
            <i class="bi bi-house-door me-1"></i>
            Dashboard
            <i class="bi bi-chevron-right mx-2"></i>
            <span class="fw-semibold" style="color:#172033">Reports and Analytics</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger no-print" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="report-section report-summary">
            <div class="management-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>

                    <div>
                        <h3>Attendance Overview</h3>
                        <p>
                            {{ \Carbon\Carbon::parse($dateFrom)->format('M d, Y') }}
                            to
                            {{ \Carbon\Carbon::parse($dateTo)->format('M d, Y') }}
                        </p>
                    </div>

                    <span class="result-count">
                        {{ number_format($summary['sessions'] ?? 0) }} schedule-date sessions
                    </span>
                </div>

                @php
                    $summaryCards = [
                        ['Expected Students', $summary['total'] ?? 0, 'bi-people', '#64748b', 'Assigned student-session entries'],
                        ['Present', $summary['present'] ?? 0, 'bi-check-circle', '#16a34a', 'On-time attendance records'],
                        ['Late', $summary['late'] ?? 0, 'bi-clock-history', '#d97706', 'Late attendance records'],
                        ['Absent', $summary['absent'] ?? 0, 'bi-x-circle', '#dc2626', 'Absent in completed sessions'],
                        ['Excused', $summary['excused'] ?? 0, 'bi-file-earmark-check', '#0284c7', 'Approved absences'],
                        ['Attendance Rate', number_format($summary['attendance_rate'] ?? 0, 1).' %', 'bi-graph-up-arrow', '#e87924', 'Overall attendance performance'],
                    ];
                @endphp

                <div class="summary-grid">
                    @foreach($summaryCards as $card)
                        <div class="summary-card">
                            <div class="summary-top">
                                <div class="summary-label">{{ $card[0] }}</div>
                                <i class="bi {{ $card[2] }} summary-icon" style="color:{{ $card[3] }}"></i>
                            </div>

                            <div class="summary-value">
                                {{ is_numeric($card[1]) ? number_format($card[1]) : $card[1] }}
                            </div>

                            <div class="summary-note">{{ $card[4] }}</div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <section class="report-section report-analytics">
            <div class="management-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>

                    <div>
                        <h3>Attendance Analytics</h3>
                        <p>Visual analysis of attendance patterns for the selected filters.</p>
                    </div>

                    <span class="result-count">
                        All charts reflect the selected class and date range
                    </span>
                </div>

                <div class="charts-grid">

                    <div class="chart-card" data-report-chart="trend">
                        <div class="chart-card-heading">
                            <div>
                                <h4>Attendance Trend</h4>
                                <p>Daily attendance distribution by status.</p>
                            </div>

                            <i class="bi bi-bar-chart-line" style="font-size:21px;color:#e87924"></i>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="attendanceTrendChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card" data-report-chart="status">
                        <div class="chart-card-heading">
                            <div>
                                <h4>Attendance Status Distribution</h4>
                                <p>Share of each attendance status in the selected period.</p>
                            </div>

                            <i class="bi bi-pie-chart" style="font-size:21px;color:#e87924"></i>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="attendanceStatusChart"></canvas>
                        </div>
                    </div>

                </div>

                <div class="charts-grid-equal">

                    <div class="chart-card" data-report-chart="schedule">
                        <div class="chart-card-heading">
                            <div>
                                <h4>Schedule Attendance Performance</h4>
                                <p>Attendance rate by class schedule.</p>
                            </div>

                            <i class="bi bi-calendar2-week" style="font-size:20px;color:#e87924"></i>
                        </div>

                        <div class="chart-wrap compact">
                            <canvas id="schedulePerformanceChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card" data-report-chart="student">
                        <div class="chart-card-heading">
                            <div>
                                <h4>Student Attendance Performance</h4>
                                <p>Attendance rate for students with recorded schedule sessions.</p>
                            </div>

                            <i class="bi bi-people" style="font-size:20px;color:#e87924"></i>
                        </div>

                        <div class="chart-wrap compact">
                            <canvas id="studentPerformanceChart"></canvas>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <section class="report-section report-breakdown">
            <div class="management-card">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-list-check"></i>
                    </div>

                    <div>
                        <h3>Attendance Breakdown</h3>
                        <p>Count and percentage of each attendance status.</p>
                    </div>
                </div>

                @php
                    $breakdownItems = [
                        ['Present', $summary['present'] ?? 0, '#16a34a'],
                        ['Late', $summary['late'] ?? 0, '#d97706'],
                        ['Absent', $summary['absent'] ?? 0, '#dc2626'],
                        ['Excused', $summary['excused'] ?? 0, '#0284c7'],
                        ['Not Yet Scanned', $summary['not_scanned'] ?? 0, '#94a3b8'],
                    ];

                    $breakdownTotal = max(1, (int) ($summary['total'] ?? 0));
                @endphp

                @foreach($breakdownItems as $item)
                    @php
                        $percentage = round(($item[1] / $breakdownTotal) * 100, 1);
                    @endphp

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:140px;font-size:13px;font-weight:650;color:#475569">
                            {{ $item[0] }}
                        </div>

                        <div class="report-progress flex-grow-1">
                            <span style="width:{{ $percentage }}%;--bar-color:{{ $item[2] }}"></span>
                        </div>

                        <div class="text-end" style="width:120px;font-size:13px">
                            <strong>{{ number_format($item[1]) }}</strong>
                            <span class="text-muted">({{ $percentage }}%)</span>
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between border-top pt-3 mt-3" style="font-size:13px;color:#64748b">
                    <span>Completed sessions</span>
                    <strong>{{ number_format($summary['completed_sessions'] ?? 0) }}</strong>
                </div>

                <div class="d-flex justify-content-between mt-2" style="font-size:13px;color:#64748b">
                    <span>In-progress sessions</span>
                    <strong>{{ number_format($summary['active_sessions'] ?? 0) }}</strong>
                </div>

            </div>
        </section>

        <section class="report-section report-schedule">
            <div class="management-card p-0">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-calendar2-week"></i>
                    </div>

                    <div>
                        <h3>Schedule and Classroom Analytics</h3>
                        <p>Attendance performance grouped by class schedule.</p>
                    </div>

                    <span class="result-count">
                        {{ number_format($schedules->count()) }} schedule(s)
                    </span>
                </div>

                <div class="table-wrap">
                    <table class="audit-table">
                        <thead>
                            <tr>
                                <th>Schedule</th>
                                <th>Classroom</th>
                                <th>Course</th>
                                <th>Year / Section</th>
                                <th>Sessions</th>
                                <th>Expected</th>
                                <th>Present</th>
                                <th>Late</th>
                                <th>Absent</th>
                                <th>Excused</th>
                                <th>Rate</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($schedules as $item)
                                <tr>
                                    <td class="primary-cell">{{ $item['schedule_name'] }}</td>
                                    <td>{{ $item['classroom'] }}</td>
                                    <td>{{ $item['course'] }}</td>
                                    <td>{{ $item['year_level'] }} / {{ $item['section'] }}</td>
                                    <td>{{ number_format($item['sessions']) }}</td>
                                    <td>{{ number_format($item['total']) }}</td>
                                    <td>{{ number_format($item['present']) }}</td>
                                    <td>{{ number_format($item['late']) }}</td>
                                    <td>{{ number_format($item['absent']) }}</td>
                                    <td>{{ number_format($item['excused']) }}</td>
                                    <td>
                                        <span class="rate {{ $item['attendance_rate'] >= 85 ? 'rate-good' : ($item['attendance_rate'] >= 70 ? 'rate-average' : 'rate-low') }}">
                                            {{ number_format($item['attendance_rate'], 1) }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="11">
                                        <div class="empty-state">
                                            <i class="bi bi-calendar-x"></i>
                                            <h4 class="empty-state-title">No Schedule Data</h4>
                                            <p class="empty-state-text">
                                                No attendance sessions were found for the selected filters.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </section>

        <section class="report-section report-student">
            <div class="management-card p-0">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <div>
                        <h3>Student Attendance Summary</h3>
                        <p>Student-level attendance performance ordered by attendance rate.</p>
                    </div>

                    <span class="result-count">Up to 20 students</span>
                </div>

                <div class="table-wrap">
                    <table class="audit-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Sessions</th>
                                <th>Present</th>
                                <th>Late</th>
                                <th>Absent</th>
                                <th>Excused</th>
                                <th>Not Scanned</th>
                                <th>Rate</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td class="primary-cell">{{ $student['student_id'] }}</td>
                                    <td>{{ $student['student_name'] }}</td>
                                    <td>{{ $student['course'] }}</td>
                                    <td>{{ $student['year_level'] }}</td>
                                    <td>{{ number_format($student['total']) }}</td>
                                    <td>{{ number_format($student['present']) }}</td>
                                    <td>{{ number_format($student['late']) }}</td>
                                    <td>{{ number_format($student['absent']) }}</td>
                                    <td>{{ number_format($student['excused']) }}</td>
                                    <td>{{ number_format($student['not_scanned']) }}</td>
                                    <td>
                                        <span class="rate {{ $student['attendance_rate'] >= 85 ? 'rate-good' : ($student['attendance_rate'] >= 70 ? 'rate-average' : 'rate-low') }}">
                                            {{ number_format($student['attendance_rate'], 1) }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="11">
                                        <div class="empty-state">
                                            <i class="bi bi-people"></i>
                                            <h4 class="empty-state-title">No Student Summary</h4>
                                            <p class="empty-state-text">
                                                No student attendance data is available for this period.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </section>

        <section class="report-section report-daily">
            <div class="management-card p-0">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div>
                        <h3>Daily Attendance Report</h3>
                        <p>Daily totals across the selected class schedules.</p>
                    </div>

                    <span class="result-count">
                        {{ number_format($daily->count()) }} day(s)
                    </span>
                </div>

                <div class="table-wrap">
                    <table class="audit-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Present</th>
                                <th>Late</th>
                                <th>Absent</th>
                                <th>Excused</th>
                                <th>Not Yet Scanned</th>
                                <th>Total Entries</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($daily as $day)
                                @php
                                    $dayTotal =
                                        $day['present'] +
                                        $day['late'] +
                                        $day['absent'] +
                                        $day['excused'] +
                                        $day['not_scanned'];
                                @endphp

                                <tr>
                                    <td class="primary-cell">
                                        {{ \Carbon\Carbon::parse($day['date'])->format('M d, Y') }}
                                    </td>
                                    <td>{{ number_format($day['present']) }}</td>
                                    <td>{{ number_format($day['late']) }}</td>
                                    <td>{{ number_format($day['absent']) }}</td>
                                    <td>{{ number_format($day['excused']) }}</td>
                                    <td>{{ number_format($day['not_scanned']) }}</td>
                                    <td class="fw-bold">{{ number_format($dayTotal) }}</td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="bi bi-calendar-x"></i>
                                            <h4 class="empty-state-title">No Daily Attendance Data</h4>
                                            <p class="empty-state-text">
                                                No attendance sessions were found for this period.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </section>

        <section class="report-section report-exceptions">
            <div class="management-card p-0">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                    <div>
                        <h3>Absence and Lateness Report</h3>
                        <p>Late, absent, and approved-excused attendance entries requiring administrative review.</p>
                    </div>

                    <span class="result-count">
                        {{ number_format($exceptionRows->count()) }} record(s)
                    </span>
                </div>

                <div class="table-wrap">
                    <table class="audit-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Class / Schedule</th>
                                <th>Classroom</th>
                                <th>Status</th>
                                <th>Time In</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($exceptionRows as $row)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($row['date'])->format('M d, Y') }}</td>
                                    <td class="primary-cell">{{ $row['student_id'] }}</td>
                                    <td>{{ $row['student_name'] }}</td>
                                    <td>{{ $row['schedule_name'] }}</td>
                                    <td>{{ $row['classroom'] }}</td>
                                    <td>
                                        <span class="status-pill status-{{ $statusClasses[$row['status']] ?? 'secondary' }}">
                                            {{ $row['status'] }}
                                        </span>
                                    </td>
                                    <td>{{ $row['time_in'] }}</td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="bi bi-check2-circle"></i>
                                            <h4 class="empty-state-title">No Exceptions Found</h4>
                                            <p class="empty-state-text">
                                                No late, absent, or excused records were found for the selected period.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </section>

        <section class="report-section report-detailed">
            <div class="management-card p-0">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-table"></i>
                    </div>

                    <div>
                        <h3>Detailed Attendance Report</h3>
                        <p>Student attendance status for every schedule and date in the selected period.</p>
                    </div>

                    <span class="result-count">
                        {{ number_format($rows->count()) }} student-session entries
                    </span>
                </div>

                <div class="table-wrap">
                    <table class="audit-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Schedule</th>
                                <th>Classroom</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Status</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Duration</th>
                                <th>Session</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($rows->take(100) as $row)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($row['date'])->format('M d, Y') }}</td>
                                    <td class="primary-cell">{{ $row['schedule_name'] }}</td>
                                    <td>{{ $row['classroom'] }}</td>
                                    <td>{{ $row['student_id'] }}</td>
                                    <td>{{ $row['student_name'] }}</td>
                                    <td>
                                        <span class="status-pill status-{{ $statusClasses[$row['status']] ?? 'secondary' }}">
                                            {{ $row['status'] }}
                                        </span>
                                    </td>
                                    <td>{{ $row['time_in'] }}</td>
                                    <td>{{ $row['time_out'] }}</td>
                                    <td>
                                        {{ ($row['duration_minutes'] ?? '—') === '—' ? '—' : $row['duration_minutes'].' min' }}
                                    </td>
                                    <td>
                                        <span class="status-pill status-{{ ($row['session_status'] ?? '') === 'Completed' ? 'success' : 'secondary' }}">
                                            {{ $row['session_status'] ?? '—' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="10">
                                        <div class="empty-state">
                                            <i class="bi bi-clipboard-x"></i>
                                            <h4 class="empty-state-title">No Attendance Records</h4>
                                            <p class="empty-state-text">
                                                No attendance records were found for the selected filters.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($rows->count() > 100)
                    <div class="report-footnote">
                        Showing the latest 100 entries on screen.
                        Export CSV to get the complete report.
                    </div>
                @endif

            </div>
        </section>

        <section class="report-section report-history">
            <div class="management-card p-0">

                <div class="section-heading">
                    <div class="section-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div>
                        <h3>Recent Saved Attendance Records</h3>
                        <p>Latest attendance entries stored in the attendance database.</p>
                    </div>

                    <span class="result-count">Latest 30 records</span>
                </div>

                <div class="table-wrap">
                    <table class="audit-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Duration</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($history as $record)
                                @php
                                    $recordStatus = match (strtolower((string) $record->status)) {
                                        'present' => 'Present',
                                        'late' => 'Late',
                                        'absent' => 'Absent',
                                        'excused' => 'Excused',
                                        default => ucfirst((string) $record->status),
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        {{ $record->attendance_date
                                            ? \Carbon\Carbon::parse($record->attendance_date)->format('M d, Y')
                                            : '—' }}
                                    </td>

                                    <td class="primary-cell">
                                        {{ trim(($record->student?->first_name ?? '').' '.($record->student?->last_name ?? '')) ?: 'Student unavailable' }}

                                        <span class="sub-text">
                                            {{ $record->student?->student_id ?? 'Student unavailable' }}
                                        </span>
                                    </td>

                                    <td>{{ $record->schedule?->name ?? 'Schedule unavailable' }}</td>

                                    <td>
                                        <span class="status-pill status-{{ $statusClasses[$recordStatus] ?? 'secondary' }}">
                                            {{ $recordStatus }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $record->time_in
                                            ? \Carbon\Carbon::parse($record->time_in)->format('h:i A')
                                            : '—' }}
                                    </td>

                                    <td>
                                        {{ $record->time_out
                                            ? \Carbon\Carbon::parse($record->time_out)->format('h:i A')
                                            : '—' }}
                                    </td>

                                    <td>
                                        {{ $record->duration_minutes !== null
                                            ? number_format($record->duration_minutes).' min'
                                            : '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="bi bi-clock-history"></i>
                                            <h4 class="empty-state-title">No Saved Attendance Records</h4>
                                            <p class="empty-state-text">
                                                No saved attendance records were found for the selected date range.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </section>

        <div class="report-footnote">
            Generated on {{ now('Asia/Manila')->format('F d, Y h:i A') }}
            · Timezone: Asia/Manila
        </div>

    </div>

</div>
@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>

<script>
(function () {
    'use strict';

    function initializeReportCharts() {
        if (typeof Chart === 'undefined') {
            console.error('Chart.js could not be loaded.');
            return;
        }

        const daily = @json($daily->values());
        const scheduleRows = @json($schedules->take(12)->values());
        const studentRows = @json($students->take(12)->values());

        const statusLabels = @json($attendanceLabels);
        const statusValues = @json($attendanceValues);

        const palette = [
            '#16a34a',
            '#d97706',
            '#dc2626',
            '#0284c7',
            '#94a3b8'
        ];

        const commonLegend = {
            position: 'bottom',
            labels: {
                usePointStyle: true,
                pointStyle: 'circle',
                boxWidth: 9,
                boxHeight: 9,
                padding: 15,
                color: '#475569',
                font: {
                    size: 11.5,
                    weight: '600'
                }
            }
        };

        const commonTooltip = {
            backgroundColor: '#172033',
            padding: 12,
            cornerRadius: 8,
            titleColor: '#ffffff',
            bodyColor: '#e2e8f0',
            titleFont: {
                size: 12.5,
                weight: '700'
            },
            bodyFont: {
                size: 12
            }
        };

        function destroyExistingChart(canvasId) {
            const canvas = document.getElementById(canvasId);

            if (!canvas) {
                return null;
            }

            const reportSection = canvas.closest('.report-section');
            const chartCard = canvas.closest('[data-report-chart]');

            if (
                (reportSection && window.getComputedStyle(reportSection).display === 'none')
                || (chartCard && window.getComputedStyle(chartCard).display === 'none')
            ) {
                return null;
            }

            const existingChart = Chart.getChart(canvas);

            if (existingChart) {
                existingChart.destroy();
            }

            return canvas;
        }

        function formatDateLabel(value) {
            if (!value) {
                return '';
            }

            const date = new Date(value + 'T00:00:00');

            if (Number.isNaN(date.getTime())) {
                return value;
            }

            return date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric'
            });
        }

        const trendCanvas = destroyExistingChart('attendanceTrendChart');

        if (trendCanvas) {
            new Chart(trendCanvas, {
                type: 'bar',
                data: {
                    labels: daily.map(item => formatDateLabel(item.date ?? item.label)),
                    datasets: [
                        {
                            label: 'Present',
                            data: daily.map(item => Number(item.present ?? 0)),
                            backgroundColor: '#16a34a',
                            stack: 'attendance',
                            borderRadius: 4,
                            maxBarThickness: 36
                        },
                        {
                            label: 'Late',
                            data: daily.map(item => Number(item.late ?? 0)),
                            backgroundColor: '#d97706',
                            stack: 'attendance',
                            borderRadius: 4,
                            maxBarThickness: 36
                        },
                        {
                            label: 'Absent',
                            data: daily.map(item => Number(item.absent ?? 0)),
                            backgroundColor: '#dc2626',
                            stack: 'attendance',
                            borderRadius: 4,
                            maxBarThickness: 36
                        },
                        {
                            label: 'Excused',
                            data: daily.map(item => Number(item.excused ?? 0)),
                            backgroundColor: '#0284c7',
                            stack: 'attendance',
                            borderRadius: 4,
                            maxBarThickness: 36
                        },
                        {
                            label: 'Not Yet Scanned',
                            data: daily.map(item => Number(item.not_scanned ?? 0)),
                            backgroundColor: '#94a3b8',
                            stack: 'attendance',
                            borderRadius: 4,
                            maxBarThickness: 36
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: commonLegend,
                        tooltip: commonTooltip
                    },
                    scales: {
                        x: {
                            stacked: true,
                            grid: { display: false },
                            ticks: {
                                font: { size: 11.5 },
                                color: '#64748b'
                            }
                        },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                font: { size: 11.5 },
                                color: '#64748b'
                            },
                            grid: { color: 'rgba(148,163,184,.16)' }
                        }
                    }
                }
            });
        }

        const statusCanvas = destroyExistingChart('attendanceStatusChart');

        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: palette,
                        borderColor: '#fff',
                        borderWidth: 3,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: commonLegend,
                        tooltip: commonTooltip
                    }
                }
            });
        }

        const scheduleCanvas = destroyExistingChart('schedulePerformanceChart');

        if (scheduleCanvas) {
            new Chart(scheduleCanvas, {
                type: 'bar',
                data: {
                    labels: scheduleRows.map(item => item.schedule_name ?? 'Schedule'),
                    datasets: [{
                        label: 'Attendance Rate (%)',
                        data: scheduleRows.map(item => Number(item.attendance_rate ?? 0)),
                        backgroundColor: '#e87924',
                        borderRadius: 5,
                        maxBarThickness: 24
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: commonTooltip
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 11.5 },
                                color: '#64748b'
                            },
                            grid: { color: 'rgba(148,163,184,.16)' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 11.5, weight: '600' },
                                color: '#334155'
                            }
                        }
                    }
                }
            });
        }

        const studentCanvas = destroyExistingChart('studentPerformanceChart');

        if (studentCanvas) {
            new Chart(studentCanvas, {
                type: 'bar',
                data: {
                    labels: studentRows.map(item => item.student_name ?? 'Student'),
                    datasets: [{
                        label: 'Attendance Rate (%)',
                        data: studentRows.map(item => Number(item.attendance_rate ?? 0)),
                        backgroundColor: '#475569',
                        borderRadius: 5,
                        maxBarThickness: 24
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: commonTooltip
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 11.5 },
                                color: '#64748b'
                            },
                            grid: { color: 'rgba(148,163,184,.16)' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 11.5, weight: '600' },
                                color: '#334155'
                            }
                        }
                    }
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeReportCharts, { once: true });
    } else {
        initializeReportCharts();
    }
})();
</script>

<script>
(function () {
    'use strict';

    function initializeReportActions() {
        const printButton = document.getElementById('printReport');
        const pdfButton = document.getElementById('downloadReportPdf');
        const report = document.getElementById('reportPdfContent');

        if (!report) {
            console.error('Report content container was not found.');
            return;
        }

        function wait(milliseconds) {
            return new Promise(resolve => setTimeout(resolve, milliseconds));
        }

        async function waitForImages(container) {
            const images = Array.from(container.querySelectorAll('img'));

            await Promise.all(images.map(image => {
                if (image.complete) {
                    return Promise.resolve();
                }

                return new Promise(resolve => {
                    image.addEventListener('load', resolve, { once: true });
                    image.addEventListener('error', resolve, { once: true });
                });
            }));
        }

        function prepareReportClone() {
            const clone = report.cloneNode(true);

            clone.querySelectorAll(
                '.no-print, .no-pdf, .management-filters, .report-toolbar, [data-html2canvas-ignore="true"]'
            ).forEach(element => element.remove());

            const sourceCanvases = report.querySelectorAll('canvas');
            const cloneCanvases = clone.querySelectorAll('canvas');

            sourceCanvases.forEach((canvas, index) => {
                const targetCanvas = cloneCanvases[index];

                if (!targetCanvas) {
                    return;
                }

                try {
                    const dataUrl = canvas.toDataURL('image/png', 1.0);

                    if (!dataUrl || dataUrl === 'data:,') {
                        return;
                    }

                    const image = document.createElement('img');

                    image.src = dataUrl;
                    image.alt = 'Report chart';
                    image.style.display = 'block';
                    image.style.width = '100%';
                    image.style.height = '100%';
                    image.style.objectFit = 'contain';

                    targetCanvas.replaceWith(image);
                } catch (error) {
                    console.warn('Chart image conversion skipped:', error);
                }
            });

            return clone;
        }

        function setButtonLoading(button, message) {
            if (!button) {
                return null;
            }

            const originalLabel = button.innerHTML;

            button.disabled = true;
            button.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span>' + message;

            return originalLabel;
        }

        function restoreButton(button, originalLabel) {
            if (!button || originalLabel === null) {
                return;
            }

            button.disabled = false;
            button.innerHTML = originalLabel;
        }

        if (printButton) {
            printButton.addEventListener('click', function () {
                try {
                    window.print();
                } catch (error) {
                    console.error('Print dialog could not be opened:', error);
                    alert('Unable to open the print dialog. Please check your browser settings.');
                }
            });
        }

        if (pdfButton) {
            pdfButton.addEventListener('click', async function () {
                const originalLabel = setButtonLoading(pdfButton, 'Preparing PDF...');

                let wrapper = null;

                try {
                    if (typeof window.html2pdf === 'undefined') {
                        console.warn(
                            'PDF library is unavailable. Opening the browser print dialog as a PDF fallback.'
                        );
                        window.print();
                        return;
                    }

                    const from = @json($dateFrom);
                    const to = @json($dateTo);

                    const clone = prepareReportClone();
                    clone.classList.add('pdf-export');

                    wrapper = document.createElement('div');

                    wrapper.style.position = 'absolute';
                    wrapper.style.left = '0';
                    wrapper.style.top = (window.scrollY + 1) + 'px';
                    wrapper.style.width = '1060px';
                    wrapper.style.minWidth = '1060px';
                    wrapper.style.background = '#ffffff';
                    wrapper.style.zIndex = '99999';
                    wrapper.style.opacity = '1';
                    wrapper.style.visibility = 'visible';
                    wrapper.style.pointerEvents = 'none';

                    wrapper.appendChild(clone);
                    document.body.appendChild(wrapper);

                    await waitForImages(clone);
                    await wait(400);

                    const options = {
                        margin: [8, 8, 8, 8],
                        filename: `attendance-report-${from}-to-${to}.pdf`,
                        image: {
                            type: 'jpeg',
                            quality: 0.98
                        },
                        html2canvas: {
                            scale: 2,
                            useCORS: true,
                            allowTaint: true,
                            backgroundColor: '#ffffff',
                            logging: false,
                            scrollX: 0,
                            scrollY: 0,
                            windowWidth: 1060,
                            width: 1060
                        },
                        jsPDF: {
                            unit: 'mm',
                            format: 'a4',
                            orientation: 'landscape',
                            compress: true
                        },
                        pagebreak: {
                            mode: ['css'],
                            avoid: [
                                '.summary-card',
                                '.chart-card',
                                '.section-heading',
                                '.audit-table tr',
                                '.empty-state'
                            ]
                        }
                    };

                    await window.html2pdf()
                        .set(options)
                        .from(clone)
                        .save();

                } catch (error) {
                    console.error('PDF generation failed:', error);

                    alert(
                        'Unable to generate the PDF. ' +
                        (error.message || 'Please check the browser console for details.')
                    );

                } finally {
                    if (wrapper && wrapper.parentNode) {
                        wrapper.parentNode.removeChild(wrapper);
                    }

                    restoreButton(pdfButton, originalLabel);
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeReportActions, { once: true });
    } else {
        initializeReportActions();
    }
})();
</script>

@endpush
