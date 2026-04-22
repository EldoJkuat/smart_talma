<?php $__env->startSection('content'); ?>
    <style>
        .reports-grid {
            display: grid;
            gap: 18px;
        }
        .reports-filter-grid {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            align-items: end;
        }
        .report-kpis {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        }
        .report-card {
            display: grid;
            gap: 10px;
        }
        .report-card .metric {
            font-size: clamp(1.9rem, 3vw, 2.5rem);
        }
        .report-label {
            color: var(--muted);
            font-size: 0.98rem;
            font-weight: 700;
        }
        .report-section {
            display: grid;
            gap: 14px;
        }
        .report-table-note {
            color: var(--muted);
            font-size: 0.92rem;
        }
        .report-split {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .pill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .mini-stat {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #f4f7f9;
            border: 1px solid var(--line-strong);
            color: var(--muted);
            font-weight: 700;
        }
        @media (max-width: 900px) {
            .report-split {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="hero">
        <p class="eyebrow">Reporting</p>
        <h1>Business Reports</h1>
        <p class="muted">Review sales performance, collections, stock movement, top products, low stock, and customer balances over a chosen period.</p>
    </div>

    <div class="reports-grid">
        <form class="card" method="GET" action="<?php echo e(route('reports.index')); ?>">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Filters</p>
                    <h2>Report Range</h2>
                </div>
            </div>

            <div class="reports-filter-grid">
                <label>
                    Start Date
                    <input type="date" name="start_date" value="<?php echo e($startDate); ?>">
                </label>
                <label>
                    End Date
                    <input type="date" name="end_date" value="<?php echo e($endDate); ?>">
                </label>
                <label>
                    Branch
                    <select name="branch_id">
                        <option value="">All branches</option>
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($branch->id); ?>" <?php if((string) $branchId === (string) $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <div class="actions" style="margin: 0;">
                    <button type="submit">Apply Filters</button>
                    <a class="btn-secondary" href="<?php echo e(route('reports.index')); ?>">Reset</a>
                </div>
            </div>
        </form>

        <div class="report-kpis">
            <div class="card report-card">
                <p class="report-label">Gross Sales</p>
                <p class="metric">KES <?php echo e(number_format($salesSummary['gross'], 2)); ?></p>
                <p class="muted">Total invoice value for the selected period.</p>
            </div>
            <div class="card report-card">
                <p class="report-label">Collected</p>
                <p class="metric">KES <?php echo e(number_format($salesSummary['paid'], 2)); ?></p>
                <p class="muted">Payments received against those sales.</p>
            </div>
            <div class="card report-card">
                <p class="report-label">Outstanding</p>
                <p class="metric">KES <?php echo e(number_format($salesSummary['balance'], 2)); ?></p>
                <p class="muted">Open balances still due from customers.</p>
            </div>
            <div class="card report-card">
                <p class="report-label">Average Sale</p>
                <p class="metric">KES <?php echo e(number_format($salesSummary['average'], 2)); ?></p>
                <p class="muted"><?php echo e(number_format($salesSummary['count'])); ?> sales recorded in this range.</p>
            </div>
        </div>

        <div class="card">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Operations Snapshot</p>
                    <h2>Stock And Cash Movement</h2>
                </div>
            </div>
            <div class="pill-list">
                <span class="mini-stat">Stock In: <strong><?php echo e(number_format($stockMovementSummary['stock_in'])); ?></strong></span>
                <span class="mini-stat">Stock Out: <strong><?php echo e(number_format($stockMovementSummary['stock_out'])); ?></strong></span>
                <span class="mini-stat">Sales Count: <strong><?php echo e(number_format($salesSummary['count'])); ?></strong></span>
            </div>
        </div>

        <div class="report-split">
            <div class="card report-section">
                <div>
                    <h2>Payment Breakdown</h2>
                    <p class="report-table-note">Collections grouped by payment method.</p>
                </div>
                <table>
                    <thead>
                    <tr><th>Method</th><th>Amount</th></tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $paymentBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e(strtoupper($payment->payment_method)); ?></td>
                            <td>KES <?php echo e(number_format($payment->total_amount, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="2">No payments recorded for this period.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card report-section">
                <div>
                    <h2>Low Stock</h2>
                    <p class="report-table-note">Products at or below reorder level.</p>
                </div>
                <table>
                    <thead>
                    <tr><th>Product</th><th>Qty</th><th>Reorder</th></tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $lowStockItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($item->name); ?></td>
                            <td><?php echo e(number_format($item->quantity)); ?></td>
                            <td><?php echo e(number_format($item->reorder_level)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3">No low stock items found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="report-split">
            <div class="card report-section">
                <div>
                    <h2>Top Products</h2>
                    <p class="report-table-note">Best-performing items by quantity sold.</p>
                </div>
                <table>
                    <thead>
                    <tr><th>Product</th><th>Qty Sold</th><th>Sales Value</th></tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($product->name); ?></td>
                            <td><?php echo e(number_format($product->qty_sold)); ?></td>
                            <td>KES <?php echo e(number_format($product->sales_value, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3">No product sales found for this period.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card report-section">
                <div>
                    <h2>Outstanding Customer Balances</h2>
                    <p class="report-table-note">Customers with unpaid balances on ledger.</p>
                </div>
                <table>
                    <thead>
                    <tr><th>Customer</th><th>Balance</th></tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $customerBalances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($row->name); ?></td>
                            <td>KES <?php echo e(number_format($row->balance, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="2">No outstanding balances found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card report-section">
            <div>
                <h2>Recent Sales</h2>
                <p class="report-table-note">Latest invoices within the selected range.</p>
            </div>
            <table>
                <thead>
                <tr><th>Invoice</th><th>Branch</th><th>Customer</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><a href="<?php echo e(route('sales.show', $sale)); ?>"><?php echo e($sale->invoice_no); ?></a></td>
                        <td><?php echo e($sale->branch?->name ?? '-'); ?></td>
                        <td><?php echo e($sale->customer?->name ?? 'Walk-in customer'); ?></td>
                        <td>KES <?php echo e(number_format($sale->total_amount, 2)); ?></td>
                        <td>KES <?php echo e(number_format($sale->paid_amount, 2)); ?></td>
                        <td>KES <?php echo e(number_format($sale->balance, 2)); ?></td>
                        <td><?php echo e(ucfirst($sale->payment_status)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7">No sales found for this period.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mondi\OneDrive\Documents\Laravel\smart_talma\resources\views/reports/index.blade.php ENDPATH**/ ?>