

<?php $__env->startSection('content'); ?>
    <h1 style="font-size:22px;margin:0 0 16px;">You're subscribed ✅</h1>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 16px;">
        Thanks for joining the MykaelTech newsletter, <strong><?php echo e($email); ?></strong>.
    </p>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 24px;">
        We'll send you occasional updates on community events, new learning content,
        and tech highlights. No spam — unsubscribe anytime.
    </p>
    <p style="text-align:center;margin:0 0 8px;">
        <a href="<?php echo e(route('home')); ?>" style="display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;font-weight:600;padding:12px 28px;border-radius:10px;">Visit MykaelTech</a>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\emails\newsletter-confirmation.blade.php ENDPATH**/ ?>