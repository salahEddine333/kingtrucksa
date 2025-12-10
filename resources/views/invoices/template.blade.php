<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-info {
            float: left;
            width: 50%;
        }
        .invoice-info {
            float: right;
            width: 45%;
            text-align: right;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .invoice-number {
            font-size: 18px;
            color: #666;
            margin-bottom: 5px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .customer-info {
            background: #f9fafb;
            padding: 15px;
            border-radius: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .table th {
            background: #f3f4f6;
            font-weight: bold;
            color: #374151;
        }
        .table .text-right {
            text-align: right;
        }
        .totals {
            float: right;
            width: 300px;
            margin-top: 20px;
        }
        .totals table {
            width: 100%;
        }
        .totals .total-row {
            font-weight: bold;
            font-size: 16px;
            background: #f3f4f6;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }
        .arabic {
            direction: rtl;
            text-align: right;
        }
    </style>
</head>
<body>
<!-- Header -->
<div class="header clearfix">
    <div class="company-info">
        <div class="company-name">{{ $company['name'] }}</div>
        <div>{{ $company['address'] }}</div>
        <div>{{ $company['city'] }}, {{ $company['country'] }}</div>
        <div>{{ __('Phone') }}: {{ $company['phone'] }}</div>
        <div>{{ __('Email') }}: {{ $company['email'] }}</div>
        @if($company['website'])
            <div>{{ __('Website') }}: {{ $company['website'] }}</div>
        @endif
    </div>
    <div class="invoice-info">
        <div class="invoice-title">{{ __('INVOICE') }}</div>
        <div class="invoice-number">{{ __('Invoice Number') }}: {{ $invoice_number }}</div>
        <div>{{ __('Date') }}: {{ $generated_at->format('F d, Y') }}</div>
        <div>{{ __('Status') }}:
            <span class="status-badge status-{{ $transaction->status }}">
                    {{ ucfirst($transaction->status) }}
                </span>
        </div>
    </div>
</div>

<!-- Customer Information -->
<div class="section">
    <div class="section-title">{{ __('Bill To') }}</div>
    <div class="customer-info">
        <strong>{{ $transaction->user->name }}</strong><br>
        @if($transaction->user->user_type === 'company' && $transaction->user->company_name)
            {{ $transaction->user->company_name }}<br>
        @endif
        {{ __('Phone') }}: {{ $transaction->user->phone }}<br>
        {{ __('User Type') }}: {{ ucfirst($transaction->user->user_type) }}
    </div>
</div>

<!-- Transaction Details -->
<div class="section">
    <div class="section-title">{{ __('Transaction Details') }}</div>
    <table class="table">
        <tr>
            <td><strong>{{ __('Order ID') }}</strong></td>
            <td>{{ $transaction->order_id }}</td>
        </tr>
        @if($transaction->transaction_id)
            <tr>
                <td><strong>{{ __('Transaction ID') }}</strong></td>
                <td>{{ $transaction->transaction_id }}</td>
            </tr>
        @endif
        <tr>
            <td><strong>{{ __('Payment Method') }}</strong></td>
            <td>{{ $transaction->paymentMethod->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>{{ __('Transaction Date') }}</strong></td>
            <td>{{ $transaction->created_at->format('F d, Y H:i') }}</td>
        </tr>
        @if($transaction->paid_at)
            <tr>
                <td><strong>{{ __('Payment Date') }}</strong></td>
                <td>{{ $transaction->paid_at->format('F d, Y H:i') }}</td>
            </tr>
        @endif
    </table>
</div>

<!-- Items -->
<div class="section">
    <div class="section-title">{{ __('Items') }}</div>
    <table class="table">
        <thead>
        <tr>
            <th>{{ __('Description') }}</th>
            <th class="text-right">{{ __('Quantity') }}</th>
            <th class="text-right">{{ __('Unit Price') }}</th>
            <th class="text-right">{{ __('Total') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($transaction->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->name }}</strong><br>
                    <small>{{ $item->description }}</small>
                </td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->unit_price, 2) }} {{ $transaction->currency }}</td>
                <td class="text-right">{{ number_format($item->total, 2) }} {{ $transaction->currency }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Totals -->
<div class="clearfix">
    <div class="totals">
        <table class="table">
            <tr>
                <td><strong>{{ __('Subtotal') }}</strong></td>
                <td class="text-right">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</td>
            </tr>
            @if($transaction->fee_amount > 0)
                <tr>
                    <td><strong>{{ __('Processing Fee') }}</strong></td>
                    <td class="text-right">{{ number_format($transaction->fee_amount, 2) }} {{ $transaction->currency }}</td>
                </tr>
            @endif
            @if($transaction->tax_amount > 0)
                <tr>
                    <td><strong>{{ __('Tax') }}</strong></td>
                    <td class="text-right">{{ number_format($transaction->tax_amount, 2) }} {{ $transaction->currency }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td><strong>{{ __('Total Amount') }}</strong></td>
                <td class="text-right"><strong>{{ number_format($transaction->total_amount, 2) }} {{ $transaction->currency }}</strong></td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Company Details -->
    <div class="section" style="margin-top: 80px;">
        <div class="section-title">{{ __('Company Information') }}</div>
        <table class="table">
            @if($company['tax_number'])
                <tr>
                    <td><strong>{{ __('Tax Number') }}</strong></td>
                    <td>{{ $company['tax_number'] }}</td>
                </tr>
            @endif
            @if($company['cr_number'])
                <tr>
                    <td><strong>{{ __('CR Number') }}</strong></td>
                    <td>{{ $company['cr_number'] }}</td>
                </tr>
            @endif
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>{{ __('invoices.thank_you') }}</p>
        <p>{{ __('invoices.computer_generated') }}</p>
        <p>{{ __('invoices.generated_on') }}: {{ $generated_at->format('F d, Y H:i:s') }}</p>
    </div>
</body>
</html>
