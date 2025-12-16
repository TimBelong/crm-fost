@php use App\Livewire\Forms\InvoicesForm;
    use App\Livewire\Invoices\Components\InvoiceComponent;
use Illuminate\Support\Str; @endphp
@extends('layout.pdf')

@section('title', 'Faktura #' . $invoice->getId())

@section('content')
    @php
        /**
         * @var InvoicesForm $form
         * @var InvoiceComponent $component
         */
    @endphp

    <style>
        /* Professional Invoice Styles */
        .inv-wrapper {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            color: #1a1a1a;
        }

        /* Invoice Item Cards */
        .inv-item-card {
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #ffffff;
            overflow: hidden;
        }

        .inv-item-header {
            background: linear-gradient(135deg, #2c5aa0 0%, #1e4078 100%);
            color: #fff;
            padding: 10px 15px;
        }

        .inv-item-header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inv-item-left {
            width: 50%;
        }

        .inv-item-number {
            font-weight: bold;
            font-size: 12px;
            color: #1a1a1a;
        }

        .inv-item-date {
            font-size: 11px;
            text-align: left;
            color: #1a1a1a;
        }

        .inv-item-total {
            font-size: 14px;
            font-weight: bold;
            text-align: right;
            width: 30%;
            color: #1a1a1a;
        }

        .inv-item-body {
            padding: 15px;
        }

        .inv-item-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .inv-item-col {
            width: 50%;
            vertical-align: top;
            padding: 5px 10px;
        }

        .inv-field {
            margin-bottom: 8px;
            font-size: 10px;
        }

        .inv-field-label {
            color: #6c757d;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
            margin-bottom: 2px;
            display: block;
        }

        .inv-field-value {
            color: #1a1a1a;
            font-weight: 700;
            font-size: 12px;
        }

        .inv-field-value-large {
            color: #2c5aa0;
            font-weight: 700;
            font-size: 14px;
        }

        .inv-wage-rates-box {
            background: #fff9e6;
            border: 1px solid #ffc107;
            border-left: 3px solid #ffc107;
            border-radius: 4px;
            padding: 8px;
            margin-top: 10px;
        }

        .inv-wage-rates-title {
            font-size: 9px;
            font-weight: bold;
            color: #856404;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .inv-wage-item {
            display: inline-block;
            background: #fff;
            border: 1px solid #ffc107;
            border-radius: 4px;
            padding: 4px 8px;
            margin: 2px 4px 2px 0;
            font-size: 9px;
        }

        .inv-wage-amount {
            color: #495057;
            font-weight: bold;
        }

        .inv-wage-hours {
            color: #6c757d;
        }

        .inv-discount-badge {
            background: #d4edda;
            color: #155724;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
            display: inline-block;
        }

        .inv-header {
            border-bottom: 4px solid #2c5aa0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .inv-header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inv-header-left {
            width: 55%;
            vertical-align: top;
        }

        .inv-header-right {
            width: 45%;
            vertical-align: top;
            text-align: right;
        }

        .inv-company-name {
            font-size: 22px;
            font-weight: bold;
            color: #2c5aa0;
            margin-bottom: 5px;
        }

        .inv-company-meta {
            font-size: 10px;
            color: #666;
            line-height: 1.6;
        }

        .inv-title {
            font-size: 32px;
            font-weight: bold;
            text-transform: uppercase;
            color: #2c5aa0;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .inv-number {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #1a1a1a;
        }

        .inv-date {
            font-size: 11px;
            color: #666;
        }

        .inv-info-section {
            margin: 25px 0 30px 0;
        }

        .inv-info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inv-info-left {
            width: 48%;
            vertical-align: top;
            padding: 15px;
            background: #f8f9fa;
            border: 2px solid #e1e8ed;
            border-radius: 6px;
        }

        .inv-info-spacer {
            width: 4%;
        }

        .inv-info-right {
            width: 48%;
            vertical-align: top;
            padding: 15px;
            background: #ffffff;
            border: 2px solid #e1e8ed;
            border-radius: 6px;
        }

        .inv-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #2c5aa0;
            font-weight: bold;
            margin-bottom: 8px;
            display: block;
            letter-spacing: 0.5px;
        }

        .inv-client-name {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #1a1a1a;
        }

        .inv-client-info {
            font-size: 10px;
            color: #666;
        }

        .inv-detail-line {
            margin-bottom: 8px;
            font-size: 11px;
            line-height: 1.5;
        }

        .inv-detail-line strong {
            color: #666;
            display: inline-block;
            width: 120px;
            font-weight: 600;
        }

        .inv-detail-line span {
            color: #1a1a1a;
            font-weight: 500;
        }

        .inv-section-title {
            font-size: 13px;
            font-weight: bold;
            margin: 25px 0 12px 0;
            padding: 8px 0 8px 12px;
            background: #f0f4f8;
            border-left: 4px solid #2c5aa0;
            text-transform: uppercase;
            color: #2c5aa0;
            letter-spacing: 0.5px;
        }

        .inv-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10px;
            border: 1px solid #d0d7de;
        }

        .inv-table thead {
            background: linear-gradient(180deg, #2c5aa0 0%, #234a87 100%);
            color: #fff;
        }

        .inv-table th {
            padding: 10px 8px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .inv-table th:last-child {
            border-right: none;
        }

        .inv-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e1e8ed;
            vertical-align: top;
            border-right: 1px solid #f0f0f0;
        }

        .inv-table td:last-child {
            border-right: none;
        }

        .inv-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .inv-table tbody tr:hover {
            background: #f0f4f8;
        }

        .inv-item-desc {
            font-size: 9px;
            color: #666;
            margin-top: 4px;
            line-height: 1.5;
        }

        .inv-wage-box {
            font-size: 8px;
            color: #444;
            margin-top: 5px;
            padding: 5px 6px;
            background: #fff3cd;
            border-radius: 3px;
            border-left: 2px solid #ffc107;
        }

        .inv-discount-note {
            font-size: 8px;
            color: #28a745;
            font-style: italic;
        }

        .inv-align-center {
            text-align: center;
        }

        .inv-align-right {
            text-align: right;
        }

        .inv-totals {
            margin-top: 25px;
            margin-bottom: 25px;
        }

        .inv-totals-table {
            width: 100%;
            border-collapse: collapse;
        }

        .inv-totals-spacer {
            width: 55%;
        }

        .inv-totals-content {
            width: 45%;
            background: #f8f9fa;
            padding: 12px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }

        .inv-total-row {
            border-bottom: 1px solid #e9ecef;
            padding: 5px 0;
        }

        .inv-total-row:last-of-type {
            border-bottom: 1px solid #adb5bd;
            margin-bottom: 8px;
            padding-bottom: 6px;
        }

        .inv-total-row-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .inv-total-lbl {
            font-size: 10px;
            font-weight: 600;
            text-align: right;
            padding-right: 12px;
            color: #495057;
        }

        .inv-total-val {
            font-size: 10px;
            text-align: right;
            width: 110px;
            font-weight: 600;
            color: #212529;
        }

        .inv-grand-total {
            background: #343a40;
            color: #ffffff;
            padding: 10px;
            margin-top: 8px;
            border-radius: 4px;
        }

        .inv-grand-lbl {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: right;
            padding-right: 12px;
            letter-spacing: 0.5px;
        }

        .inv-grand-val {
            font-size: 13px;
            font-weight: bold;
            text-align: right;
            width: 110px;
        }

        .inv-notes {
            margin-top: 30px;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #2c5aa0;
            border-radius: 4px;
        }

        .inv-notes-title {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #2c5aa0;
            text-transform: uppercase;
        }

        .inv-notes-content {
            font-size: 9px;
            color: #495057;
            line-height: 1.5;
        }

        .inv-footer {
            margin-top: 50px;
            padding-top: 15px;
            border-top: 2px solid #e1e8ed;
            text-align: center;
            font-size: 9px;
            color: #6c757d;
            line-height: 1.6;
        }

        .inv-footer-highlight {
            color: #2c5aa0;
            font-weight: bold;
        }

        /* Materials Table Specific Styles */
        .inv-materials-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 9px;
        }

        .inv-materials-table th,
        .inv-materials-table td {
            padding: 8px 6px;
            border: 1px solid #d0d7de;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Column widths for materials table */
        .inv-material-name {
            width: 40%;
            text-align: left;
            color: #1a1a1a;
        }

        .inv-material-package {
            width: 15%;
            text-align: center;
            color: #1a1a1a;
        }

        .inv-material-price {
            width: 15%;
            text-align: right;
            color: #1a1a1a;
        }

        .inv-material-qty {
            width: 12%;
            text-align: center;
            color: #1a1a1a;
        }

        .inv-material-total {
            width: 18%;
            text-align: right;
            color: #1a1a1a;
        }

        /* Cell styles */
        .inv-material-name-cell {
            width: 40%;
            padding: 8px 6px;
        }

        .inv-material-name-text {
            font-weight: 600;
            font-size: 9px;
            line-height: 1.3;
            word-break: break-word;
            hyphens: auto;
        }

        .inv-material-package-cell {
            width: 15%;
            text-align: center;
            font-size: 8px;
            color: #666;
        }

        .inv-material-price-cell {
            width: 15%;
            text-align: right;
            font-size: 8px;
        }

        .inv-material-qty-cell {
            width: 12%;
            text-align: center;
            font-weight: 700;
            font-size: 9px;
            color: #495057;
        }

        .inv-material-total-cell {
            width: 18%;
            text-align: right;
            font-size: 9px;
            color: #28a745;
        }

        .inv-na-value {
            color: #adb5bd;
            font-style: italic;
        }
    </style>

    <div class="inv-wrapper">
        <!-- Header -->
        <div class="inv-header">
            <table class="inv-header-table">
                <tr>
                    <td class="inv-header-left">
                        <div class="inv-company-name">{{ config('app.name') }}</div>
                        <div class="inv-company-meta">
                            Vygenerováno: {{ now()->format('d.m.Y H:i') }}
                        </div>
                    </td>
                    <td class="inv-header-right">
                        <div class="inv-title">FAKTURA</div>
                        <div class="inv-number">Číslo: #{{ $invoice->getId() }}</div>
                        <div class="inv-date">Datum: {{ $invoice->created_at->format('d.m.Y') }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Info Section -->
        <div class="inv-info-section">
            <table class="inv-info-table">
                <tr>
                    <td class="inv-info-left">
                        <span class="inv-label">Fakturováno pro:</span>
                        @if($form->clientBranch)
                            <div class="inv-client-name">{{ $form->getBranchName() }}</div>
                            <div class="inv-client-info">Pobočka klienta</div>
                        @else
                            <div class="inv-client-info">Informace o pobočce nejsou k dispozici</div>
                        @endif
                    </td>
                    <td class="inv-info-spacer"></td>
                    <td class="inv-info-right">
                        @if($form->getAccountingMonth() && $form->getAccountingYear())
                            <div class="inv-detail-line">
                                <strong>Období:</strong>
                                <span>{{ $form->getAccountingMonth() }}/{{ $form->getAccountingYear() }}</span>
                            </div>
                        @endif

                        @if($form->getTaxMode())
                            <div class="inv-detail-line">
                                <strong>Daňový režim:</strong> <span>{{ $form->getTaxMode() }}</span>
                            </div>
                        @endif

                        @if($form->getSchedulingType())
                            <div class="inv-detail-line">
                                <strong>Plánování:</strong> <span>{{ $form->getSchedulingType() }}</span>
                            </div>
                        @endif

                        @if($form->getOrdersId() && count($form->getOrdersId()) > 0)
                            <div class="inv-detail-line">
                                <strong>Objednávky:</strong> <span>{{ count($form->getOrdersId()) }} ks</span>
                            </div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <!-- Invoice Items -->
        @if($form->getInvoiceItems() && count($form->getInvoiceItems()) > 0)
            <div class="inv-section-title">Položky faktury ({{ count($form->getInvoiceItems()) }})</div>

            @foreach($form->getInvoiceItems() as $index => $item)
                @php
                    $transportationRate = (float) ($item->getTransportationRate() ?? 0);
                    $transportationFinal = $item->getDiscountAvailability()
                        ? $transportationRate - ($transportationRate * $item->getDiscount() / 100)
                        : $transportationRate;
                @endphp

                <div class="inv-item-card">
                    <!-- Card Header -->
                    <div class="inv-item-header">
                        <table class="inv-item-header-table">
                            <tr>
                                <td class="inv-item-left">
                                    <p class="inv-item-number">Položka #{{ $index + 1 }}</p>
                                    <p class="inv-item-date">{{ $item->getDateTz() ?: 'Datum nespecifikován' }}</p>
                                </td>
                                <td></td>
                                <td class="inv-item-total">{{ number_format((float) $item->getTotalPrice(), 2) }} Kč</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Card Body -->
                    <div class="inv-item-body">
                        <table class="inv-item-grid">
                            <tr>
                                <td class="inv-item-col">
                                    <div class="inv-field">
                                        <span class="inv-field-label">Celková částka za práci:</span>
                                        <div class="inv-field-value-large">
                                            {{ number_format((float) ($item->getTotalWorkAmount() ?? 0), 2) }}
                                            Kč
                                        </div>
                                    </div>

                                    @if($transportationRate > 0)
                                        <div class="inv-field">
                                            <span class="inv-field-label">Doprava:</span>
                                            <div class="inv-field-value">
                                                {{ number_format($transportationFinal, 2) }} Kč
                                                @if($item->getDiscountAvailability())
                                                    <span class="inv-discount-badge">Sleva {{ $item->getDiscount() }}%</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </td>

                                <td class="inv-item-col">
                                    @if($item->getWarehouse())
                                        <div class="inv-field">
                                            <span class="inv-field-label">Sklad:</span>
                                            <div class="inv-field-value">{{ number_format((float) $item->getWarehouse(), 2) }}
                                                Kč
                                            </div>
                                        </div>
                                    @endif
                                    <div class="inv-field">
                                        <span class="inv-field-label">Počet pracovníků:</span>
                                        <div class="inv-field-value">{{ $item->getWorkersQty() ?? 0 }}</div>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        @if($item->getWageRates() && count($item->getWageRates()) > 0)
                            <div class="inv-wage-rates-box">
                                <div class="inv-wage-rates-title">Mzdové sazby</div>
                                @foreach($item->getWageRates() as $wageRate)
                                    <div class="inv-wage-item">
                                        <span
                                            class="inv-wage-amount">{{ $wageRate->getAmount() ? number_format((float) $wageRate->getAmount(), 2) : 'N/A' }}
                                            Kč</span>
                                        <span class="inv-wage-hours">({{ $wageRate->getHours() ?: 'N/A' }} hodin)</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif

        <!-- Materials -->
        @if($form->materials && count($form->materials) > 0)
            <div class="inv-section-title">Materiály ({{ count($form->materials) }})</div>

            <table class="inv-table inv-materials-table">
                <thead>
                    <tr>
                        <th class="inv-material-name">Název materiálu</th>
                        <th class="inv-material-package">Balení</th>
                        <th class="inv-material-price">Cena/bal.</th>
                        <th class="inv-material-qty">Množství</th>
                        <th class="inv-material-total">Celkem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($form->materials as $material)
                        <tr>
                            <td class="inv-material-name-cell">
                                <div class="inv-material-name-text">
                                    {{ Str::limit($material->getName(), 45, '...') }}
                                </div>
                            </td>
                            <td class="inv-material-package-cell">
                                {{ Str::limit($material->getPackageSize() ?: '—', 12, '...') }}
                            </td>
                            <td class="inv-material-price-cell">
                                @if($material->getPackagePrice())
                                    {{ number_format((float) $material->getPackagePrice(), 2) }}
                                @else
                                    <span class="inv-na-value">—</span>
                                @endif
                            </td>
                            <td class="inv-material-qty-cell">
                                {{ $material->getQuantity() ?: '—' }}
                            </td>
                            <td class="inv-material-total-cell">
                                <strong>{{ number_format((float) $material->getTotalPrice(), 2) }}</strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Totals -->
        <div class="inv-totals">
            <table class="inv-totals-table">
                <tr>
                    <td class="inv-totals-spacer"></td>
                    <td class="inv-totals-content">
                        @php
                            $totalWork = collect($form->getInvoiceItems())->sum(fn($item) => (float) ($item->getTotalWorkAmount() ?? 0));
                            $totalTransportation = collect($form->getInvoiceItems())->sum(function ($item) {
                                $rate = (float) ($item->getTransportationRate() ?? 0);
                                return $item->getDiscountAvailability()
                                    ? $rate - ($rate * $item->getDiscount() / 100)
                                    : $rate;
                            });
                            $totalWarehouse = collect($form->getInvoiceItems())->sum(fn($item) => (float) ($item->getWarehouse() ?? 0));
                            $totalMaterials = $form->materials && count($form->materials) > 0 ? (float) $component->calculateTotalMaterials() : 0;
                            $calculatedGrandTotal = $totalWork + $totalTransportation + $totalWarehouse + $totalMaterials;
                        @endphp

                        @if($totalWork > 0)
                            <div class="inv-total-row">
                                <table class="inv-total-row-table">
                                    <tr>
                                        <td class="inv-total-lbl">Práce celkem:</td>
                                        <td class="inv-total-val">
                                            <strong>{{ number_format($totalWork, 2) }} Kč</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        @endif

                        @if($totalTransportation > 0)
                            <div class="inv-total-row">
                                <table class="inv-total-row-table">
                                    <tr>
                                        <td class="inv-total-lbl">Doprava celkem:</td>
                                        <td class="inv-total-val">
                                            <strong>{{ number_format($totalTransportation, 2) }} Kč</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        @endif

                        @if($totalWarehouse > 0)
                            <div class="inv-total-row">
                                <table class="inv-total-row-table">
                                    <tr>
                                        <td class="inv-total-lbl">Sklad celkem:</td>
                                        <td class="inv-total-val">
                                            <strong>{{ number_format($totalWarehouse, 2) }} Kč</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        @endif

                        @if($form->materials && count($form->materials) > 0)
                            <div class="inv-total-row">
                                <table class="inv-total-row-table">
                                    <tr>
                                        <td class="inv-total-lbl">Materiály:</td>
                                        <td class="inv-total-val">
                                            <strong>{{ number_format((float) $component->calculateTotalMaterials(), 2) }}
                                                Kč</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        @endif

                        <div class="inv-grand-total">
                            <table class="inv-total-row-table">
                                <tr>
                                    <td class="inv-grand-lbl">Celkem k úhradě:</td>
                                    <td class="inv-grand-val">
                                        {{ number_format($calculatedGrandTotal, 2) }} Kč
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Related Orders -->
        @if($form->getOrdersId() && count($form->getOrdersId()) > 0)
            <div class="inv-notes">
                <div class="inv-notes-title">Související objednávky:</div>
                <div class="inv-notes-content">
                    @foreach($form->getOrdersId() as $index => $order)
                        {{ $order['text'] ?? 'N/A' }}{{ $index < count($form->getOrdersId()) - 1 ? ', ' : '' }}
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="inv-footer">
            <div style="margin-bottom: 5px;">
                Dokument vygenerován systémem <span class="inv-footer-highlight">{{ config('app.name') }}</span>
            </div>
            <div>
                Datum a čas: {{ now()->format('d.m.Y H:i:s') }} |
                Faktura č. <span class="inv-footer-highlight">#{{ $invoice->getId() }}</span>
            </div>
        </div>
    </div>
@endsection