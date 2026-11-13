const mix = require('laravel-mix');

mix
  .js('resources/js/app.js', 'public/js')
  .sass('resources/scss/app.scss', 'public/css', {
    sassOptions: {
      quietDeps: true,
      silenceDeprecations: ['import', 'global-builtin', 'legacy-js-api'],
    },
  })
  .options({ processCssUrls: true })
  .disableNotifications();
