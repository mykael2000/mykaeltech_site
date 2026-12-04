

<?php $__env->startSection('content'); ?>
    <h1 style="font-size:22px;margin:0 0 16px;">Order confirmed! 🎉</h1>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 8px;">
        Hi <?php echo e($order->customer_name); ?>, thanks for your order. Here's your receipt:
    </p>
    <p style="font-size:13px;color:#94a3b8;margin:0 0 20px;">
        Order <strong style="color:#4f46e5;font-family:monospace;"><?php echo e($order->order_number); ?></strong> ·
        <?php echo e($order->created_at->format('M j, Y')); ?> · Payment: <strong><?php echo e(ucfirst($order->payment_status)); ?></strong>
    </p>

    <table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:20px;">
        <thead>
            <tr style="border-bottom:2px solid #e0e7ff;text-align:left;">
                <th style="padding:8px 4px;color:#64748b;font-size:11px;text-transform:uppercase;">Item</th>
                <th style="padding:8px 4px;color:#64748b;font-size:11px;text-transform:uppercase;text-align:center;">Qty</th>
                <th style="padding:8px 4px;color:#64748b;font-size:11px;text-transform:uppercase;text-align:right;">Price</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px 4px;color:#1e293b;"><?php echo e($item->product_name); ?></td>
                    <td style="padding:10px 4px;color:#475569;text-align:center;"><?php echo e($item->quantity); ?></td>
                    <td style="padding:10px 4px;color:#1e293b;text-align:right;font-weight:600;"><?php echo e($order->currency); ?> <?php echo e(number_format((float) $item->unit_price * $item->quantity, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <tr><td style="padding:4px 0;color:#64748b;">Subtotal</td><td style="padding:4px 0;text-align:right;color:#1e293b;"><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->subtotal, 2)); ?></td></tr>
        <tr><td style="padding:4px 0;color:#64748b;">Shipping</td><td style="padding:4px 0;text-align:right;color:#1e293b;"><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->shipping_fee, 2)); ?></td></tr>
        <tr><td style="padding:8px 0;border-top:2px solid #e0e7ff;color:#0f172a;font-weight:700;font-size:16px;">Total</td><td style="padding:8px 0;border-top:2px solid #e0e7ff;text-align:right;color:#0f172a;font-weight:700;font-size:16px;"><?php echo e($order->currency); ?> <?php echo e(number_format((float) $order->total, 2)); ?></td></tr>
    </table>

    <div style="margin-top:24px;padding:16px;background:#f8fafc;border-radius:10px;font-size:13px;color:#475569;line-height:1.7;">
        <strong style="color:#0f172a;">Delivery to:</strong><br>
        <?php echo e($order->customer_name); ?><br>
        <?php echo e($order->address); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->city): ?>, <?php echo e($order->city); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->state_region): ?>, <?php echo e($order->state_region); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->country): ?>, <?php echo e($order->country); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->tracking_number): ?><br><br><strong style="color:#0f172a;">Tracking number:</strong> <span style="font-family:monospace;"><?php echo e($order->tracking_number); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <p style="text-align:center;margin-top:24px;">
        <a href="<?php echo e(route('marketplace.order', $order->order_number)); ?>" style="display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;font-weight:600;padding:12px 28px;border-radius:10px;">View order status</a>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\emails\order-confirmation.blade.php ENDPATH**/ ?>