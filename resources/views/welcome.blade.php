<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Pertambangan - Dinas ESDM">
    <title>Mining Sentinel — Sistem Informasi Pertambangan</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets (Tailwind CSS 4.0) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <style>
        /* ── Base ── */
        :root {
            --fi-primary: #10b981;
            --fi-danger: #f43f5e;
            --fi-warning: #f59e0b;
            --fi-gray-50: #f8fafc;
            --fi-gray-100: #f1f5f9;
            --fi-gray-200: #e2e8f0;
            --fi-gray-300: #cbd5e1;
            --fi-gray-400: #94a3b8;
            --fi-gray-500: #64748b;
            --fi-gray-600: #475569;
            --fi-gray-700: #334155;
            --fi-gray-800: #1e293b;
            --fi-gray-900: #0f172a;
            --fi-sidebar-width: 320px;
            --fi-radius: 0.75rem;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
            overflow: hidden;
            height: 100vh;
            width: 100vw;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ── Marker Styles ── */
        .fi-marker {
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.25));
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fi-marker:hover {
            transform: scale(1.15);
            z-index: 1000 !important;
        }

        .fi-marker-outer {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid rgba(0,0,0,0.08); /* Distinct border */
            position: relative;
        }

        .fi-marker-inner {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }

        .fi-marker-inner.legal { background-color: var(--fi-primary); }
        .fi-marker-inner.illegal { background-color: var(--fi-danger); }

        .fi-marker-inner svg {
            width: 14px;
            height: 14px;
        }

        /* ── Pulse Effect for Illegal ── */
        .fi-marker-inner.illegal::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.4);
            animation: pulse-danger 2.5s infinite;
        }

        @keyframes pulse-danger {
            0% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.6); }
            70% { box-shadow: 0 0 0 12px rgba(244, 63, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0); }
        }

        /* ── Navbar (Filament-style topbar) ── */
        .fi-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 56px;
            background: #ffffff;
            border-bottom: 1px solid var(--fi-gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1rem;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        .fi-topbar-brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-weight: 700;
            font-size: 1rem;
            color: var(--fi-gray-800);
        }

        .fi-topbar-brand-icon {
            width: 32px;
            height: 32px;
            background: var(--fi-primary);
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fi-topbar-nav {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .fi-topbar-nav a {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--fi-gray-500);
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.15s;
        }

        .fi-topbar-nav a:hover,
        .fi-topbar-nav a.active {
            color: var(--fi-gray-800);
            background: var(--fi-gray-100);
        }

        .fi-topbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #ffffff;
            background: var(--fi-primary);
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
            box-shadow: 0 1px 2px rgba(16, 185, 129, 0.3);
        }

        .fi-topbar-btn:hover {
            background: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        .fi-topbar-btn.active-mode {
            background: var(--fi-danger) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(244, 63, 94, 0.3) !important;
        }

        .fi-topbar-btn.active-mode:hover {
            background: #e11d48 !important;
        }

        /* ── Full-screen Map ── */
        #map {
            position: fixed;
            top: 56px;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1;
        }

        /* ── Filter Sidebar (Filament card style) ── */
        .fi-sidebar {
            position: fixed;
            top: 72px;
            left: 16px;
            width: var(--fi-sidebar-width);
            z-index: 500;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s;
            max-height: calc(100vh - 160px); /* Ensure it doesn't cover legend at bottom */
            display: flex;
        }

        .fi-sidebar.hidden-panel {
            transform: translateX(calc(-1 * var(--fi-sidebar-width) - 32px));
            opacity: 0;
            pointer-events: none;
        }

        .fi-card {
            background: #ffffff;
            border: 1px solid var(--fi-gray-200);
            border-radius: var(--fi-radius);
            box-shadow: 0 1px 3px rgba(0,0,0,0.08), 0 4px 12px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            width: 100%;
            overflow: hidden;
        }

        .fi-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.875rem 1rem;
            border-bottom: 1px solid var(--fi-gray-200);
        }

        .fi-card-header-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--fi-gray-700);
        }

        .fi-card-body {
            padding: 1rem;
            overflow-y: auto;
            flex: 1;
        }

        /* Custom scrollbar for better look */
        .fi-card-body::-webkit-scrollbar {
            width: 4px;
        }
        .fi-card-body::-webkit-scrollbar-track {
            background: var(--fi-gray-50);
        }
        .fi-card-body::-webkit-scrollbar-thumb {
            background: var(--fi-gray-300);
            border-radius: 10px;
        }
        .fi-card-body::-webkit-scrollbar-thumb:hover {
            background: var(--fi-gray-400);
        }

        .fi-card-footer {
            padding: 0.75rem 1rem;
            border-top: 1px solid var(--fi-gray-200);
            font-size: 0.75rem;
            color: var(--fi-gray-500);
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        /* ── Filter items ── */
        .fi-filter-label {
            font-size: 0.6875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--fi-gray-400);
            margin-bottom: 0.5rem;
        }

        .fi-filter-group {
            margin-bottom: 1rem;
        }

        .fi-filter-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--fi-gray-700);
            cursor: pointer;
            transition: background 0.15s;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }

        .fi-filter-option:hover {
            background: var(--fi-gray-100);
        }

        .fi-filter-option.active {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }

        .fi-filter-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .fi-select {
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.8125rem;
            border: 1px solid var(--fi-gray-300);
            border-radius: 0.5rem;
            color: var(--fi-gray-700);
            background: #ffffff;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            padding-right: 2rem;
        }

        .fi-select:focus {
            border-color: var(--fi-primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }

        .fi-reset-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            width: 100%;
            padding: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--fi-gray-500);
            background: transparent;
            border: 1px dashed var(--fi-gray-300);
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.15s;
        }

        .fi-reset-btn:hover {
            color: var(--fi-gray-700);
            border-color: var(--fi-gray-400);
            background: var(--fi-gray-50);
        }

        /* ── Toggle Button ── */
        .fi-toggle-sidebar {
            position: fixed;
            top: 72px;
            left: 16px;
            z-index: 499;
            width: 40px;
            height: 40px;
            background: #ffffff;
            border: 1px solid var(--fi-gray-200);
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: opacity 0.3s, transform 0.3s;
            opacity: 0;
            pointer-events: none;
        }

        .fi-toggle-sidebar.visible {
            opacity: 1;
            pointer-events: all;
        }

        .fi-toggle-sidebar:hover {
            background: var(--fi-gray-50);
        }

        /* ── Stats (top-right badges) ── */
        .fi-stats {
            position: fixed;
            top: 72px;
            right: 16px;
            z-index: 500;
            display: flex;
            gap: 0.5rem;
        }

        .fi-stat-badge {
            background: #ffffff;
            border: 1px solid var(--fi-gray-200);
            border-radius: var(--fi-radius);
            padding: 0.625rem 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            min-width: 72px;
        }

        .fi-stat-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .fi-stat-icon.danger {
            background: rgba(244, 63, 94, 0.1);
            color: var(--fi-danger);
        }

        .fi-stat-icon.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--fi-primary);
        }

        .fi-stat-icon.muted {
            background: var(--fi-gray-100);
            color: var(--fi-gray-500);
        }

        .fi-stat-text {
            line-height: 1;
        }

        .fi-stat-label {
            font-size: 0.6875rem;
            color: var(--fi-gray-400);
            font-weight: 500;
        }

        .fi-stat-value {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--fi-gray-800);
        }

        /* ── Legend (bottom-left) ── */
        .fi-legend {
            position: fixed;
            bottom: 24px;
            left: 16px;
            z-index: 500;
            background: #ffffff;
            border: 1px solid var(--fi-gray-200);
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--fi-gray-700);
        }

        .fi-legend-item {
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        /* ── Report Modal ── */
        .fi-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .fi-modal-overlay.open {
            display: flex;
        }

        .fi-modal {
            background: #ffffff;
            border-radius: var(--fi-radius);
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }

        .fi-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--fi-gray-200);
        }

        .fi-modal-header h2 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--fi-gray-800);
        }

        .fi-modal-close {
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: var(--fi-gray-400);
            cursor: pointer;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
        }

        .fi-modal-close:hover {
            background: var(--fi-gray-100);
            color: var(--fi-gray-700);
        }

        .fi-modal-body {
            padding: 1.5rem;
        }

        .fi-modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--fi-gray-200);
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        /* ── Filament-style Form ── */
        .fi-form-group {
            margin-bottom: 1.25rem;
        }

        .fi-form-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--fi-gray-700);
            margin-bottom: 0.375rem;
        }

        .fi-form-label .required {
            color: var(--fi-danger);
        }

        .fi-form-input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid var(--fi-gray-300);
            border-radius: 0.5rem;
            color: var(--fi-gray-700);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .fi-form-input:focus {
            border-color: var(--fi-primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }

        textarea.fi-form-input {
            resize: vertical;
            min-height: 80px;
        }

        .fi-form-input-file {
            width: 100%;
            padding: 0.5rem;
            font-size: 0.8125rem;
            border: 1px dashed var(--fi-gray-300);
            border-radius: 0.5rem;
            color: var(--fi-gray-500);
            cursor: pointer;
        }

        .fi-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .fi-form-hint {
            font-size: 0.6875rem;
            color: var(--fi-primary);
            margin-top: 0.25rem;
            font-style: italic;
        }

        .fi-btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #ffffff;
            background: var(--fi-primary);
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.15s;
        }

        .fi-btn-submit:hover {
            background: #059669;
        }

        .fi-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--fi-gray-600);
            background: #ffffff;
            border: 1px solid var(--fi-gray-300);
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.15s;
        }

        .fi-btn-cancel:hover {
            background: var(--fi-gray-50);
        }

        /* ── Success Toast ── */
        .fi-toast {
            position: fixed;
            top: 72px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3000;
            background: #ffffff;
            border: 1px solid var(--fi-gray-200);
            border-left: 4px solid var(--fi-primary);
            border-radius: 0.5rem;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--fi-gray-700);
            display: none;
        }

        .fi-toast.show {
            display: block;
            animation: toastIn 0.3s ease, toastOut 0.3s ease 4s forwards;
        }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(-50%) translateY(-12px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }

        @keyframes toastOut {
            from { opacity: 1; }
            to { opacity: 0; transform: translateX(-50%) translateY(-12px); display: none; }
        }

        /* ── Validation Errors ── */
        .fi-validation-errors {
            background: rgba(244, 63, 94, 0.06);
            border: 1px solid rgba(244, 63, 94, 0.2);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.8125rem;
            color: var(--fi-danger);
        }

        .fi-validation-errors ul {
            padding-left: 1.25rem;
            margin: 0;
        }

        /* ── Leaflet Popup & Control Override (Filament style) ── */
        .leaflet-popup-content-wrapper {
            border-radius: 0.75rem !important;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12) !important;
            padding: 0 !important;
            border: 1px solid #e2e8f0 !important;
        }

        .leaflet-popup-content {
            margin: 0 !important;
            font-family: inherit !important;
        }

        .leaflet-popup-tip {
            box-shadow: 0 2px 6px rgba(0,0,0,0.08) !important;
        }

        .leaflet-control-scale-line {
            border: 1.5px solid var(--fi-gray-300) !important;
            border-top: none !important;
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(4px);
            color: var(--fi-gray-700) !important;
            font-family: inherit !important;
            font-size: 0.6875rem !important;
            font-weight: 600 !important;
            padding: 2px 6px !important;
            border-radius: 0 0 0.375rem 0.375rem !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1) !important;
        }

        .popup-card {
            padding: 1rem;
            min-width: 220px;
        }

        .popup-card-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .popup-card-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #64748b;
            padding: 0.25rem 0;
        }

        .popup-card-row strong {
            color: #334155;
        }

        .popup-card-badge {
            display: inline-block;
            padding: 0.125rem 0.5rem;
            border-radius: 1rem;
            font-size: 0.6875rem;
            font-weight: 600;
        }

        .popup-card-badge.legal {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }

        .popup-card-badge.illegal {
            background: rgba(244, 63, 94, 0.1);
            color: #e11d48;
        }

        .popup-card-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 0.5rem 0;
        }

        .popup-card-description {
            font-size: 0.75rem;
            color: #475569;
            line-height: 1.5;
            margin-top: 0.25rem;
            white-space: pre-wrap;
            max-height: 80px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .popup-card-description::-webkit-scrollbar {
            width: 3px;
        }
        .popup-card-description::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 3px;
        }

        .popup-card-label {
            font-size: 0.625rem;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 0.5rem;
        }

        .popup-card-permit {
            font-size: 0.6875rem;
            color: #64748b;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .fi-sidebar { width: calc(100vw - 32px); }
            .fi-stats { top: auto; bottom: 60px; right: 16px; flex-direction: column; }
            .fi-topbar-nav { display: none; }
        }
    </style>
