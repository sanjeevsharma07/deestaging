var gulp = require('gulp');
var sass = require('gulp-sass');
var gulpif = require('gulp-if');
var notify = require("gulp-notify");
var autoprefixer = require('gulp-autoprefixer');
var sourcemaps = require('gulp-sourcemaps');
var uglify = require("gulp-uglify");
var util = require("gulp-util");

var autoprefixerOptions = {
    browsers: ['last 2 versions', '> 5%', 'Firefox ESR']
};

// Notification can be disabled by passing in --notify flag, when starting gulp.
var config = {
    notifyActive: !util.env.notify
};

gulp.task('styles', function () {
    gulp.src('resources/scss/**/*.scss')
        .pipe(sourcemaps.init({largeFile: true}))
        .pipe(sass({outputStyle: 'compressed'})).on("error", function (err) {
        console.log(err);
    })
        .pipe(autoprefixer(autoprefixerOptions))
        .pipe(sourcemaps.write())
        .pipe(gulp.dest('resources/css/'))
        .pipe(gulpif(config.notifyActive, notify({
            onLast: true,
            message: 'CSS Compiled'
        })));
});

gulp.task('minify-js', function () {
    gulp.src('resources/js/*.js') // path to your files
        .pipe(uglify())
        .pipe(gulp.dest('resources/js/min'))
        .pipe(gulpif(config.notifyActive, notify({
            onLast: true,
            message: 'JS Compiled'
        })));
});

gulp.task('default', ['styles', 'minify-js'], function () {
    var watcher = gulp.watch(['resources/scss/**/*.scss', 'resources/js/*.js'], ['styles', 'minify-js']);
    watcher.on('change', function (event) {
        console.log('File ' + event.path + ' was ' + event.type + ', running tasks...');
    });
});

//Watch task
gulp.task('default', function () {
    gulp.watch('resources/scss/**/*.scss', ['styles']).on('change', function (event) {
        console.log('File ' + event.path + ' was ' + event.type + ', running tasks...');
    });

    gulp.watch('resources/js/*.js', ['minify-js']).on('change', function (event) {
        console.log('File ' + event.path + ' was ' + event.type + ', running tasks...');
    });
});