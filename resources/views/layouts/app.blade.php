<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Admin Panel')) - Arrow Car Hire</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('fav.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('fav.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    @stack('styles')

    <script>
        // Set theme immediately to prevent flash
        (function () {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <style>
        :root {
            --sidebar-width: 250px;
            --header-height: 60px;
        }

        /* Light Mode (Default) - Modern Blue Theme */
        [data-theme="light"] {
            --sidebar-bg: #ffffff;
            --sidebar-text: #1e293b;
            --sidebar-header-bg: #fafbfc;
            --sidebar-border: #e2e8f0;
            --sidebar-hover: #f0fdf4;
            --sidebar-active: #2596be;
            --sidebar-active-text: #ffffff;

            --body-bg: #f8fafc;
            --body-text: #1e293b;
            --header-bg: #ffffff;
            --header-text: #1e293b;
            --footer-bg: #ffffff;
            --footer-text: #64748b;
            --footer-border: #e2e8f0;

            --card-bg: #ffffff;
            --card-text: #1e293b;
            --card-border: #e2e8f0;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.08), 0 1px 2px 0 rgba(0, 0, 0, 0.04);
            --card-shadow-hover: 0 10px 25px -5px rgba(37, 150, 190, 0.15), 0 8px 10px -6px rgba(37, 150, 190, 0.1);

            --primary-color: #2596be;
            --primary-dark: #1a7fa1;
            --primary-light: #4eb387;

            --success-color: #4eb387;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #0ea5e9;
        }

        /* Dark Mode - Modern Blue Theme */
        [data-theme="dark"] {
            --sidebar-bg: #0f172a;
            --sidebar-text: #f1f5f9;
            --sidebar-header-bg: #0c1322;
            --sidebar-border: #1e293b;
            --sidebar-hover: #1e293b;
            --sidebar-active: #2596be;
            --sidebar-active-text: #ffffff;

            --body-bg: #0b1120;
            --body-text: #f1f5f9;
            --header-bg: #0f172a;
            --header-text: #f1f5f9;
            --footer-bg: #0f172a;
            --footer-text: #94a3b8;
            --footer-border: #1e293b;

            --card-bg: #0f172a;
            --card-text: #f1f5f9;
            --card-border: #1e293b;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.4), 0 1px 2px 0 rgba(0, 0, 0, 0.3);
            --card-shadow-hover: 0 10px 25px -5px rgba(37, 150, 190, 0.25), 0 8px 10px -6px rgba(37, 150, 190, 0.15);

            --primary-color: #2596be;
            --primary-dark: #1a7fa1;
            --primary-light: #4eb387;

            --success-color: #4eb387;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #0ea5e9;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--body-bg);
            color: var(--body-text);
            transition: background-color 0.3s ease, color 0.3s ease;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Ensure all text uses theme colors - Dark theme will have light text */
        h1, h2, h3, h4, h5, h6,
        p, span, label, td, th, li, div, small, strong, em, b, i {
            color: inherit; /* Allow color to be inherited or defined specifically */
        }

        body {
            color: var(--body-text);
        }

        /* Set default text color for generic containers but NOT for brand elements */
        .dashboard-container, .main-content, .card-body, .modal-body, .table {
            color: var(--body-text);
        }

        /* Force white text on brand elements with gradients */
        .btn-success, .bg-success, .badge.bg-success, 
        .sidebar-action-btn, .sidebar-menu-link.active,
        .highlight-card, .btn-primary, .bg-primary {
            color: #ffffff !important;
        }

        .btn-success *, .bg-success *, .badge.bg-success *, 
        .sidebar-action-btn *, .sidebar-menu-link.active *,
        .highlight-card *, .btn-primary *, .bg-primary * {
            color: #ffffff !important;
        }

        /* Inputs and selects should inherit text color */
        input:not([type="submit"]):not([type="button"]):not([type="reset"]),
        textarea,
        select {
            color: var(--body-text) !important;
        }

        /* Override Bootstrap text utility classes in dark theme */
        [data-theme="dark"] .text-dark,
        [data-theme="dark"] .text-black,
        [data-theme="dark"] .text-muted {
            color: var(--body-text) !important;
        }

        /* Override Bootstrap text utility classes in light theme */
        [data-theme="light"] .text-light,
        [data-theme="light"] .text-white {
            color: var(--body-text) !important;
        }

        /* Override Bootstrap background utility classes */
        [data-theme="dark"] .bg-light,
        [data-theme="dark"] .bg-white {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }

        [data-theme="light"] .bg-dark,
        [data-theme="light"] .bg-black {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }

        /* Cards text */
        [data-theme="dark"] .card,
        [data-theme="dark"] .card-body,
        [data-theme="dark"] .card-header,
        [data-theme="dark"] .card-footer,
        [data-theme="dark"] .card-title,
        [data-theme="dark"] .card-text {
            color: var(--body-text) !important;
        }

        /* Tables */
        [data-theme="dark"] .table,
        [data-theme="dark"] .table td,
        [data-theme="dark"] .table th,
        [data-theme="dark"] .table thead th,
        [data-theme="dark"] .table tbody td {
            color: var(--body-text) !important;
        }

        /* Form elements */
        [data-theme="dark"] .form-label,
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] .form-text {
            color: var(--body-text) !important;
        }

        /* Dark mode input fields - ensure text is visible */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] input:not([type="submit"]):not([type="button"]):not([type="reset"]):not([type="checkbox"]):not([type="radio"]),
        [data-theme="dark"] textarea {
            background-color: var(--card-bg) !important;
            color: #f9fafb !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus,
        [data-theme="dark"] input:not([type="submit"]):not([type="button"]):not([type="reset"]):not([type="checkbox"]):not([type="radio"]):focus,
        [data-theme="dark"] textarea:focus {
            background-color: var(--card-bg) !important;
            color: #f9fafb !important;
            border-color: #2596be !important;
            box-shadow: 0 0 0 0.2rem rgba(37, 150, 190, 0.25) !important;
        }

        /* Placeholder text in dark mode */
        [data-theme="dark"] .form-control::placeholder,
        [data-theme="dark"] .form-select::placeholder,
        [data-theme="dark"] input::placeholder,
        [data-theme="dark"] textarea::placeholder {
            color: #9ca3af !important;
            opacity: 0.7;
        }

        /* Disabled inputs in dark mode */
        [data-theme="dark"] .form-control:disabled,
        [data-theme="dark"] .form-select:disabled,
        [data-theme="dark"] input:disabled,
        [data-theme="dark"] textarea:disabled {
            background-color: var(--sidebar-hover) !important;
            color: #6b7280 !important;
            opacity: 0.6;
        }

        /* Badges and alerts */
        [data-theme="dark"] .badge:not(.bg-primary):not(.bg-success):not(.bg-danger):not(.bg-warning):not(.bg-info) {
            color: var(--body-text) !important;
        }

        /* Badge with bg-light in dark theme */
        [data-theme="dark"] .badge.bg-light {
            background-color: var(--sidebar-hover) !important;
            color: var(--body-text) !important;
        }

        [data-theme="light"] .badge.bg-light {
            background-color: #f8f9fa !important;
            color: var(--body-text) !important;
        }

        /* Badge with bg-dark in light theme */
        [data-theme="light"] .badge.bg-dark {
            background-color: #212529 !important;
            color: #ffffff !important;
        }

        /* Dropdown items */
        [data-theme="dark"] .dropdown-item {
            color: var(--body-text) !important;
        }

        [data-theme="dark"] .dropdown-item:hover {
            color: var(--body-text) !important;
            background-color: var(--sidebar-hover);
        }

        /* Nav items */
        [data-theme="dark"] .nav-link {
            color: var(--body-text) !important;
        }

        /* Breadcrumbs Styling */
        .breadcrumb {
            color: var(--body-text);
        }

        .breadcrumb-item+.breadcrumb-item::before {
            color: var(--body-text);
            opacity: 0.5;
        }

        .breadcrumb-item a {
            color: var(--body-text);
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }

        .breadcrumb-item a:hover {
            opacity: 1;
            color: var(--body-text);
        }

        .breadcrumb-item.active {
            color: var(--body-text);
            opacity: 1;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease, color 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.05);
            border-right: 1px solid var(--sidebar-border);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: var(--sidebar-bg);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--sidebar-border);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 1.25rem 1rem;
            background-color: var(--sidebar-header-bg);
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-brand {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--sidebar-text);
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: transform 0.2s ease;
            background: transparent !important;
            background-color: transparent !important;
        }

        .sidebar-logo,
        .sidebar-brand img {
            background: transparent !important;
            background-color: transparent !important;
        }

        .sidebar-brand:hover {
            transform: translateX(2px);
        }

        .sidebar-brand i {
            font-size: 1.2rem;
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu-item {
            margin: 0.25rem 0.75rem;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0.5rem;
            font-weight: 500;
            position: relative;
            font-size: 0.875rem;
            background-color: transparent;
        }

        .sidebar-menu-link:hover:not(.active) {
            background-color: var(--sidebar-hover);
            transform: translateX(4px);
            color: var(--sidebar-text);
        }

        .sidebar-menu-link.active {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            background-color: #2596be !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(37, 150, 190, 0.3) !important;
            transform: none !important;
        }

        .sidebar-menu-link.active i,
        .sidebar-menu-link.active span {
            color: #ffffff !important;
            opacity: 1 !important;
        }

        /* Force active background with highest specificity */
        .sidebar .sidebar-menu .sidebar-menu-item .sidebar-menu-link.active {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            background-color: #2596be !important;
            color: #ffffff !important;
        }

        .sidebar-menu-link.active:hover {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            background-color: #2596be !important;
            color: #ffffff !important;
            transform: none !important;
        }

        /* Ensure active state is visible in both themes - must override general text rules */
        [data-theme="dark"] .sidebar-menu-link.active,
        [data-theme="light"] .sidebar-menu-link.active {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            background-color: #2596be !important;
            color: #ffffff !important;
        }

        [data-theme="dark"] .sidebar .sidebar-menu .sidebar-menu-item .sidebar-menu-link.active,
        [data-theme="light"] .sidebar .sidebar-menu .sidebar-menu-item .sidebar-menu-link.active {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            background-color: #2596be !important;
            color: #ffffff !important;
        }

        [data-theme="dark"] .sidebar-menu-link.active:hover,
        [data-theme="light"] .sidebar-menu-link.active:hover {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            background-color: #2596be !important;
            color: #ffffff !important;

        }/* Override text color for active sidebar items - must be more specific */
        .sidebar-menu-link.active i,
        [data-theme="dark"] .sidebar-menu-link.active i,
        [data-theme="light"] .sidebar-menu-link.active i,
        .sidebar .sidebar-menu .sidebar-menu-item .sidebar-menu-link.active i {
            color: #ffffff !important;

        }

        .sidebar-menu-link.active span,
        [data-theme="dark"] .sidebar-menu-link.active span,
        [data-theme="light"] .sidebar-menu-link.active span,
        .sidebar .sidebar-menu .sidebar-menu-item .sidebar-menu-link.active span {
            color: #ffffff !important;

        }

        .sidebar-menu-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: #ffffff !important;
            border-radius: 0 3px 3px 0;
        }

        .sidebar-menu-link i {
            width: 20px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            /* Clear margin to allow centering in menu-icon */
        }

        .sidebar-menu-link .menu-icon+span {
            margin-left: 0.75rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
            background-color: var(--body-bg);
            display: flex;
            flex-direction: column;
            padding-bottom: 60px;
            /* Space for fixed footer */
        }

        /* Header - Styles moved to header partial for better organization */

        .content-wrapper {
            padding: 2rem;
            padding-bottom: 1rem;
            flex: 1;
        }

        /* Stat Cards Enhancement */
        .stat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
        }

        /* Buttons Enhancement */
        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Cards */
        .card {
            background-color: var(--card-bg);
            color: var(--card-text);
            border-color: var(--card-border);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .card.shadow-sm {
            box-shadow: var(--card-shadow);
        }

        .card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .card-header {
            font-weight: 600;
            padding: 1.25rem 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Tables - Minimal & Attractive Design */
        .table {
            color: var(--body-text) !important;
            background-color: var(--card-bg);
            font-size: 0.875rem;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table thead th {
            background-color: transparent;
            color: var(--body-text) !important;
            border-bottom: 1px solid var(--sidebar-border);
            font-weight: 500;
            text-transform: none;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
            padding: 0.75rem 1rem;
            opacity: 0.7;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table tbody tr {
            background-color: var(--card-bg);
            color: var(--body-text) !important;
            border-bottom: 1px solid var(--sidebar-border);
            transition: all 0.2s ease;
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background-color: var(--sidebar-hover);
            color: var(--body-text) !important;
            transform: translateX(2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .table td {
            background-color: var(--card-bg);
            color: var(--body-text) !important;
            border-color: var(--sidebar-border);
            padding: 0.875rem 1rem;
            vertical-align: middle;
            font-size: 0.875rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 250px;
        }

        /* Allow wrapping for specific columns if needed */
        .table td.text-wrap,
        .table td[data-wrap="true"],
        .table td.description {
            white-space: normal;
            max-width: none;
            word-break: break-word;
        }

        .table th {
            background-color: transparent;
            color: var(--body-text) !important;
            border-color: var(--sidebar-border);
            padding: 0.75rem 1rem;
            vertical-align: middle;
        }

        .table-hover tbody tr {
            background-color: var(--card-bg);
            color: var(--body-text) !important;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .table-hover tbody tr:hover {
            background-color: var(--sidebar-hover);
            color: var(--body-text) !important;
        }

        .table-hover tbody tr:hover td {
            background-color: var(--sidebar-hover);
            color: var(--body-text) !important;
        }

        /* Table Badges - Smaller & Minimal */
        .table .badge {
            font-size: 0.7rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
            border-radius: 4px;
            letter-spacing: 0.2px;
        }

        /* Table Buttons - Smaller */
        .table .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        .table .btn {
            border-radius: 4px;
        }

        /* Table Images - Smaller */
        .table img {
            border-radius: 6px;
            max-width: 100%;
            height: auto;
        }

        /* DataTables Enhanced Styling */
        .dataTables_wrapper {
            padding: 0;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--sidebar-border);
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            background-color: var(--card-bg);
            color: var(--body-text);
            transition: all 0.2s ease;
            margin-left: 0.5rem;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(37, 150, 190, 0.25);
            outline: none;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--sidebar-border);
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            background-color: var(--card-bg);
            color: var(--body-text);
            margin-right: 0.5rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: 1px solid var(--sidebar-border);
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            margin: 0 2px;
            background-color: var(--card-bg);
            color: var(--body-text);
            transition: all 0.2s ease;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: var(--sidebar-hover);
            border-color: var(--primary-color);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Filter Dropdown Styling */
        .table-filter-dropdown {
            margin-left: 0.5rem;
            margin-right: 0.5rem;
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--sidebar-border);
            border-radius: 6px;
            background-color: var(--card-bg);
            color: var(--body-text);
            font-size: 0.875rem;
            transition: all 0.2s ease;
            min-width: 140px;
            cursor: pointer;
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .table-filter-dropdown:hover {
            border-color: var(--primary-color);
        }

        .table-filter-dropdown:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(37, 150, 190, 0.25);
            outline: none;
        }

        /* Responsive Table */
        @media (max-width: 768px) {
            .table td {
                white-space: normal;
                max-width: none;
            }
        }

        /* Empty State */
        .table tbody tr td[colspan] {
            padding: 3rem 1rem;
            text-align: center;
            color: var(--body-text) !important;
            opacity: 0.6;
            font-size: 0.875rem;
        }

        /* Ensure all small and text-muted elements use theme colors */
        [data-theme="dark"] small,
        [data-theme="dark"] .small,
        [data-theme="dark"] .text-muted {
            color: var(--body-text) !important;
            opacity: 0.7;
        }

        [data-theme="light"] small,
        [data-theme="light"] .small,
        [data-theme="light"] .text-muted {
            color: var(--body-text) !important;
            opacity: 0.7;
        }

        /* Override Bootstrap text utilities more specifically */
        [data-theme="dark"] .text-light,
        [data-theme="dark"] .text-white {
            color: var(--body-text) !important;
        }

        [data-theme="light"] .text-dark,
        [data-theme="light"] .text-black {
            color: var(--body-text) !important;
        }

        /* Ensure buttons and badges maintain their colors but respect theme for text */
        /* Global Success Overrides for Theme Consistency */
        .btn-success, .bg-success, .badge.bg-success, .sidebar-action-btn {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            border: none !important;
            color: #ffffff !important;
        }
        .btn-success *, .bg-success *, .badge.bg-success *, .sidebar-action-btn * {
            color: #ffffff !important;
        }
        .btn-outline-success {
            border-color: #4eb387 !important;
            color: #4eb387 !important;
        }
        .btn-outline-success:hover {
            background: linear-gradient(135deg, #2596be 0%, #4eb387 60%) !important;
            color: #fff !important;
            border: none !important;
        }
        .text-success {
            color: #4eb387 !important;
        }

        /* Ensure form focus stays consistent with new theme */
        .form-control:focus, .form-select:focus {
            border-color: #2596be !important;
            box-shadow: 0 0 0 0.2rem rgba(37, 150, 190, 0.25) !important;
        }

        [data-theme="dark"] .btn:not(.btn-primary):not(.btn-success):not(.btn-danger):not(.btn-warning):not(.btn-info) {
            color: var(--body-text) !important;
            background-color: var(--card-bg) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="light"] .btn:not(.btn-primary):not(.btn-success):not(.btn-danger):not(.btn-warning):not(.btn-info) {
            color: var(--body-text) !important;
            background-color: var(--card-bg) !important;
            border-color: var(--card-border) !important;
        }

        /* =============================================
           TABLE STYLES - No Horizontal Scroll
           ============================================= */

        /* Remove horizontal scroll from table-responsive */
        .table-responsive {
            overflow-x: visible !important;
            overflow-y: visible !important;
        }

        /* Base Table Styles */
        .table {
            width: 100% !important;
            table-layout: auto;
            font-size: 0.8rem;
            margin-bottom: 0;
        }

        .table th {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 0.65rem 0.5rem !important;
            white-space: nowrap;
            background: var(--body-bg);
            border-bottom: 2px solid var(--card-border) !important;
            color: #64748b !important;
        }

        .table td {
            padding: 0.6rem 0.5rem !important;
            vertical-align: middle;
            border-bottom: 1px solid var(--card-border) !important;
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Text truncation for long content */
        .table td .text-truncate,
        .table td a:not(.btn) {
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Compact badges in tables */
        .table .badge {
            font-size: 0.65rem;
            padding: 0.25rem 0.5rem;
            font-weight: 500;
        }

        /* Compact buttons in tables */
        .table .btn {
            padding: 0.25rem 0.5rem !important;
            font-size: 0.7rem !important;
        }

        .table .btn i {
            font-size: 0.75rem;
        }

        .table .btn-group {
            display: flex;
            gap: 0.25rem;
            flex-wrap: nowrap;
        }

        /* Action column - keep buttons together */
        .table td:last-child {
            white-space: nowrap;
        }

        /* Compact dropdowns in tables */
        .table .form-select {
            font-size: 0.7rem !important;
            padding: 0.25rem 1.5rem 0.25rem 0.5rem !important;
            min-width: auto !important;
            width: auto !important;
            max-width: 110px;
        }

        /* Date columns - shorter format hint */
        .table .text-muted small,
        .table small.text-muted {
            font-size: 0.7rem;
        }

        /* Image columns compact */
        .table img {
            width: 40px !important;
            height: 40px !important;
        }

        /* Limit text in cells */
        .table td a:not(.btn) {
            max-width: 140px;
            display: inline-block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: middle;
        }

        /* Hover effect */
        .table tbody tr {
            transition: background-color 0.15s ease;
        }

        .table tbody tr:hover {
            background-color: var(--sidebar-hover) !important;
        }

        /* Striped rows */
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        [data-theme="dark"] .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, 0.02);
        }

        /* Small screen adjustments */
        @media (max-width: 1400px) {
            .table {
                font-size: 0.75rem;
            }

            .table th {
                font-size: 0.65rem;
                padding: 0.5rem 0.4rem !important;
            }

            .table td {
                padding: 0.5rem 0.4rem !important;
                max-width: 150px;
            }

            .table .badge {
                font-size: 0.6rem;
                padding: 0.2rem 0.4rem;
            }

            .table .btn {
                padding: 0.2rem 0.4rem !important;
                font-size: 0.65rem !important;
            }
        }

        @media (max-width: 1200px) {
            .table {
                font-size: 0.7rem;
            }

            .table td {
                max-width: 120px;
            }
        }

        @media (max-width: 992px) {

            /* Allow scroll only on very small screens */
            .table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
            }
        }

        /* DataTables specific - prevent scroll */
        .dataTables_wrapper {
            overflow: visible !important;
        }

        .dataTables_scroll,
        .dataTables_scrollBody {
            overflow: visible !important;
        }

        /* DataTables Custom Styling */
        .dataTables_wrapper {
            font-size: 0.875rem;
        }

        .dataTables_filter input,
        .dataTables_length select {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--sidebar-border);
            border-radius: 6px;
            background-color: var(--card-bg);
            color: var(--body-text);
            transition: all 0.2s ease;
            width: 60% !important;
            min-width: 100px;
        }

        .dataTables_filter input:focus,
        .dataTables_length select:focus {
            outline: none;
            border-color: var(--sidebar-active);
            box-shadow: 0 0 0 3px rgba(66, 161, 115, 0.1);
        }

        .dataTables_filter label,
        .dataTables_length label {
            color: var(--body-text);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .dataTables_info {
            color: var(--body-text) !important;
            opacity: 0.7;
            font-size: 0.875rem;
            padding-top: 0.75rem;
        }

        /* DataTables text in dark theme */
        [data-theme="dark"] .dataTables_wrapper,
        [data-theme="dark"] .dataTables_wrapper * {
            color: var(--body-text) !important;
        }

        [data-theme="dark"] .dataTables_filter input,
        [data-theme="dark"] .dataTables_length select {
            color: var(--body-text) !important;
        }

        [data-theme="dark"] .dataTables_filter label,
        [data-theme="dark"] .dataTables_length label {
            color: var(--body-text) !important;
        }

        .dataTables_paginate {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem;
            margin: 0;
            border-radius: 6px;
            border: 1px solid var(--sidebar-border) !important;
            background-color: var(--card-bg) !important;
            background: var(--card-bg) !important;
            color: var(--body-text) !important;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            min-width: 38px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
            background-color: rgba(66, 161, 115, 0.1) !important;
            background: rgba(66, 161, 115, 0.1) !important;
            border-color: #42a173 !important;
            color: #42a173 !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(66, 161, 115, 0.2) !important;
        }

        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #42a173 0%, #2d7555 100%) !important;
            background-color: #42a173 !important;
            color: #ffffff !important;
            border-color: #42a173 !important;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(66, 161, 115, 0.4) !important;
        }

        .dataTables_paginate .paginate_button.current:hover {
            background-color: #2d7555 !important;
            background: #2d7555 !important;
            border-color: #2d7555 !important;
        }

        /* Override any Bootstrap blue colors on pagination */
        .dataTables_paginate .paginate_button:not(.disabled):not(.current) {
            background-color: var(--card-bg) !important;
            background: var(--card-bg) !important;
        }

        .dataTables_paginate a.paginate_button {
            background-color: var(--card-bg) !important;
            background: var(--card-bg) !important;
        }

        .dataTables_paginate a.paginate_button.current {
            background: linear-gradient(135deg, #42a173 0%, #2d7555 100%) !important;
            background-color: #42a173 !important;
        }

        .dataTables_paginate .paginate_button.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Pagination Icons Enhancement */
        .dataTables_paginate .paginate_button.first,
        .dataTables_paginate .paginate_button.previous,
        .dataTables_paginate .paginate_button.next,
        .dataTables_paginate .paginate_button.last {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .dataTables_paginate .paginate_button.first i,
        .dataTables_paginate .paginate_button.previous i,
        .dataTables_paginate .paginate_button.next i,
        .dataTables_paginate .paginate_button.last i {
            font-size: 0.875rem;
        }

        /* DataTables Top Row Enhancement */
        .dataTables_wrapper .row:first-child {
            margin-bottom: 1rem;
            align-items: center;
        }

        .dataTables_wrapper .row:first-child>div[class*="col-"] {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        /* Show Entries Section */
        .dataTables_length {
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .dataTables_length label {
            margin-bottom: 0;
            white-space: nowrap;
            font-size: 0.875rem;
            color: var(--body-text);
            opacity: 0.8;
            margin-right: 0;
        }

        /* Filter Button Container */
        #filterDropdownContainer {
            display: inline-flex !important;
            align-items: center;
            margin-left: 1rem;
            margin-top: 0;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        #filterDropdownContainer .btn {
            margin-left: 0;
        }

        #filterDropdownContainer select,
        #filterDropdownContainer .table-filter-dropdown {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        #filterDropdownContainer .d-flex {
            display: flex !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* Search Bar Enhancement */
        .dataTables_filter {
            margin-bottom: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            width: 100%;
        }

        .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0;
            width: 100%;
            max-width: 100%;
            justify-content: flex-end;
        }

        .dataTables_filter input {
            flex: 1;
            min-width: 200px;
            max-width: 300px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dataTables_wrapper .row:first-child>div {
                flex-direction: column;
                align-items: stretch !important;
            }

            .dataTables_length {
                width: 100%;
                justify-content: space-between;
            }

            #filterDropdownContainer {
                margin-left: 0;
                width: 100%;
            }

            .dataTables_filter {
                width: 100%;
            }

            .dataTables_filter label {
                max-width: 100%;
            }

            .dataTables_filter input {
                max-width: 100%;
            }
        }

        /* Filter Dropdown Enhancement */
        .dropdown-menu .filter-option {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }

        .dropdown-menu .filter-option:hover {
            background-color: var(--sidebar-hover);
            color: var(--body-text);
        }

        .dropdown-menu .filter-option.active {
            background: linear-gradient(135deg, #42a173 0%, #2d7555 100%) !important;
            background-color: var(--sidebar-active);
            color: #ffffff;
        }

        .dropdown-menu .filter-option.active i {
            color: #ffffff;
        }

        .dropdown-menu .filter-option i {
            width: 18px;
            display: inline-block;
        }

        /* Dropdown Menus */
        .dropdown-menu {
            background-color: var(--card-bg);
            border-color: var(--card-border);
            color: var(--body-text);
        }

        .dropdown-item {
            color: var(--body-text);
        }

        .dropdown-item:hover {
            background-color: var(--sidebar-hover);
            color: var(--body-text);
        }

        .dropdown-header {
            color: var(--body-text);
            opacity: 0.7;
        }

        .dropdown-divider {
            border-color: var(--card-border);
        }

        /* Mobile Styles */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            .overlay.show {
                display: block;
            }
        }

        /* Footer */
        .main-footer {
            background-color: var(--footer-bg);
            color: var(--footer-text);
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--footer-border);
            position: fixed;
            bottom: 0;
            left: var(--sidebar-width);
            right: 0;
            z-index: 100;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, left 0.3s ease;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }

        /* Adjust footer position when sidebar is collapsed on mobile */
        @media (max-width: 768px) {
            .main-footer {
                left: 0;
            }
        }

        /* Theme Toggle - Styles moved to header partial */

        /* Loading Spinner */
        .btn-loading {
            position: relative;
            pointer-events: none;
            opacity: 0.7;
        }

        .btn-loading::after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spinner 0.6s linear infinite;
        }

        @keyframes spinner {
            to {
                transform: rotate(360deg);
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Enhanced Alerts */
        .alert {
            border-radius: 0.5rem;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tooltip Enhancement */
        .tooltip {
            font-size: 0.875rem;
        }

        /* Card Hover Enhancement */
        .stat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15) !important;
        }

        /* Table Row Hover */
        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Modal Enhancement */
        .modal-content {
            border-radius: 0.75rem;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }

        .modal-header {
            border-radius: 0.75rem 0.75rem 0 0;
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border-bottom-color: var(--card-border) !important;
        }

        .modal-body {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }

        .modal-footer {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border-top-color: var(--card-border) !important;
        }

        .modal-title {
            color: var(--body-text) !important;
        }

        .btn-close {
            filter: invert(1);
        }

        [data-theme="light"] .btn-close {
            filter: invert(0);
        }

        /* Badge Pulse Animation */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .badge-pulse {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
        }

        .empty-state i {
            font-size: 4rem;
            opacity: 0.3;
            color: var(--body-text);
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(2px);
        }

        .page-link {
            background: linear-gradient(135deg, #42a173 0%, #2d7555 100%) !important;
            background-color: #42a173 !important;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spinner 0.8s linear infinite;
        }

        /* Override Bootstrap Primary Colors - Modern Purple */
        .btn-primary,
        .bg-primary,
        .border-primary {
            background: linear-gradient(135deg, #42a173 0%, #2d7555 100%) !important;
            background-color: #42a173 !important;
            border-color: #42a173 !important;
            color: #ffffff !important;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: #2d7555 !important;
            border-color: #2d7555 !important;
            color: #ffffff !important;
        }

        .btn-outline-primary {
            color: #42a173 !important;
            border-color: #42a173 !important;
            background: transparent !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary:active {
            background: linear-gradient(135deg, #42a173 0%, #2d7555 100%) !important;
            background-color: #42a173 !important;
            border-color: #42a173 !important;
            color: #ffffff !important;
        }

        .text-primary {
            color: #42a173 !important;
            background: transparent !important;
        }

        .bg-primary {
            background: linear-gradient(135deg, #42a173 0%, #2d7555 100%) !important;
            background-color: #42a173 !important;
        }

        .border-primary {
            border-color: #42a173 !important;
        }

        /* Stat icon primary color - ensure icon is visible */
        .stat-icon.bg-primary.bg-opacity-10 {
            background-color: rgba(66, 161, 115, 0.12) !important;
        }

        .stat-icon.bg-primary.bg-opacity-10 .text-primary {
            color: #2d7555 !important;
        }

        /* Ensure all stat icons have good contrast */
        .stat-icon {
            background-color: rgba(66, 161, 115, 0.1) !important;
        }

        .stat-icon .text-primary {
            color: #2d7555 !important;
        }

        /* Form focus states with new color scheme */
        .form-control:focus,
        .form-select:focus,
        input:not([type="submit"]):not([type="button"]):not([type="reset"]):not([type="checkbox"]):not([type="radio"]):focus,
        textarea:focus {
            border-color: #42a173 !important;
            box-shadow: 0 0 0 0.2rem rgba(66, 161, 115, 0.25) !important;
        }

        /* Links with primary color */
        a.text-primary,
        a.text-primary:hover {
            color: #42a173 !important;
        }

        /* Alerts - ensure text is visible */
        [data-theme="dark"] .alert {
            background-color: var(--card-bg) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .alert-success {
            background-color: rgba(25, 135, 84, 0.2) !important;
            border-color: rgba(25, 135, 84, 0.5) !important;
            color: #75b798 !important;
        }

        [data-theme="dark"] .alert-danger {
            background-color: rgba(220, 53, 69, 0.2) !important;
            border-color: rgba(220, 53, 69, 0.5) !important;
            color: #f1aeb5 !important;
        }

        [data-theme="dark"] .alert-warning {
            background-color: rgba(255, 193, 7, 0.2) !important;
            border-color: rgba(255, 193, 7, 0.5) !important;
            color: #ffda6a !important;
        }

        [data-theme="dark"] .alert-info {
            background-color: rgba(13, 202, 240, 0.2) !important;
            border-color: rgba(13, 202, 240, 0.5) !important;
            color: #6edff6 !important;
        }

        /* Breadcrumbs */
        .breadcrumb {
            background-color: transparent !important;
        }

        .breadcrumb-item a {
            color: var(--body-text) !important;
        }

        .breadcrumb-item.active {
            color: var(--body-text) !important;
            opacity: 0.7;
        }

        /* Ensure all backgrounds use theme */
        [data-theme="dark"] body,
        [data-theme="dark"] html {
            background-color: var(--body-bg) !important;
        }

        [data-theme="light"] body,
        [data-theme="light"] html {
            background-color: var(--body-bg) !important;
        }

        /* List groups */
        [data-theme="dark"] .list-group-item {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="light"] .list-group-item {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .bg-body,
        [data-theme="dark"] .bg-body-tertiary {
            background-color: var(--body-bg) !important;
        }

        [data-theme="light"] .bg-body,
        [data-theme="light"] .bg-body-tertiary {
            background-color: var(--body-bg) !important;
        }

        /* Ensure all divs and containers respect theme */
        [data-theme="dark"] .container,
        [data-theme="dark"] .container-fluid,
        [data-theme="dark"] .row {
            background-color: transparent !important;
        }

        [data-theme="light"] .container,
        [data-theme="light"] .container-fluid,
        [data-theme="light"] .row {
            background-color: transparent !important;
        }

        /* Nav tabs */
        [data-theme="dark"] .nav-tabs .nav-link {
            color: var(--body-text) !important;
            background-color: var(--card-bg) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .nav-tabs .nav-link.active {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border-color: var(--sidebar-active) !important;
        }

        [data-theme="light"] .nav-tabs .nav-link {
            color: var(--body-text) !important;
            background-color: var(--card-bg) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="light"] .nav-tabs .nav-link.active {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border-color: var(--sidebar-active) !important;
        }

        /* Tooltips */
        [data-theme="dark"] .tooltip .tooltip-inner {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border: 1px solid var(--card-border) !important;
        }

        [data-theme="light"] .tooltip .tooltip-inner {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
            border: 1px solid var(--card-border) !important;
        }

        /* Popovers */
        [data-theme="dark"] .popover {
            background-color: var(--card-bg) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .popover-header {
            background-color: var(--sidebar-header-bg) !important;
            color: var(--body-text) !important;
            border-bottom-color: var(--card-border) !important;
        }

        [data-theme="dark"] .popover-body {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }

        [data-theme="light"] .popover {
            background-color: var(--card-bg) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="light"] .popover-header {
            background-color: var(--sidebar-header-bg) !important;
            color: var(--body-text) !important;
            border-bottom-color: var(--card-border) !important;
        }

        [data-theme="light"] .popover-body {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    @include('layouts.partials.sidebar')

    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        @include('layouts.partials.header')

        <!-- Page Content -->
        <div class="content-wrapper">
            @include('layouts.partials.breadcrumbs')

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        @include('layouts.partials.footer')
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        // Check if current page is dashboard
        const isDashboard = window.location.pathname === '/dashboard' || window.location.pathname === '/admin' || window.location.pathname === '/manager' || window.location.pathname === '/employee';

        // Notification Management
        function loadNotifications() {
            // Hide notifications on dashboard
            if (isDashboard) {
                document.getElementById('notificationDropdown').style.display = 'none';
                return;
            }

            fetch('{{ route("notifications.index") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notificationBadge');
                    const itemsContainer = document.getElementById('notificationItems');
                    const markAllBtn = document.getElementById('markAllReadBtn');

                    // Update badge
                    if (data.unread_count > 0) {
                        badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
                        badge.style.display = 'block';
                    } else {
                        badge.style.display = 'none';
                    }

                    // Update notification items
                    if (data.notifications.length > 0) {
                        itemsContainer.innerHTML = '';
                        data.notifications.forEach(notification => {
                            const item = document.createElement('li');
                            item.className = 'notification-item';
                            const link = notification.link || '#';
                            const timeAgo = getTimeAgo(notification.created_at);

                            item.innerHTML = `
                                <a class="dropdown-item ${!notification.is_read ? 'fw-semibold' : ''}" href="${link}" onclick="markAsRead(${notification.id}, event)">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="small fw-semibold">${escapeHtml(notification.title)}</div>
                                            <div class="small text-muted" style="font-size: 0.75rem;">${escapeHtml(notification.message)}</div>
                                            <div class="small text-muted mt-1" style="font-size: 0.65rem;">${timeAgo}</div>
                                        </div>
                                        ${!notification.is_read ? '<span class="badge bg-primary rounded-pill ms-2" style="font-size: 0.5rem;">New</span>' : ''}
                                    </div>
                                </a>
                            `;
                            itemsContainer.appendChild(item);
                        });
                        markAllBtn.style.display = 'block';
                    } else {
                        itemsContainer.innerHTML = '<div class="text-center p-3"><small class="text-muted">No notifications</small></div>';
                        markAllBtn.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                });
        }

        function markAsRead(notificationId, event) {
            event.preventDefault();
            const link = event.target.closest('a').href;

            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reload notifications
                        loadNotifications();
                        // Navigate to link
                        if (link && link !== '#') {
                            window.location.href = link;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                    // Still navigate to link
                    if (link && link !== '#') {
                        window.location.href = link;
                    }
                });
        }

        function markAllAsRead() {
            fetch('{{ route("notifications.read-all") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadNotifications();
                    }
                })
                .catch(error => {
                    console.error('Error marking all as read:', error);
                });
        }

        function getTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffInSeconds = Math.floor((now - date) / 1000);

            if (diffInSeconds < 60) return 'Just now';
            if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + 'm ago';
            if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + 'h ago';
            if (diffInSeconds < 604800) return Math.floor(diffInSeconds / 86400) + 'd ago';
            return date.toLocaleDateString();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Theme Management
        function getTheme() {
            return localStorage.getItem('theme') || 'light';
        }

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            updateThemeIcon(theme);
        }

        function updateThemeIcon(theme) {
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                if (theme === 'dark') {
                    themeToggle.innerHTML = '<i class="bi bi-sun"></i>';
                } else {
                    themeToggle.innerHTML = '<i class="bi bi-moon"></i>';
                }
            }
        }

        function toggleTheme() {
            const currentTheme = getTheme();
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            setTheme(newTheme);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function () {
            // Theme initialization
            const savedTheme = getTheme();
            setTheme(savedTheme);

            // Theme toggle button
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                themeToggle.addEventListener('click', toggleTheme);
            }

            // Notifications
            if (!isDashboard) {
                loadNotifications();
                // Refresh notifications every 30 seconds
                setInterval(loadNotifications, 30000);
            }

            // Mark all as read button
            document.getElementById('markAllReadBtn')?.addEventListener('click', function (e) {
                e.preventDefault();
                markAllAsRead();
            });

            // Mobile menu toggle
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            if (menuToggle) {
                menuToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                });
            }

            // Close sidebar when clicking on a link (mobile)
            const sidebarLinks = document.querySelectorAll('.sidebar-menu-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('show');
                        overlay.classList.remove('show');
                    }
                });
            });

            // Form loading states
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                    if (submitBtn && !submitBtn.classList.contains('no-loading')) {
                        submitBtn.classList.add('btn-loading');
                        submitBtn.disabled = true;
                        const originalText = submitBtn.innerHTML;
                        submitBtn.dataset.originalText = originalText;
                        submitBtn.innerHTML = '<span style="opacity: 0;">' + originalText + '</span>';
                    }
                });
            });

            // Delete confirmation
            const deleteForms = document.querySelectorAll('form[action*="destroy"], form[action*="delete"]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                        e.preventDefault();
                    }
                });
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 500);
                }, 5000);
            });

            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Smooth scroll to top on page navigation
            window.addEventListener('beforeunload', function () {
                window.scrollTo(0, 0);
            });
        });
    </script>

    @stack('scripts')
</body>

</html>