</head>
<body>

{{-- ── Top Navigation Bar ── --}}
<header class="fi-topbar">
    <div class="fi-topbar-brand">
        <div class="fi-topbar-brand-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        Sistem Informasi Geografis - Area Tambang
    </div>

    <div class="fi-topbar-nav" style="margin-left: auto; margin-right: 1rem;">
        <button onclick="openInfoModal()" class="fi-topbar-btn" style="background: var(--fi-gray-100); color: var(--fi-gray-700); border: 1px solid var(--fi-gray-200); box-shadow: none;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Informasi
        </button>
        <button id="reportingModeBtn" onclick="toggleReportingMode()" class="fi-topbar-btn" style="background: var(--fi-gray-100); color: var(--fi-gray-700); border: 1px solid var(--fi-gray-200); box-shadow: none;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            Lapor Lokasi
        </button>
    </div>

    <a href="/admin" class="fi-topbar-btn" style="background: var(--fi-gray-800); box-shadow: 0 1px 2px rgba(30, 41, 59, 0.3);">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Login Admin
    </a>
</header>

{{-- ── Full-screen Map ── --}}
<div id="map"></div>

{{-- ── Filter Sidebar (Left) ── --}}
<aside class="fi-sidebar" id="filterSidebar">
    <div class="fi-card">
        <div class="fi-card-header">
            <div class="fi-card-header-title">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--fi-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                Filters
            </div>
            <button onclick="toggleSidebar()" style="background:none; border:none; cursor:pointer; color: var(--fi-gray-400); padding: 4px;" title="Tutup Filter">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="fi-card-body">
            {{-- Status Filter --}}
            <div class="fi-filter-group">
                <div class="fi-filter-label">Status Tambang</div>
                <button class="fi-filter-option active" data-status="all" onclick="filterByStatus('all', this)">
                    <span class="fi-filter-dot" style="background: var(--fi-primary);"></span>
                    Semua Status
                </button>
                <button class="fi-filter-option" data-status="legal" onclick="filterByStatus('legal', this)">
                    <span class="fi-filter-dot" style="background: #22c55e;"></span>
                    Berizin
                </button>
                <button class="fi-filter-option" data-status="illegal" onclick="filterByStatus('illegal', this)">
                    <span class="fi-filter-dot" style="background: #f43f5e;"></span>
                    Ilegal
                </button>
            </div>

            {{-- District Filter --}}
            <div class="fi-filter-group">
                <div class="fi-filter-label">Kecamatan</div>
                <select class="fi-select" id="districtFilter" onchange="filterByDistrict()">
                    <option value="">Semua Kecamatan</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Zone Layer Filters --}}
            @if($zones->isNotEmpty())
            <div class="fi-filter-group" id="zoneFilterGroup">
                <div class="fi-filter-label">Layer Kawasan</div>
                @foreach($zones->groupBy('type') as $typeName => $typeZones)
                @php $firstZone = $typeZones->first(); @endphp
                <label class="fi-filter-option" style="cursor:pointer;">
                    <input type="checkbox" checked
                        data-type-name="{{ $typeName }}"
                        onchange="toggleTypeLayer('{{ addslashes($typeName) }}', this.checked)"
                        style="width:12px;height:12px;accent-color:{{ $firstZone['color'] }};flex-shrink:0;">
                    <span class="fi-filter-dot" style="background: {{ $firstZone['color'] }}; border-radius: 3px;"></span>
                    {{ $typeName }}
                </label>
                @endforeach
            </div>
            @endif

            {{-- Reset Button --}}
            <button class="fi-reset-btn" onclick="resetFilters()">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                Reset Filter
            </button>
        </div>

        <div class="fi-card-footer">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="var(--fi-primary)" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
            Menampilkan <strong id="visibleCount" style="margin: 0 3px;">{{ count($locations) }}</strong> lokasi
        </div>
    </div>
