<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt <?php echo e($sale->invoice_no); ?></title>
    <style>
        :root {
            --ink: #111827;
            --muted: #6b7280;
            --line: #d1d5db;
            --brand: #0f766e;
            --paper: #ffffff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, sans-serif;
            color: var(--ink);
            background: #eef2f7;
            padding: 24px;
        }
        .print-shell {
            max-width: 780px;
            margin: 0 auto;
        }
        .toolbar {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-bottom: 16px;
        }
        .toolbar button,
        .toolbar a {
            border: 0;
            border-radius: 999px;
            padding: 12px 16px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .toolbar button {
            background: var(--brand);
            color: #fff;
        }
        .toolbar a {
            background: #dbe4ea;
            color: var(--ink);
        }
        .receipt {
            background: var(--paper);
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 16px 45px rgba(17, 24, 39, 0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            padding-bottom: 18px;
            border-bottom: 2px solid var(--ink);
        }
        .store-name {
            font-size: 1.8rem;
            font-weight: 800;
            letter-spacing: -0.04em;
        }
        .store-meta,
        .receipt-meta,
        .summary-row,
        .footnote {
            color: var(--muted);
            line-height: 1.6;
        }
        .section {
            margin-top: 22px;
        }
        .section-title {
            font-size: 0.82rem;
            color: var(--brand);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 8px;
        }
        .two-col {
            display: grid;
            gap: 18px;
            grid-template-columns: 1fr 1fr;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            text-align: left;
            padding: 10px 0;
            border-bottom: 1px dashed var(--line);
            font-size: 0.96rem;
        }
        th {
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--muted);
            letter-spacing: 0.08em;
        }
        .num { text-align: right; }
        .totals {
            margin-top: 18px;
            margin-left: auto;
            width: min(100%, 320px);
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 8px 0;
            border-bottom: 1px solid #eceff3;
        }
        .summary-row.total {
            color: var(--ink);
            font-size: 1.05rem;
            font-weight: 800;
            border-bottom: 2px solid var(--ink);
        }
        .pill {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            background: #ecfdf5;
            color: #065f46;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .footnote {
            margin-top: 24px;
            text-align: center;
            font-size: 0.92rem;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .toolbar {
                display: none;
            }
            .receipt {
                box-shadow: none;
                border: 0;
                border-radius: 0;
                padding: 0;
            }
            @page {
                margin: 12mm;
            }
        }
        @media (max-width: 640px) {
            body {
                padding: 12px;
            }
            .receipt {
                padding: 20px;
            }
            .header,
            .two-col {
                grid-template-columns: 1fr;
                display: grid;
            }
        }
    </style>
</head>
<body>
    <div class="print-shell">
        <div class="toolbar">
            <a href="<?php echo e(route('sales.show', $sale)); ?>">Back to Sale</a>
            <button type="button" onclick="window.print()">Print Now</button>
        </div>

        <div class="receipt">
            <div class="header">
                <div>
                    <div class="store-name">Talma Switch Traders</div>
                    <div class="store-meta">
                        <?php echo e($sale->branch?->name ?? 'Main Branch'); ?><br>
                        Sales Receipt
                    </div>
                </div>
                <div class="receipt-meta">
                    <strong>Receipt No:</strong> <?php echo e($sale->invoice_no); ?><br>
                    <strong>Date:</strong> <?php echo e($sale->created_at->format('d M Y, H:i')); ?><br>
                    <strong>Status:</strong> <span class="pill"><?php echo e(ucfirst($sale->payment_status)); ?></span>
                </div>
            </div>

            <div class="section two-col">
                <div>
                    <div class="section-title">Customer</div>
                    <div class="store-meta">
                        <?php echo e($sale->customer?->name ?? 'Walk-in customer'); ?><br>
                        <?php if($sale->customer?->phone): ?>
                            <?php echo e($sale->customer->phone); ?><br>
                        <?php endif; ?>
                        <?php if($sale->customer?->email): ?>
                            <?php echo e($sale->customer->email); ?>

                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <div class="section-title">Payment</div>
                    <div class="store-meta">
                        Method: <?php echo e(strtoupper($sale->payment_method ?? 'cash')); ?><br>
                        Paid: KES <?php echo e(number_format($sale->paid_amount, 2)); ?><br>
                        Balance: KES <?php echo e(number_format($sale->balance, 2)); ?>

                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Items</div>
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="num">Qty</th>
                            <th class="num">Price</th>
                            <th class="num">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $sale->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($item->product?->name); ?></td>
                                <td class="num"><?php echo e($item->quantity); ?></td>
                                <td class="num">KES <?php echo e(number_format($item->price, 2)); ?></td>
                                <td class="num">KES <?php echo e(number_format($item->total, 2)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="totals">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong>KES <?php echo e(number_format($sale->subtotal, 2)); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <strong>KES <?php echo e(number_format($sale->discount_amount, 2)); ?></strong>
                </div>
                <div class="summary-row">
                    <span>Tax</span>
                    <strong>KES <?php echo e(number_format($sale->tax_amount, 2)); ?></strong>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>KES <?php echo e(number_format($sale->total_amount, 2)); ?></span>
                </div>
            </div>

            <?php if($sale->payments->isNotEmpty()): ?>
                <div class="section">
                    <div class="section-title">Payment Records</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Reference</th>
                                <th class="num">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $sale->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e(strtoupper($payment->payment_method)); ?></td>
                                    <td><?php echo e($payment->reference ?? '-'); ?></td>
                                    <td class="num">KES <?php echo e(number_format($payment->amount, 2)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div class="footnote">
                Thank you for shopping with Talma Switch Traders.
                <?php if($sale->balance > 0): ?>
                    Outstanding balance: KES <?php echo e(number_format($sale->balance, 2)); ?>.
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            if (window.location.search.includes('autoprint=1')) {
                window.print();
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\mondi\OneDrive\Documents\Laravel\smart_talma\resources\views/sales/receipt.blade.php ENDPATH**/ ?>