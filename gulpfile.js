let localhost = 'https://wp-plugins.ash/', // Local domain
  preprocessor = 'sass', // Preprocessor (sass, less, styl); 'sass' also works with the Scss syntax in blocks/ folder.
  theme = '.', // Theme folder name
  root = theme ? theme : '.',
  fileswatch = 'php'; // List of files extensions for watching & hard reload (comma separated)

import pkg from 'gulp';

const {gulp, src, dest, parallel, series, watch} = pkg;

import browserSync from 'browser-sync';
import webpackStream from 'webpack-stream';
import webpack from 'webpack';
import TerserPlugin from 'terser-webpack-plugin';
// import gulpSass from 'gulp-sass';
// import dartSass from 'sass';
// const sass = gulpSass(dartSass);
import sass from 'gulp-dart-sass';
import sassglob from 'gulp-sass-glob';
import postCss from 'gulp-postcss';
import cssnano from 'cssnano';
import rename from 'gulp-rename';
import autoprefixer from 'autoprefixer';
import concat from 'gulp-concat';
import changed from 'gulp-changed';


function browsersync() {
  browserSync.init({
    proxy: localhost,
    notify: false,
    online: true,
  });
}

function scripts() {
  return src(`${root}/assets/js/app.js`)
    .pipe(
      webpackStream({
        mode: 'production',
        performance: {hints: false},
        plugins: [],
        module: {
          rules: [
            {
              test: /\.m?js$/,
              exclude: /(node_modules)/,
              use: {
                loader: 'babel-loader',
                options: {
                  presets: ['@babel/preset-env'],
                  plugins: ['babel-plugin-root-import'],
                },
              },
            },
          ],
        },
        optimization: {
          minimize: true,
          minimizer: [
            new TerserPlugin({
              terserOptions: {format: {comments: false}},
              extractComments: false,
            }),
          ],
        },
      }, webpack)
    )
    .on('error', function handleError() {
      this.emit('end');
    })
    .pipe(concat('app.min.js'))  // Можно убрать эту строку, если вам не нужно объединять в один файл
    .pipe(dest(`${root}/assets/js`))
    .pipe(browserSync.stream());
}


function styles() {
  return src([`${root}/assets/${preprocessor}/*.*`, `!${root}/assets/${preprocessor}/_*.*`])
    .pipe(sassglob())
    .pipe(sass({
      loadPaths: [`${root}/assets/sass`],
      silenceDeprecations: ['legacy-js-api'],
    }).on('error', sass.logError))
    .pipe(postCss([autoprefixer({grid: 'autoplace'}), cssnano({preset: ['default', {discardComments: {removeAll: true}}]})]))
    .pipe(rename({suffix: '.min'}))
    .pipe(dest(`${root}/assets/css`))
    .pipe(browserSync.stream());
}



function code() {
  return src([`${root}/**/*.${fileswatch}`, `!${root}/assets/**/*.min.css`])
    .pipe(browserSync.reload({stream: true}));
}

function startwatch() {
  watch(`${root}/assets/${preprocessor}/**/*`, {usePolling: true}, styles)
  watch([`${root}/assets/js/**/*.js`, `!${root}/assets/js/*.min.js`], {usePolling: true}, scripts)
  watch(`${root}/**/*.php`, {usePolling: true})
    .on('change', browserSync.reload); // Обновление только после завершения сборки;

}

export {scripts, styles};
export let assets = parallel(scripts, styles);
export default series(assets, parallel(browsersync, startwatch));

  
