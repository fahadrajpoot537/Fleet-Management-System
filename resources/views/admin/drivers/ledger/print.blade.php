<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arrow Car Hire - Ledger Entry</title>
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
            width: 60px;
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
            font-size: 12px;
        }
        .invoice-table th {
            background-color: #f8f9fa;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        .invoice-table th.text-end {
            text-align: right;
        }
        .invoice-table td {
            padding: 10px 8px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        .invoice-table td.text-end {
            text-align: right;
        }
        .invoice-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .invoice-table tbody tr:hover {
            background-color: #f0f0f0;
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
                        <h1>Arrow</h1>
                        <p>Car Hire</p>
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
                <h2 class="invoice-title">LEDGER ENTRY</h2>
                <div class="invoice-details">
                    <p><strong>Date:</strong> {{ $ledgerEntry->created_at->format('d/m/Y') }}</p>
                    <p><strong>Entry Type:</strong> {{ ucfirst($ledgerEntry->entry_type) }}</p>
                    @if($ledgerEntry->reference_number)
                    <p><strong>REF:</strong> {{ $ledgerEntry->reference_number }}</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="bill-to">BILL TO</div>
        <div class="client-name">
            {{ $driver->name }}<br>
            @if($driver->phone)
            Phone: {{ $driver->phone }}<br>
            @endif
            @if($driver->email)
            Email: {{ $driver->email }}
            @endif
        </div>
        <table class="invoice-table">
            <thead>
                <tr>
                    <th style="width: 8%;">Date</th>
                    <th style="width: 18%;">Description</th>
                    <th style="width: 10%;">Category</th>
                    <th style="width: 9%;">Period</th>
                    <th style="width: 9%;" class="text-end">Amount (£)</th>
                    <th style="width: 9%;" class="text-end">Right Off (£)</th>
                    <th style="width: 10%;" class="text-end">Security Deposit</th>
                    <th style="width: 9%;" class="text-end">Paid Amount</th>
                    <th style="width: 9%;" class="text-end">Unpaid Amount</th>
                    <th style="width: 9%;" class="text-end">Balance (£)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactionRows ?? [] as $row)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                        <td>
                            <div style="font-weight: 600;">{{ $row['description'] }}</div>
                            @if(isset($row['car_info']) && $row['car_info'] != 'N/A')
                                <small style="color: #666;">Car: {{ $row['car_info'] }}</small>
                            @endif
                            @if(isset($row['invoice_number']) && $row['invoice_number'] != 'N/A')
                                <br><small style="color: #0066cc;">For Invoice: {{ $row['invoice_number'] }}</small>
                            @endif
                            @if(isset($row['penalty_amount']) && $row['penalty_amount'] > 0)
                                <br><small style="color: #dc3545;">Penalty: £{{ number_format($row['penalty_amount'], 2) }}</small>
                            @endif
                            @if(isset($row['penalty_details']) && count($row['penalty_details']) > 0)
                                @foreach($row['penalty_details'] as $penaltyDetail)
                                    <br><small style="color: #e67e22;">
                                        {{ $penaltyDetail['label'] }}: £{{ number_format($penaltyDetail['amount'], 2) }}
                                        @if($penaltyDetail['reason'])
                                            <span style="color: #666;">({{ Str::limit($penaltyDetail['reason'], 40) }})</span>
                                        @endif
                                    </small>
                                @endforeach
                                @if(isset($row['unpaid_penalty']) && $row['unpaid_penalty'] > 0)
                                    <br><small style="color: #dc3545; font-weight: bold;">
                                        Unpaid Penalties: £{{ number_format($row['unpaid_penalty'], 2) }}
                                    </small>
                                @endif
                            @elseif(isset($row['penalty']) && $row['penalty'] > 0)
                                <br><small style="color: #e67e22;">
                                    Penalty: £{{ number_format($row['penalty'], 2) }}
                                    @if(isset($row['unpaid_penalty']) && $row['unpaid_penalty'] > 0)
                                        <span style="color: #dc3545; font-weight: bold;">(Unpaid: £{{ number_format($row['unpaid_penalty'], 2) }})</span>
                                    @endif
                                </small>
                            @endif
                            @if(isset($row['unpaid_for_invoice']) && $row['unpaid_for_invoice'] > 0)
                                <br><small style="color: #dc3545;">
                                    Unpaid Balance: £{{ number_format($row['unpaid_for_invoice'], 2) }}
                                    <span style="background: #dc3545; color: white; padding: 1px 4px; border-radius: 3px; font-size: 8px;">DEDUCTED FROM SECURITY</span>
                                </small>
                            @endif
                            @if(isset($row['invoice_subtotal']) || isset($row['invoice_total']))
                                <br><small style="color: #666;">
                                    Base Rent: £{{ number_format($row['invoice_subtotal'] ?? 0, 2) }}
                                    @if(isset($row['penalty']) && $row['penalty'] > 0)
                                        | Penalties: £{{ number_format($row['penalty'], 2) }}
                                    @endif
                                </small>
                                <br><small style="color: #0066cc; font-weight: bold;">
                                    📋 Total Invoice: £{{ number_format($row['invoice_total'] ?? $row['invoice_subtotal'] ?? 0, 2) }}
                                </small>
                                @php
                                    // Calculate correct cash paid amount
                                    // Priority: If invoice is fully settled (unpaid = 0), cash paid = total - right_off
                                    // Otherwise use the actual cash_paid_for_invoice from payments
                                    $invoiceTotal = $row['invoice_total'] ?? $row['invoice_subtotal'] ?? 0;
                                    $rightOff = $row['right_off_for_invoice'] ?? 0;
                                    $unpaid = $row['unpaid_for_invoice'] ?? 0;
                                    
                                    // If fully paid (unpaid = 0), calculate: paid = total - right_off
                                    if ($unpaid == 0 && $invoiceTotal > 0) {
                                        $cashPaid = max(0, $invoiceTotal - $rightOff);
                                    } else {
                                        // Use cash_paid_for_invoice from payments
                                        $cashPaid = $row['cash_paid_for_invoice'] ?? $row['display_paid_for_invoice'] ?? 0;
                                    }
                                @endphp
                                @if($cashPaid > 0)
                                    <br><small style="color: #28a745;">
                                        💵 Cash Paid: £{{ number_format($cashPaid, 2) }}
                                    </small>
                                @endif
                                @if($rightOff > 0)
                                    <br><small style="color: #e67e22;">
                                        ❌ Right Off: £{{ number_format($rightOff, 2) }}
                                    </small>
                                @endif
                            @endif
                            @if(isset($row['invoice_status']))
                                <br><small>
                                    <span style="padding: 2px 6px; border-radius: 3px; font-size: 9px; 
                                        @if($row['invoice_status'] == 'paid') background-color: #28a745; color: white;
                                        @elseif($row['invoice_status'] == 'overdue') background-color: #dc3545; color: white;
                                        @elseif($row['invoice_status'] == 'sent') background-color: #ffc107; color: #000;
                                        @else background-color: #6c757d; color: white;
                                        @endif">
                                        {{ ucfirst($row['invoice_status']) }}
                                    </span>
                                </small>
                            @endif
                        </td>
                        <td>
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 10px; font-weight: 600;
                                @if($row['category'] == 'Security Deposit') background-color: #28a745; color: white;
                                @elseif($row['category'] == 'Weekly Rent') background-color: #0066cc; color: white;
                                @elseif($row['category'] == 'Payment') background-color: #17a2b8; color: white;
                                @elseif($row['category'] == 'Repairs & Maintenance') background-color: #ffc107; color: #000;
                                @elseif($row['category'] == 'Extra Mileage') background-color: #6c757d; color: white;
                                @else background-color: #343a40; color: white;
                                @endif">
                                {{ $row['category'] }}
                            </span>
                        </td>
                        <td>
                            @if($row['period'] != 'N/A')
                                <div style="font-weight: 600;">{{ $row['period'] }}</div>
                                <small style="color: #666;">{{ $row['period_dates'] }}</small>
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($row['debit'] > 0)
                                <span style="color: #dc3545; font-weight: 600;">£{{ number_format($row['debit'], 2) }}</span>
                            @elseif($row['credit'] > 0)
                                <span style="color: #28a745; font-weight: 600;">-£{{ number_format($row['credit'], 2) }}</span>
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            {{-- Right Off only shows for Payment rows, not Invoice rows --}}
                            @if(isset($row['right_off_amount']) && $row['right_off_amount'] > 0 && $row['category'] == 'Payment')
                                <span style="color: #e67e22; font-weight: 600;" title="{{ $row['right_off_reason'] ?? 'Written off' }}">£{{ number_format($row['right_off_amount'], 2) }}</span>
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <span style="font-weight: 600;">£{{ number_format($row['security_deposit'], 2) }}</span>
                        </td>
                        <td class="text-end">
                            <span style="color: #28a745; font-weight: 600;">£{{ number_format($row['paid_amount'], 2) }}</span>
                        </td>
                        <td class="text-end">
                            <span style="color: #dc3545; font-weight: 600;">£{{ number_format($row['unpaid_amount'], 2) }}</span>
                        </td>
                        <td class="text-end">
                            @php
                                // Minus sign sirf tab show hoga jab unpaid invoices ya unpaid penalties hain
                                $hasUnpaidInvoice = isset($row['invoice_status']) && in_array($row['invoice_status'], ['unpaid', 'sent', 'overdue']);
                                $hasUnpaidPenalty = isset($row['penalty']) && $row['penalty'] > 0 && (!isset($row['invoice_status']) || $row['invoice_status'] != 'paid');
                                $showMinus = ($row['balance'] < 0) && ($hasUnpaidInvoice || $hasUnpaidPenalty || $row['unpaid_amount'] > 0);
                            @endphp
                            <span style="font-weight: 700; font-size: 12px; color: {{ $row['balance'] >= 0 ? '#28a745' : '#dc3545' }};">
                                @if($showMinus)
                                    -£{{ number_format(abs($row['balance']), 2) }}
                                @else
                                    £{{ number_format($row['balance'], 2) }}
                                @endif
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 20px; color: #999;">
                            No transactions found
                        </td>
                    </tr>
                @endforelse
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
                @if(!empty($transactionRows))
                    @php
                        $lastRow = end($transactionRows);
                        $finalBalance = $lastRow['balance'] ?? $ledgerEntry->balance;
                        $finalSecurityDeposit = $lastRow['security_deposit'] ?? 0;
                        $finalPaidAmount = $lastRow['paid_amount'] ?? 0;
                        $finalUnpaidAmount = $lastRow['unpaid_amount'] ?? 0;
                    @endphp
                    <div class="totals-row">
                        <span>Security Deposit:</span>
                        <span>£{{ number_format($finalSecurityDeposit, 2) }}</span>
                    </div>
                    <div class="totals-row">
                        <span>Paid Amount:</span>
                        <span style="color: #28a745;">£{{ number_format($finalPaidAmount, 2) }}</span>
                    </div>
                    <div class="totals-row">
                        <span>Unpaid Amount:</span>
                        <span style="color: #dc3545;">£{{ number_format($finalUnpaidAmount, 2) }}</span>
                    </div>
                    <div class="totals-row total-final">
                        <span>Balance:</span>
                        @php
                            // Minus sign sirf tab show hoga jab unpaid invoices ya unpaid penalties hain
                            $showMinus = ($finalBalance < 0) && ($finalUnpaidAmount > 0);
                        @endphp
                        <span style="color: {{ $finalBalance >= 0 ? '#28a745' : '#dc3545' }}; font-size: 16px;">
                            @if($showMinus)
                                -£{{ number_format(abs($finalBalance), 2) }}
                            @else
                                £{{ number_format($finalBalance, 2) }}
                            @endif
                        </span>
                    </div>
                @else
                    <div class="totals-row total-final">
                        <span>Balance</span>
                        <span>£{{ number_format($ledgerEntry->balance, 2) }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>