</aside>

{{-- ── Toggle button (visible when sidebar hidden) ── --}}
<button class="fi-toggle-sidebar" id="toggleBtn" onclick="toggleSidebar()" title="Buka Filter">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--fi-gray-600)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
</button>

{{-- ── Stats Badges (Top-Right) ── --}}
<div class="fi-stats">
    <div class="fi-stat-badge">
        <div class="fi-stat-icon danger">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <div class="fi-stat-text">
            <div class="fi-stat-label">Ilegal</div>
            <div class="fi-stat-value">{{ $illegalCount }}</div>
        </div>
    </div>
    <div class="fi-stat-badge">
        <div class="fi-stat-icon success">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div class="fi-stat-text">
            <div class="fi-stat-label">Berizin</div>
            <div class="fi-stat-value">{{ $legalCount }}</div>
        </div>
    </div>
    <div class="fi-stat-badge">
        <div class="fi-stat-icon muted">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="fi-stat-text">
            <div class="fi-stat-label">Pembaruan</div>
            <div class="fi-stat-value" style="font-size: 0.8125rem;">{{ $lastUpdated ? $lastUpdated->diffForHumans(short: true) : '-' }}</div>
        </div>
    </div>
</div>

{{-- ── Legend (Bottom-Left, Dynamic) ── --}}
<div class="fi-legend" id="mapLegend">
    <div class="fi-legend-item">
        <span class="fi-filter-dot" style="background: #22c55e;"></span>
        Berizin
    </div>
    <div class="fi-legend-item">
        <span class="fi-filter-dot" style="background: #f43f5e;"></span>
        Ilegal
    </div>
    @foreach($zones->groupBy('type') as $typeName => $typeZones)
    @php $firstZone = $typeZones->first(); @endphp
    <div class="fi-legend-item type-legend-item" data-type-name="{{ $typeName }}">
        <span style="width:12px;height:12px;border-radius:3px;background:{{ $firstZone['color'] }};opacity:0.8;flex-shrink:0;"></span>
        {{ $typeName }}
    </div>
    @endforeach
