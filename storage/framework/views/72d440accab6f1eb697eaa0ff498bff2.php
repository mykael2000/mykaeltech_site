

<?php $__env->startSection('content'); ?>
    <div style="font-size:15px;line-height:1.7;color:#334155;">
        <?php echo nl2br(e($mailBody)); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\mykaeltech_site\resources\views\emails\bulk.blade.php ENDPATH**/ ?>