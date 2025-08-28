const gulp = require("gulp");
const sass = require("gulp-sass")(require("sass"));
const postcss = require("gulp-postcss");
const autoprefixer = require("autoprefixer");
const cssnano = require("cssnano");
const terser = require("gulp-terser");
const concat = require("gulp-concat");
const imagemin = require("gulp-imagemin");
const sourcemaps = require("gulp-sourcemaps");
// const browserSync = require("browser-sync").create();

// Paths
const paths = {
  styles: {
    src: "src/scss/**/*.scss",
    dest: "dist/css",
  },
  scripts: {
    src: "src/js/**/*.js",
    dest: "dist/js",
  },
  images: {
    src: "src/images/**/*",
    dest: "dist/images",
  },
  fonts: {
    src: "src/fonts/**/*",
    dest: "dist/fonts",
  },
};

// Compile SASS
function styles() {
  return gulp
    .src(paths.styles.src)
    .pipe(sourcemaps.init())
    .pipe(sass().on("error", sass.logError))
    .pipe(postcss([autoprefixer(), cssnano()]))
    .pipe(sourcemaps.write("."))
    .pipe(gulp.dest(paths.styles.dest));
  // .pipe(browserSync.stream());
}

// Process JavaScript
function scripts() {
  return gulp
    .src(paths.scripts.src)
    .pipe(sourcemaps.init())
    .pipe(concat("main.js"))
    .pipe(terser())
    .pipe(sourcemaps.write("."))
    .pipe(gulp.dest(paths.scripts.dest));
  // .pipe(browserSync.stream());
}

// Optimize Images
function images() {
  return gulp
    .src(paths.images.src)
    .pipe(imagemin())
    .pipe(gulp.dest(paths.images.dest));
}

// Copy Fonts
function fonts() {
  return gulp.src(paths.fonts.src).pipe(gulp.dest(paths.fonts.dest));
}

// Watch for changes
function watchFiles() {
  // browserSync.init({
  //   server: {
  //     baseDir: "./",
  //   },
  // });
  gulp.watch(paths.styles.src, styles);
  gulp.watch(paths.scripts.src, scripts);
  gulp.watch(paths.images.src, images);
  gulp.watch(paths.fonts.src, fonts);
  // gulp.watch("*.html").on("change", browserSync.reload);
}

// Default Task
exports.default = gulp.series(
  gulp.parallel(styles, scripts, images, fonts),
  watchFiles
);