</div>

{{-- ── Report Modal ── --}}
<div class="fi-modal-overlay" id="reportModal">
    <div class="fi-modal">
        <div class="fi-modal-header">
            <h2>Laporkan Aktivitas Tambang Ilegal</h2>
            <button class="fi-modal-close" onclick="closeReportModal()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="fi-modal-body">
                @if ($errors->any())
                    <div class="fi-validation-errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p style="font-size: 0.8125rem; color: var(--fi-gray-500); margin-bottom: 1.25rem;">
                    Bantu kami mengawasi aktivitas pertambangan. Klik lokasi di peta untuk mengisi koordinat otomatis.
                </p>

                <div class="fi-form-group">
                    <label class="fi-form-label">Nama Pelapor <span class="required">*</span></label>
                    <input type="text" name="reporter_name" class="fi-form-input" required placeholder="Masukkan nama lengkap" value="{{ old('reporter_name') }}">
                </div>

                <div class="fi-form-group">
                    <label class="fi-form-label">Kontak (HP / Email) <span class="required">*</span></label>
                    <input type="text" name="contact" class="fi-form-input" required placeholder="08xx atau email" value="{{ old('contact') }}">
                </div>

                <div class="fi-form-group">
                    <div class="fi-form-row">
                        <div>
                            <label class="fi-form-label">Latitude <span class="required">*</span></label>
                            <input type="number" step="any" name="latitude" id="lat_input" class="fi-form-input" required placeholder="-3.754" value="{{ old('latitude') }}">
                        </div>
                        <div>
                            <label class="fi-form-label">Longitude <span class="required">*</span></label>
                            <input type="number" step="any" name="longitude" id="lng_input" class="fi-form-input" required placeholder="103.766" value="{{ old('longitude') }}">
                        </div>
                    </div>
                    <div class="fi-form-hint">💡 Klik area di peta untuk mengisi koordinat otomatis</div>
                </div>

                <div class="fi-form-group">
                    <label class="fi-form-label">Deskripsi Laporan <span class="required">*</span></label>
                    <textarea name="description" class="fi-form-input" required placeholder="Jelaskan aktivitas mencurigakan yang terjadi...">{{ old('description') }}</textarea>
                </div>

                <div class="fi-form-group">
                    <label class="fi-form-label">Foto Bukti <span class="required">*</span></label>
                    <input type="file" name="photo" accept="image/*" class="fi-form-input-file" required>
                </div>
            </div>

            <div class="fi-modal-footer">
                <button type="button" class="fi-btn-cancel" onclick="closeReportModal()">Batal</button>
                <button type="submit" class="fi-btn-submit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Kirim Laporan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Information Modal ── --}}
