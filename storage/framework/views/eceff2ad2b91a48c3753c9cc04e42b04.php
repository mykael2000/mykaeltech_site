<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <div style="max-width:600px;margin:0 auto;padding:32px 16px;">
        <div style="background:linear-gradient(135deg,#0f172a,#4338ca);border-radius:16px 16px 0 0;padding:32px;text-align:center;">
            <div style="display:inline-block;background:rgba(255,255,255,.15);color:#fff;font-weight:700;font-size:20px;padding:8px 20px;border-radius:12px;">MykaelTech</div>
        </div>
        <div style="background:#ffffff;padding:36px 32px;border-radius:0 0 16px 16px;">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
        <p style="text-align:center;color:#94a3b8;font-size:12px;margin-top:24px;">
            &copy; <?php echo e(date('Y')); ?> MykaelTech — Build. Learn. Belong.<br>
            <a href="<?php echo e(url('/')); ?>" style="color:#6366f1;">mykaeltech</a>
        </p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\emails\layout.blade.php ENDPATH**/ ?>