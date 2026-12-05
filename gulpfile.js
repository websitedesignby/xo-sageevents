const gulp = require("gulp");
const postcss = require("gulp-postcss");
const postcssImport = require("postcss-import");
const autoprefixer = require("autoprefixer");
const cssnano = require("cssnano");
const sourcemaps = require("gulp-sourcemaps");

const paths = {
	cssEntry: "assets/css/src/main.css",
	cssSource: "assets/css/src/**/*.css",
	cssDest: "assets/css",
};

function cssDevelopment() {
	return gulp
		.src(paths.cssEntry)
		.pipe(sourcemaps.init())
		.pipe(
			postcss([
				postcssImport(),
				autoprefixer(),
			])
		)
		.pipe(sourcemaps.write("."))
		.pipe(gulp.dest(paths.cssDest));
}

function cssProduction() {
	return gulp
		.src(paths.cssEntry)
		.pipe(
			postcss([
				postcssImport(),
				autoprefixer(),
				cssnano({
					preset: "default",
				}),
			])
		)
		.pipe(gulp.dest(paths.cssDest));
}

function watchFiles() {
	gulp.watch(paths.cssSource, cssDevelopment);
}

exports.css = cssDevelopment;
exports.build = cssProduction;
exports.watch = gulp.series(cssDevelopment, watchFiles);
exports.default = exports.watch;
