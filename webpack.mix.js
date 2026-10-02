const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

// mix.js('resources/js/app.js', 'public/js')
//    .sass('resources/sass/app.scss', 'public/css');
mix.copyDirectory('resources/img', 'public/img')
// .copyDirectory('node_modules/@mdi/font/fonts', 'public/fonts')
// .copyDirectory('node_modules/bootstrap/dist/css/bootstrap.min.css', 'public/assets/bootstrap')
.js('resources/js/app.js', 'public/js/app.js')        
// .sass('resources/sass/app.scss', 'public/css/app.css')    
// .extract(['vue','vuex','vue-router','axios','lodash','vuetify','moment'])
.options({
   processCssUrls: false
});
