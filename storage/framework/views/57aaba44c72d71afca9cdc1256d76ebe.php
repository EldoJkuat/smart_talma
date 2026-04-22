<?php $__env->startSection('content'); ?>
    <div class="hero">
        <h1>Sales</h1>
        <div class="actions">
            <a class="btn" href="<?php echo e(route('sales.create')); ?>">New Sale</a>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Invoice</th>
                <th>Branch</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(route('sales.show', $sale)); ?>"><?php echo e($sale->invoice_no); ?></a></td>
                    <td><?php echo e($sale->branch?->name); ?></td>
                    <td><?php echo e($sale->customer?->name ?? 'Walk-in'); ?></td>
                    <td>KES <?php echo e(number_format($sale->total_amount, 2)); ?></td>
                    <td>KES <?php echo e(number_format($sale->paid_amount, 2)); ?></td>
                    <td>KES <?php echo e(number_format($sale->balance, 2)); ?></td>
                    <td><?php echo e(ucfirst($sale->payment_status)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7">No sales recorded yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mondi\OneDrive\Documents\Laravel\smart_talma\resources\views/sales/index.blade.php ENDPATH**/ ?>