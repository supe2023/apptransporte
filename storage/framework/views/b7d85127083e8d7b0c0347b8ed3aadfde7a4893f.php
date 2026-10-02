<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Styles -->
        <link href="<?php echo e(asset('public/css/app.css')); ?>" rel="stylesheet">
        <style>
                [v-cloak] {
                        display: none
                }

                /*[v-cloak] > * { display:none }*/
                /*[v-cloak]::before { content: "Cargando..." }*/
        </style>        
</head>

<body>
        <input type="hidden" value="<?php echo e(Request::root()); ?>" id="baseURL">

        <div id="app" v-cloak></div>

        <script src="<?php echo e(asset('public/js/manifest.js?v=')); ?><?php echo env('APP_VERSION')?>"></script>
        <script src="<?php echo e(asset('public/js/vendor.js?v=')); ?><?php echo env('APP_VERSION')?>"></script>
        <script src="<?php echo e(asset('public/js/app.js?v=')); ?><?php echo env('APP_VERSION')?>"></script>
</body>

</html><?php /**PATH C:\xampp\htdocs\apictc_v2\resources\views/app.blade.php ENDPATH**/ ?>