<?php $__env->startSection('content'); ?>
    <div class="hero">
        <p class="muted">Invoice <?php echo e($sale->invoice_no); ?></p>
        <h1>Sale Details</h1>
        <p class="muted"><?php echo e($sale->branch?->name); ?> | <?php echo e($sale->customer?->name ?? 'Walk-in customer'); ?></p>
        <div class="actions">
            <a class="btn" href="<?php echo e(route('sales.receipt', $sale)); ?>" target="_blank" rel="noopener">Print Receipt</a>
        </div>
    </div>

    <div class="grid">
        <div class="card">
            <p class="muted">Total</p>
            <p class="metric">KES <?php echo e(number_format($sale->total_amount, 2)); ?></p>
        </div>
        <div class="card">
            <p class="muted">Paid</p>
            <p class="metric">KES <?php echo e(number_format($sale->paid_amount, 2)); ?></p>
        </div>
        <div class="card">
            <p class="muted">Balance</p>
            <p class="metric">KES <?php echo e(number_format($sale->balance, 2)); ?></p>
        </div>
    </div>

    <?php if($sale->payment_method === 'mpesa' && $sale->mpesaIntent): ?>
        <div class="card" style="margin-top: 16px;">
            <h2>M-Pesa Payment</h2>
            <p class="muted" style="margin: 8px 0 16px;">
                Flow: <?php echo e(strtoupper($sale->mpesaIntent->flow)); ?> |
                Status: <?php echo e(ucfirst(str_replace('_', ' ', $sale->mpesaIntent->status))); ?> |
                Requested: KES <?php echo e(number_format($sale->mpesaIntent->requested_amount, 2)); ?>

            </p>

            <?php if($sale->mpesaIntent->flow === 'stk' && $sale->mpesaIntent->status !== 'confirmed'): ?>
                <form method="POST" action="<?php echo e(route('sales.mpesa.stk', $sale)); ?>" class="actions">
                    <?php echo csrf_field(); ?>
                    <button type="submit">Send STK Push Again</button>
                </form>
            <?php endif; ?>

            <?php if($sale->mpesaIntent->flow === 'till' && $sale->mpesaIntent->status !== 'confirmed'): ?>
                <form method="POST" action="<?php echo e(route('sales.mpesa.till.verify', $sale)); ?>" style="margin-top: 16px;">
                    <?php echo csrf_field(); ?>
                    <div class="form-grid">
                        <label>
                            M-Pesa Reference
                            <input type="text" name="reference" required>
                        </label>
                        <label>
                            Amount Received
                            <input type="number" step="0.01" name="amount" value="<?php echo e($sale->mpesaIntent->requested_amount); ?>" required>
                        </label>
                        <label>
                            Customer Phone
                            <input type="text" name="phone_number" value="<?php echo e($sale->mpesaIntent->phone_number); ?>">
                        </label>
                    </div>
                    <div class="actions">
                        <button type="submit">Verify Till Payment</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card" style="margin-top: 16px;">
        <h2>Items</h2>
        <table>
            <thead>
            <tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>
            </thead>
            <tbody>
            <?php $__currentLoopData = $sale->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($item->product?->name); ?></td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td>KES <?php echo e(number_format($item->price, 2)); ?></td>
                    <td>KES <?php echo e(number_format($item->total, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top: 16px;">
        <h2>Payments</h2>
        <table>
            <thead>
            <tr><th>Method</th><th>Amount</th><th>Reference</th></tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $sale->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(strtoupper($payment->payment_method)); ?></td>
                    <td>KES <?php echo e(number_format($payment->amount, 2)); ?></td>
                    <td><?php echo e($payment->reference ?? '-'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3">No payment recorded.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mondi\OneDrive\Documents\Laravel\smart_talma\resources\views/sales/show.blade.php ENDPATH**/ ?>