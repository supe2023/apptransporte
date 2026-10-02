<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Styles -->
        <link href="<?php echo e(asset('public/assets/bootstrap/bootstrap.min.css')); ?>" rel="stylesheet">     
            
</head>

<body>
    <input type="hidden" value="<?php echo e(Request::root()); ?>" id="baseURL">
    <?php echo $__env->yieldContent('content'); ?>
    <script src="<?php echo e(asset('public/assets/bootstrap/jquery.min.js')); ?>" defer></script>
    <script src="<?php echo e(asset('public/assets/bootstrap/bootstrap.min.js')); ?>" defer></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH D:\xampp\htdocs\apictc\resources\views/appWeb.blade.php ENDPATH**/ ?>