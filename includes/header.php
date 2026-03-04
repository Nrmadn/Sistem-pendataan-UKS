<?php
require_login();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Sistem UKS Jambesari</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/style.css">
    
    <!-- Dark Theme Fix - Force Override -->
    <style>
        /* Force Table Dark */
        table, table tbody, table tbody tr, table tbody td,
        .table, .table tbody, .table tbody tr, .table tbody td {
            background-color: #1e293b !important;
            color: #f8fafc !important;
        }
        
        table tbody tr:hover, .table tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.08) !important;
        }
        
        table thead th, .table thead th {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            color: white !important;
        }
        
        /* Force Dropdown Dark */
        .dropdown-menu {
            background-color: #1e293b !important;
            border: 1px solid rgba(59, 130, 246, 0.3) !important;
        }
        
        .dropdown-item {
            color: #f8fafc !important;
            background: transparent !important;
        }
        
        .dropdown-item:hover {
            background-color: rgba(59, 130, 246, 0.15) !important;
            color: #93c5fd !important;
        }
        
        .bg-white, .bg-light {
            background-color: #1e293b !important;
        }
        
        /* Fix SEMUA Select & Input Dropdown */
        select,
        select.form-select,
        select.form-control,
        .dataTables_length select,
        .dataTables_wrapper select,
        input[type="date"] {
            background-color: #1e293b !important;
            border: 2px solid rgba(59, 130, 246, 0.15) !important;
            color: #f8fafc !important;
            padding: 0.75rem 2.5rem 0.75rem 1rem !important;
            border-radius: 10px !important;
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%233b82f6' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 16px 12px !important;
        }
        
        /* Input date fix */
        input[type="date"] {
            background-image: none !important;
            padding-right: 1rem !important;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(0.6) sepia(1) saturate(5) hue-rotate(175deg);
            cursor: pointer;
        }
        
        /* Option dropdown */
        select option,
        select.form-select option,
        .dataTables_length select option,
        .dataTables_wrapper select option {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            padding: 0.5rem !important;
        }
        
        /* Input text & search */
        input.form-control,
        .dataTables_filter input {
            background-color: #1e293b !important;
            border: 2px solid rgba(59, 130, 246, 0.15) !important;
            color: #f8fafc !important;
            border-radius: 10px !important;
        }
        
        input.form-control:focus,
        select.form-select:focus,
        select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
        }
        
        /* Placeholder */
        input::placeholder,
        select::placeholder {
            color: #94a3b8 !important;
        }
    </style>
</head>
<body>
    <div class="wrapper">