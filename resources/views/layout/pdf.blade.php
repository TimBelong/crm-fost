<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>@yield('title', 'PDF Document')</title>
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #2c3e50;
            background-color: #ffffff;
        }
        
        /* Page Layout */
        .page {
            width: 80%;
            max-width: 210mm;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }
    
        
        .invoice-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .invoice-subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 20px;
        }
        
        .invoice-number {
            position: absolute;
            top: 30px;
            right: 30px;
            text-align: right;
        }
        
        .invoice-number h2 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .invoice-details {
            font-size: 12px;
            line-height: 1.6;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-locked {
            background-color: #f39c12;
            color: #2c3e50;
        }
        
        .status-unlocked {
            background-color: #27ae60;
            color: white;
        }
        
        /* Section Headers */
        .section-header {
            background: #ecf0f1;
            padding: 15px 20px;
            margin: 25px 0 15px 0;
            border-left: 4px solid #3498db;
            border-radius: 0 4px 4px 0;
        }
        
        .section-header h3 {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin: 0;
        }
        
        /* Info Cards */
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .info-card {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 15px;
        }
        
        .info-card:last-child {
            padding-right: 0;
            padding-left: 15px;
        }
        
        .card {
            background: white;
            border: 1px solid #bdc3c7;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        
        .card-header {
            background: #34495e;
            color: white;
            padding: 12px 15px;
            font-weight: bold;
            font-size: 12px;
        }
        
        .card-header.primary { background: #3498db; }
        .card-header.success { background: #27ae60; }
        .card-header.info { background: #17a2b8; }
        .card-header.warning { background: #f39c12; }
        
        .card-body {
            padding: 15px;
        }
        
        .field {
            margin-bottom: 12px;
        }
        
        .field:last-child {
            margin-bottom: 0;
        }
        
        .field-label {
            font-size: 10px;
            color: #7f8c8d;
            text-transform: uppercase;
            margin-bottom: 2px;
            display: block;
        }
        
        .field-value {
            font-size: 12px;
            color: #2c3e50;
            font-weight: 500;
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            color: #95a5a6;
            font-style: italic;
            background: #f8f9fa;
            border: 1px dashed #dee2e6;
            border-radius: 4px;
        }
        
        /* Tables */
        .table-container {
            margin-bottom: 25px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid #bdc3c7;
            border-radius: 6px;
            overflow: hidden;
        }
        
        .data-table thead {
            background: #ecf0f1;
        }
        
        .data-table th {
            padding: 12px 10px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
            color: #2c3e50;
            text-transform: uppercase;
            border-bottom: 2px solid #bdc3c7;
        }
        
        .data-table td {
            padding: 10px;
            font-size: 11px;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .data-table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            padding-top: 1px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .badge-primary { background: #3498db; color: white; }
        .badge-success { background: #27ae60; color: white; }
        .badge-info { background: #17a2b8; color: white; }
        .badge-warning { background: #f39c12; color: #2c3e50; }
        .badge-secondary { background: #95a5a6; color: white; }
        
        /* Invoice Items */
        .invoice-item {
            background: white;
            border: 1px solid #bdc3c7;
            border-radius: 6px;
            margin-bottom: 50px;
            overflow: hidden;
        }

        .invoice-item .badge{
            transform: translateY(5px);
        }
        
        .item-header {
            background: #34495e;
            color: white;
            padding: 12px 15px;
            display: table;
            width: 100%;
        }
        
        .item-title {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            font-weight: bold;
            font-size: 12px;
        }
        
        .item-date {
            display: table-cell;
            text-align: right;
            font-size: 10px;
            opacity: 0.9;
        }
        
        .item-body {
            padding: 15px;
        }
        
        .item-row {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .item-info {
            display: table-cell;
            width: 65%;
            vertical-align: top;
            padding-right: 15px;
        }
        
        .item-total {
            display: table-cell;
            width: 35%;
            vertical-align: top;
            text-align: center;
        }
        
        .total-box {
            background: #e8f5e8;
            border: 2px solid #27ae60;
            border-radius: 6px;
            padding: 15px;
        }
        
        .total-label {
            font-size: 10px;
            color: #27ae60;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .total-amount {
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
        }
        
        .discount-badge {
            background: #27ae60;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 9px;
            margin-top: 8px;
            display: inline-block;
        }
        
        /* Alerts */
        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin: 15px 0;
            border-left: 4px solid;
        }
        
        .alert-info {
            background: #e3f2fd;
            border-left-color: #2196f3;
            color: #0d47a1;
        }
        
        .alert-warning {
            background: #fff3e0;
            border-left-color: #ff9800;
            color: #e65100;
        }
        
        .alert-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 8px;
        }
        
        .alert-content {
            font-size: 10px;
            line-height: 1.4;
        }
        
        .wage-grid {
            display: table;
            width: 100%;
        }
        
        .wage-item {
            display: table-cell;
            width: 33.333%;
            padding: 0 8px;
            vertical-align: top;
        }
        
        .wage-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            text-align: center;
            margin-bottom: 8px;
        }
        
        .wage-id {
            font-size: 8px;
            background: #95a5a6;
            color: white;
            padding: 2px 6px;
            border-radius: 10px;
            margin-bottom: 8px;
            display: inline-block;
        }
        
        .wage-amount {
            font-size: 11px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 4px;
        }
        
        .wage-hours {
            font-size: 10px;
            color: #7f8c8d;
        }
        
        /* Summary Section */
        .summary-section {
            background: #f8f9fa;
            border: 2px solid #27ae60;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
        }
        
        .summary-header {
            background: #27ae60;
            color: white;
            padding: 12px 20px;
            margin: -20px -20px 20px -20px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .summary-row {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .summary-item {
            display: table-cell;
            width: 50%;
            padding: 0 10px;
        }
        
        .summary-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            text-align: center;
        }
        
        .summary-label {
            font-size: 10px;
            color: #7f8c8d;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        
        .summary-amount {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .grand-total {
            background: #27ae60;
            color: white;
            border-radius: 6px;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }
        
        .grand-total-label {
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        
        .grand-total-amount {
            font-size: 28px;
            font-weight: bold;
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #ecf0f1;
            text-align: center;
            color: #7f8c8d;
            font-size: 10px;
        }
        
        .footer-row {
            display: table;
            width: 100%;
        }
        
        .footer-col {
            display: table-cell;
            width: 33.333%;
            text-align: center;
            padding: 10px;
        }
        
        .footer-icon {
            font-size: 14px;
            margin-bottom: 5px;
            display: block;
        }
        
        .footer-label {
            font-size: 9px;
            text-transform: uppercase;
            margin-bottom: 3px;
            color: #bdc3c7;
        }
        
        .footer-value {
            font-size: 10px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        /* Responsive adjustments for PDF */
        @media print {
            body { font-size: 10px; }
            .page { padding: 15px; }
            .invoice-header { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="page">
        @yield('content')
    </div>
</body>
</html>