<div class="fi-modal-overlay" id="infoModal">
    <div class="fi-modal" style="max-width: 600px;">
        <div class="fi-modal-header">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 32px; height: 32px; border-radius: 0.5rem; background: rgba(16, 185, 129, 0.1); color: var(--fi-primary); display: flex; align-items: center; justify-content: center;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                </div>
                <h2>Pusat Informasi & Pengumuman</h2>
            </div>
            <button class="fi-modal-close" onclick="closeInfoModal()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="fi-modal-body" style="display: flex; flex-direction: column; gap: 1rem; max-height: 65vh; overflow-y: auto;">
            @forelse($informations as $info)
                <div style="border: 1px solid var(--fi-gray-200); border-radius: 0.75rem; padding: 1.25rem; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.625rem; gap: 0.5rem;">
                        <h3 style="font-size: 0.9375rem; font-weight: 700; color: var(--fi-gray-800); margin: 0; line-height: 1.4;">
                            {{ $info->title }}
                        </h3>
                        <span style="font-size: 0.6875rem; font-weight: 500; color: var(--fi-gray-400); white-space: nowrap; background: var(--fi-gray-100); padding: 0.25rem 0.5rem; border-radius: 0.375rem;">
                            {{ $info->created_at ? $info->created_at->format('d M Y') : '' }}
                        </span>
                    </div>
                    <div style="font-size: 0.8125rem; color: var(--fi-gray-600); line-height: 1.6;" class="prose max-w-none">
                        {!! $info->content !!}
                    </div>
                </div>
            @empty
                <div style="text-align: center; padding: 2.5rem 1rem; color: var(--fi-gray-400);">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 0.75rem; display: block; opacity: 0.6;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Belum ada informasi publik yang dipublikasikan.
                </div>
            @endforelse
        </div>

        <div class="fi-modal-footer">
            <button type="button" class="fi-btn-cancel" onclick="closeInfoModal()">Tutup</button>
        </div>
    </div>
