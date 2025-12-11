<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrow Car Hire - Invoice</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f5f5f5;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
        }
        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo-img {
            width: 100px;
            height: auto;
        }
        .company-name {
            color: #2a9d8f;
        }
        .company-name h1 {
            font-size: 42px;
            font-weight: bold;
            letter-spacing: -1px;
        }
        .company-name p {
            font-size: 14px;
            margin-top: -5px;
        }
        .invoice-title {
            font-size: 36px;
            font-weight: bold;
        }
        .company-details {
            margin-bottom: 30px;
            font-size: 13px;
            line-height: 1.6;
        }
        .invoice-details {
            text-align: right;
            font-size: 13px;
            line-height: 1.8;
        }
        .bill-to {
            background-color: #2a9d8f;
            color: white;
            padding: 8px 15px;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 13px;
        }
        .client-name {
            padding: 8px 15px;
            margin-bottom: 30px;
            font-size: 13px;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .invoice-table th {
            background-color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
        }
        .invoice-table th:last-child,
        .invoice-table td:last-child {
            text-align: right;
        }
        .invoice-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        .payment-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }
        .payment-details {
            background-color: #e8f4f3;
            padding: 15px;
            border-left: 4px solid #2a9d8f;
            flex: 1;
            max-width: 300px;
        }
        .payment-details h3 {
            color: #2a9d8f;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .payment-details p {
            font-size: 12px;
            line-height: 1.8;
            margin: 3px 0;
        }
        .totals {
            text-align: right;
            flex: 1;
        }
        .totals-row {
            display: flex;
            justify-content: flex-end;
            padding: 8px 0;
            font-size: 14px;
        }
        .totals-row span:first-child {
            margin-right: 40px;
            font-weight: bold;
        }
        .totals-row span:last-child {
            min-width: 100px;
            text-align: right;
        }
        .total-final {
            border-top: 2px solid #333;
            padding-top: 12px;
            margin-top: 5px;
            font-weight: bold;
        }
        @media print {
            body {
                padding: 0;
                background-color: white;
            }
            .invoice-container {
                box-shadow: none;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <div>
                <div class="logo-section">
                    <img src="{{ asset('arrowlogo1.png') }}" alt="Arrow Car Hire" class="logo-img img-fluid" style="max-width: 100%;">
                    <div class="company-name">
                        
                    </div>
                </div>
                <div class="company-details">
                    <p>57 Hallsville Road</p>
                    <p>London</p>
                    <p>E16 1EE</p>
                    <p>info@arrowcarhire.co.uk</p>
                    <p>www.arrowcarhire.co.uk</p>
                </div>
            </div>
            <div>
                <h2 class="invoice-title">INVOICE</h2>
                <div class="invoice-details">
                    <p><strong>Date:</strong> {{ $invoice->invoice_date->format('d/m/Y') }}</p>
                    <p><strong>Invoice:</strong> {{ $invoice->invoice_number }}</p>
                    @if($invoice->booking && $invoice->booking->car)
                    <p><strong>REF:</strong> {{ $invoice->booking->car->registration_number }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="bill-to">BILL TO</div>
        <div class="client-name">
            {{ $invoice->driver->name }}<br>
            @if($invoice->driver->phone)
            Phone: {{ $invoice->driver->phone }}<br>
            @endif
            @if($invoice->driver->email)
            Email: {{ $invoice->driver->email }}
            @endif
        </div>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Qty</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        @if($invoice->period_type)
                            {{ ucfirst($invoice->period_type) }} Rent
                            @if($invoice->period_start_date && $invoice->period_end_date)
                                ({{ $invoice->period_start_date->format('d-m-Y') }} to {{ $invoice->period_end_date->format('d-m-Y') }})
                            @endif
                        @else
                            Invoice
                        @endif
                        @if($invoice->booking && $invoice->booking->car)
                        <br><small>Car: {{ $invoice->booking->car->make_model }} - {{ $invoice->booking->car->registration_number }}</small>
                        @elseif($invoice->car)
                        <br><small>Car: {{ $invoice->car->make_model }} - {{ $invoice->car->registration_number }}</small>
                        @endif
                    </td>
                    <td>1</td>
                    <td>£{{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                @if(($invoice->tax ?? 0) > 0)
                <tr>
                    <td>Tax</td>
                    <td>-</td>
                    <td>£{{ number_format($invoice->tax, 2) }}</td>
                </tr>
                @endif
                @if(($invoice->penalty_amount ?? 0) > 0)
                <tr>
                    <td>Penalty ({{ $invoice->daily_penalty_rate ?? 15 }}$/day)</td>
                    <td>-</td>
                    <td>£{{ number_format($invoice->penalty_amount, 2) }}</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="payment-section">
            <div class="payment-details">
                <h3>Payment Details</h3>
                <p>Please make payment to</p>
                <p><strong>Arrow Car Hire</strong></p>
                <p>Tide Bank</p>
                <p>Sort Code: 04-06-05</p>
                <p>Account Number: 18084978</p>
            </div>
            <div class="totals">
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span>£{{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                @if(($invoice->tax ?? 0) > 0)
                <div class="totals-row">
                    <span>Tax</span>
                    <span>£{{ number_format($invoice->tax, 2) }}</span>
                </div>
                @endif
                @if(($invoice->penalty_amount ?? 0) > 0)
                <div class="totals-row">
                    <span>Penalty</span>
                    <span>£{{ number_format($invoice->penalty_amount, 2) }}</span>
                </div>
                @endif
                <div class="totals-row total-final">
                    <span>Total</span>
                    <span>£{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
        @if($invoice->notes)
        <div style="margin-top: 30px; padding: 15px; background-color: #f9f9f9; font-size: 13px;">
            <strong>Notes:</strong> {{ $invoice->notes }}
        </div>
        @endif
    </div>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>

