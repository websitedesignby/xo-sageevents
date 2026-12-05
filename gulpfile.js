const gulp = require("gulp");
const postcss = require("gulp-postcss");
const postcssImport = require("postcss-import");
const autoprefixer = require("autoprefixer");
const cssnano = require("cssnano");
const sourcemaps = require("gulp-sourcemaps");
const { Transform } = require("stream");

// gulp.dest copies the entry file's mtime onto the output, so edits to
// imported partials would not change main.css's filemtime() cache-buster
// (same fix as xo-dna/gulpfile.js).
function touch() {
	return new Transform({
		objectMode: true,
		transform(file, enc, cb) {
			file.stat.mtime = file.stat.atime = new Date();
			cb(null, file);
		},
	});
}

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
		.pipe(touch())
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
		.pipe(touch())
		.pipe(gulp.dest(paths.cssDest));
}

function watchFiles() {
	gulp.watch(paths.cssSource, cssDevelopment);
}

exports.css = cssDevelopment;
exports.build = cssProduction;
exports.watch = gulp.series(cssDevelopment, watchFiles);
exports.default = exports.watch;
