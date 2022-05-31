const mix = require("laravel-mix");


require('laravel-mix-merge-manifest');

mix.setPublicPath('../../public').mergeManifest();

mix.js(__dirname + "/Resources/assets/js/app.js", "js/basicdata.js")
    .vue()
    .sass(__dirname + "/Resources/assets/sass/app.scss", "css/basicdata.css")
    .options({
        processCssUrls: false,
        postCss: [require("tailwindcss")("./tailwind.config.js")],
    });

if (mix.inProduction()) {
    mix.version();
}