</div>

{{-- ── Success Toast ── --}}
@if(session('success'))
    <div class="fi-toast show" id="successToast">
        ✅ {{ session('success') }}
    </div>
@endif

<script>
    // ── Map Setup ──
    const map = L.map('map', {
        zoomControl: false,
    }).setView([-3.750, 103.760], 11);

    // Standard OpenStreetMap
    const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://openstreetmap.org/copyright">OpenStreetMap</a>'
    });

    // Google Satellite Hybrid
    const satellite = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains:['mt0','mt1','mt2','mt3'],
        attribution: '&copy; Google Maps Satellite'
    });

    // Google Terrain
    const terrain = L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains:['mt0','mt1','mt2','mt3'],
        attribution: '&copy; Google Maps Terrain'
    });

    // Default layer: Satellite
    satellite.addTo(map);

    const baseMaps = {
        "Satelit (Hybrid)": satellite,
        "Peta Standar": osm,
        "Topografi/Terrain": terrain
    };

    L.control.layers(baseMaps, null, { position: 'bottomright' }).addTo(map);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    // ── Numeric Scale Control (Skala Angka 1:N) ──
    const NumericScaleControl = L.Control.extend({
        options: { position: 'bottomright' },
        onAdd: function (map) {
            const div = L.DomUtil.create('div', 'fi-numeric-scale-control');
            div.style.background = 'rgba(255, 255, 255, 0.9)';
            div.style.backdropFilter = 'blur(4px)';
            div.style.border = '1.5px solid var(--fi-gray-300)';
            div.style.borderRadius = '0.375rem';
            div.style.padding = '3px 8px';
            div.style.fontSize = '0.6875rem';
            div.style.fontWeight = '600';
            div.style.color = 'var(--fi-gray-800)';
            div.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
            div.style.marginBottom = '4px';
            div.style.pointerEvents = 'none';

            function updateScale() {
                const center = map.getCenter();
                const zoom = map.getZoom();
                const latRad = center.lat * Math.PI / 180;
                const metersPerPixel = (156543.03392 * Math.cos(latRad)) / Math.pow(2, zoom);
                const scaleDenominator = Math.round(metersPerPixel * 3779.527559);
                div.innerHTML = `Skala 1 : ${scaleDenominator.toLocaleString('id-ID')}`;
            }

            map.on('zoomend moveend', updateScale);
            updateScale();
            return div;
        }
    });

    map.addControl(new NumericScaleControl());
    L.control.scale({ metric: true, imperial: false, position: 'bottomright' }).addTo(map);

    // ── Marker Icons (Custom DivineIcons) ──
    function createMarkerIcon(status) {
        const isLegal = status === 'legal';
        const colorClass = isLegal ? 'legal' : 'illegal';
        const iconSvg = isLegal
            ? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>`
            : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`;

        return L.divIcon({
            className: 'fi-marker-wrapper',
            html: `
                <div class="fi-marker">
                    <div class="fi-marker-outer">
                        <div class="fi-marker-inner ${colorClass}">
                            ${iconSvg}
                        </div>
                    </div>
                </div>
            `,
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            popupAnchor: [0, -20]
        });
    }

    const legalIcon = createMarkerIcon('legal');
    const illegalIcon = createMarkerIcon('illegal');

    // ── Zone Layers (GeoJSON Kawasan) ──
    const zonesData = @json($zones);
    const zoneLayers = {}; // keyed by zone id

    function renderZoneLayers() {
        zonesData.forEach(zone => {
            if (!zone.geojson) return;

            const layer = L.geoJSON(zone.geojson, {
                style: {
                    color: zone.color,
                    fillColor: zone.color,
                    fillOpacity: zone.opacity,
                    weight: 2,
                    opacity: 0.9,
                },
                onEachFeature: function(feature, featureLayer) {
                    let typeDescHtml = '';
                    if (zone.type_description) {
                        typeDescHtml = `
                            <div class="popup-card-divider"></div>
                            <div class="popup-card-label">Keterangan Kawasan</div>
                            <div class="popup-card-description">${zone.type_description}</div>
                        `;
                    }

                    const popupHtml = `
                        <div class="popup-card">
                            <div class="popup-card-title">${zone.name}</div>
                            <div class="popup-card-row">
                                <span>Jenis Kawasan</span>
                                <span class="popup-card-badge" style="background: ${zone.color}20; color: ${zone.color}; border: 1px solid ${zone.color}40;">
                                    ${zone.type}
                                </span>
                            </div>
                            <div class="popup-card-row">
                                <span>Kategori</span>
                                <strong>Layer Kawasan GIS</strong>
                            </div>
                            ${typeDescHtml}
                        </div>
                    `;

                    featureLayer.bindPopup(popupHtml);

                    featureLayer.on('mouseover', function() {
                        featureLayer.setStyle({ fillOpacity: Math.min(zone.opacity + 0.2, 0.9), weight: 3 });
                    });
                    featureLayer.on('mouseout', function() {
                        featureLayer.setStyle({ fillOpacity: zone.opacity, weight: 2 });
                    });
                },
            }).addTo(map);

            // Bring markers to front so they are not covered by zones
            layer.setZIndex?.(5);
            zoneLayers[zone.id] = layer;
        });
    }

    function toggleTypeLayer(typeName, visible) {
        zonesData.forEach(zone => {
            if (zone.type === typeName) {
                const layer = zoneLayers[zone.id];
                if (!layer) return;

                if (visible) {
                    map.addLayer(layer);
                } else {
                    map.removeLayer(layer);
                }
            }
        });

        // Sync legend item
        const legendItem = document.querySelector(`.type-legend-item[data-type-name="${typeName}"]`);
        if (legendItem) {
            legendItem.style.opacity = visible ? '1' : '0.35';
            legendItem.style.textDecoration = visible ? '' : 'line-through';
        }
    }

    renderZoneLayers();

    // ── Locations Data ──
    const allLocations = @json($locations);
    let markers = [];
    let activeStatus = 'all';
    let activeDistrict = '';

    function renderMarkers() {
        // Clear existing markers
        markers.forEach(m => map.removeLayer(m));
        markers = [];

        const filtered = allLocations.filter(loc => {
            const statusMatch = activeStatus === 'all' || loc.status === activeStatus;
            const districtMatch = !activeDistrict || loc.district_id == activeDistrict;
            return statusMatch && districtMatch;
        });

        filtered.forEach(loc => {
            const icon = loc.status === 'legal' ? legalIcon : illegalIcon;
            const badgeClass = loc.status === 'legal' ? 'legal' : 'illegal';
            const statusLabel = loc.status === 'legal' ? 'Legal' : 'Ilegal';

            let permitHtml = '';
            if (loc.permit) {
                permitHtml = `
                    <div class="popup-card-divider"></div>
                    <div class="popup-card-label">Informasi Izin</div>
                    <div class="popup-card-permit">
                        <div><strong>Izin:</strong> ${loc.permit.permit_number}</div>
                        <div><strong>Pemegang:</strong> ${loc.permit.holder_name}</div>
                        <div><strong>Berlaku s/d:</strong> ${new Date(loc.permit.valid_until).toLocaleDateString('id-ID')}</div>
                    </div>
                `;
            } else {
                permitHtml = `
                    <div class="popup-card-divider"></div>
                    <div class="popup-card-permit" style="color: #f59e0b; font-style: italic; margin-top: 0.5rem;">Tidak ada data izin terkait</div>
                `;
            }

            let descriptionHtml = '';
            if (loc.description) {
                descriptionHtml = `
                    <div class="popup-card-divider"></div>
                    <div class="popup-card-label">Deskripsi</div>
                    <div class="popup-card-description">${loc.description}</div>
                `;
            }

            const popup = `
                <div class="popup-card">
                    <div class="popup-card-title">${loc.name}</div>
                    <div class="popup-card-row">
                        <span>Status</span>
                        <span class="popup-card-badge ${badgeClass}">${statusLabel}</span>
                    </div>
                    <div class="popup-card-row">
                        <span>Kecamatan</span>
                        <strong>${loc.district ? loc.district.name : '-'}</strong>
                    </div>
                    ${descriptionHtml}
                    ${permitHtml}
                </div>
            `;

            const marker = L.marker([loc.latitude, loc.longitude], { icon })
                .addTo(map)
                .bindPopup(popup);
            markers.push(marker);
        });

        // Update counter
        document.getElementById('visibleCount').textContent = filtered.length;

        // Fit bounds
        if (filtered.length > 0) {
            const group = new L.featureGroup(filtered.map(l => L.marker([l.latitude, l.longitude])));
            map.fitBounds(group.getBounds().pad(0.2));
        }
    }

    // Initial render
    renderMarkers();

    // ── Filter Functions ──
    function filterByStatus(status, el) {
        activeStatus = status;
        document.querySelectorAll('.fi-filter-option').forEach(btn => btn.classList.remove('active'));
        el.classList.add('active');
        renderMarkers();
    }

    function filterByDistrict() {
        activeDistrict = document.getElementById('districtFilter').value;
        renderMarkers();
    }

    function resetFilters() {
        activeStatus = 'all';
        activeDistrict = '';
        document.getElementById('districtFilter').value = '';
        document.querySelectorAll('.fi-filter-option').forEach(btn => btn.classList.remove('active'));
        document.querySelector('.fi-filter-option[data-status="all"]').classList.add('active');
        renderMarkers();
    }

    // ── Sidebar Toggle ──
    function toggleSidebar() {
        const sidebar = document.getElementById('filterSidebar');
        const toggleBtn = document.getElementById('toggleBtn');
        sidebar.classList.toggle('hidden-panel');
        toggleBtn.classList.toggle('visible', sidebar.classList.contains('hidden-panel'));
    }

    // ── Report Modal ──
    function openReportModal() {
        document.getElementById('reportModal').classList.add('open');
    }

    function closeReportModal() {
        document.getElementById('reportModal').classList.remove('open');
    }

    // Close modal on overlay click
    document.getElementById('reportModal').addEventListener('click', function(e) {
        if (e.target === this) closeReportModal();
    });

    // ── Info Modal ──
    function openInfoModal() {
        document.getElementById('infoModal').classList.add('open');
    }

    function closeInfoModal() {
        document.getElementById('infoModal').classList.remove('open');
    }

    document.getElementById('infoModal').addEventListener('click', function(e) {
        if (e.target === this) closeInfoModal();
    });

    // ── Map Click Flow ──
    let tempMarker = null;
    let isReportingMode = false;

    function toggleReportingMode() {
        isReportingMode = !isReportingMode;
        const btn = document.getElementById('reportingModeBtn');
        if (isReportingMode) {
            btn.classList.add('active-mode');
            btn.innerHTML = `
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                Batal Lapor
            `;
            map.getContainer().style.cursor = 'crosshair';
        } else {
            btn.classList.remove('active-mode');
            btn.innerHTML = `
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                Lapor Lokasi
            `;
            map.getContainer().style.cursor = '';
            if (tempMarker) {
                map.removeLayer(tempMarker);
                tempMarker = null;
            }
        }
    }

    map.on('click', function(e) {
        if (!isReportingMode) return;

        const lat = e.latlng.lat;
        const lng = e.latlng.lng;

        // Fill form coord first
        document.getElementById('lat_input').value = lat.toFixed(6);
        document.getElementById('lng_input').value = lng.toFixed(6);

        // Remove old temp marker
        if (tempMarker) map.removeLayer(tempMarker);

        // Define temp icon
        const tempIcon = L.divIcon({
            className: 'fi-marker-wrapper',
            html: `
                <div class="fi-marker" style="filter: drop-shadow(0 4px 10px rgba(16, 185, 129, 0.5))">
                    <div class="fi-marker-outer" style="border: 2px solid var(--fi-primary); background: #ecfdf5;">
                        <span style="color: var(--fi-primary); font-size: 18px; font-weight: bold;">+</span>
                    </div>
                </div>
            `,
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            popupAnchor: [0, -20]
        });

        const popupContent = `
            <div class="popup-card" style="text-align: center; min-width: 140px; padding: 1rem 0.5rem;">
                <div style="font-size: 0.8125rem; font-weight: 600; color: var(--fi-gray-700); margin-bottom: 0.75rem;">
                    Lokasi Terpilih
                </div>
                <div style="font-size: 0.6875rem; color: var(--fi-gray-500); margin-bottom: 1rem;">
                    ${lat.toFixed(4)}, ${lng.toFixed(4)}
                </div>
                <button onclick="openReportModal()" class="fi-btn-submit" style="font-size: 0.75rem; padding: 0.4rem 0.8rem; width: 100%;">
                    Lapor di Sini
                </button>
            </div>
        `;

        tempMarker = L.marker([lat, lng], { icon: tempIcon })
            .addTo(map)
            .bindPopup(popupContent, { closeButton: false })
            .openPopup();
    });

    // ── Open modal if validation errors exist ──
    @if($errors->any())
        openReportModal();
    @endif
</script>

</body>
</html>
