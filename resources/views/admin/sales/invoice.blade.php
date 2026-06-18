<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $sale->invoice_number }} - THE MATRIX Pharmacy</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
        }
        .receipt {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .receipt-header {
            background: linear-gradient(135deg, #10B981 0%, #3B82F6 100%);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        .receipt-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .receipt-header p {
            opacity: 0.9;
            font-size: 0.8rem;
        }
        .receipt-body {
            padding: 1.5rem;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            font-size: 0.9rem;
            border-bottom: 1px dashed #e5e7eb;
            padding-bottom: 0.5rem;
        }
        .info-label {
            font-weight: 600;
            color: #4b5563;
        }
        .info-value {
            color: #1f2937;
        }
        .items-table {
            width: 100%;
            margin: 1.5rem 0;
            border-collapse: collapse;
        }
        .items-table th {
            text-align: left;
            padding-bottom: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }
        .items-table td {
            padding: 0.5rem 0;
            font-size: 0.85rem;
            border-bottom: 1px solid #f3f4f6;
        }
        .items-table .text-right {
            text-align: right;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 1rem;
            padding-top: 0.75rem;
            border-top: 2px solid #10B981;
        }
        .footer {
            background: #f9fafb;
            padding: 1rem;
            text-align: center;
            font-size: 0.7rem;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        .print-btn {
            display: block;
            width: calc(100% - 2rem);
            margin: 1rem auto 1.5rem;
            background: #10B981;
            color: white;
            border: none;
            padding: 0.75rem;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 1rem;
        }
        .print-btn:hover {
            background: #059669;
        }
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .print-btn {
                display: none;
            }
            .receipt {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
<div class="receipt">
    <div class="receipt-header">
        <h1>THE MATRIX</h1>
        <p>Pharmacy Management System</p>
    </div>

    <div class="receipt-body">
        <div class="info-row">
            <span class="info-label">Invoice #</span>
            <span class="info-value">{{ $sale->invoice_number }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Date & Time</span>
            <span class="info-value">{{ $sale->sale_date->format('d/m/Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Customer</span>
            <span class="info-value">{{ $sale->customer_name ?? 'Walk‑in Customer' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Cashier</span>
            <span class="info-value">{{ $sale->user->name }}</span>
        </div>

        <table class="items-table">
            <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Price</th>
                <th class="text-right">Total</th>
                \)

            </thead>
            <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">UGX {{ number_format($item->price) }}</td>
                    <td class="text-right">UGX {{ number_format($item->subtotal) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="total-row">
            <span>Total Amount</span>
            <span>UGX {{ number_format($sale->total_amount) }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for choosing THE MATRIX Pharmacy</p>
        <p>We care about your health</p>
    </div>

    <button class="print-btn" onclick="window.print()">🖨️ Print Receipt</button>
</div>

<script>
    // Auto-print when page loads (optional – uncomment if you want print dialog to appear automatically)
    // window.onload = () => { window.print(); };
</script>
</body>
</html>
