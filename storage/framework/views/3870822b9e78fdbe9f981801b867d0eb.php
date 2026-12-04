

<?php $__env->startSection('content'); ?>
    <h1 style="font-size:22px;margin:0 0 16px;">Welcome aboard, <?php echo e($user->name); ?>! 👋</h1>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 16px;">
        Your MykaelTech account is ready. You're now part of a community where you can learn in public,
        share updates, and grow together.
    </p>
    <p style="font-size:15px;line-height:1.6;color:#475569;margin:0 0 24px;">
        <strong>Next step:</strong> head to your dashboard and complete your profile — it powers your
        personal CV page and your downloadable PDF resume.
    </p>
    <p style="text-align:center;margin:0 0 8px;">
        <a href="<?php echo e(route('dashboard')); ?>" style="display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;font-weight:600;padding:12px 28px;border-radius:10px;">Go to my dashboard</a>
    </p>
    <p style="font-size:13px;color:#94a3b8;text-align:center;">
        Your sign-in email: <strong><?php echo e($user->email); ?></strong>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\emails\welcome.blade.php ENDPATH**/ ?>