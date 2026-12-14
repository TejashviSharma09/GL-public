import fs from 'node:fs/promises';
import { minify } from 'terser';
import { transform } from 'lightningcss';

const jsFiles = [
    'js/home-figma-test.js',
    'js/datetimepicker/jquery.datetimepicker.full.js',
    'js/blocks.js'
];

const cssFiles = [
    'css/home-figma-test.css',
    'css/datetimepicker/jquery.datetimepicker.css',
    'css/grandlane-refresh-core.css',
    'css/styles.css'
];

async function save(file, input, output) {
    await fs.writeFile(file, output);

    const before = input.length;
    const after = Buffer.byteLength(output);
    const savings = ((1 - after / before) * 100).toFixed(1);

    console.log(
        `${file}: ${before} → ${after} bytes (${savings}% saved)`
    );
}

for (const file of jsFiles) {
    const input = await fs.readFile(file);

    const result = await minify(input.toString(), {
        compress: true,
        mangle: { toplevel: false },
        toplevel: false,
        keep_fnames: true,
        format: { comments: 'some' }
    });

    await save(
        file.replace(/\.js$/, '.min.js'),
        input,
        result.code
    );
}

for (const file of cssFiles) {
    const input = await fs.readFile(file);

    const result = transform({
        filename: file,
        code: input,
        minify: true
    });

    await save(
        file.replace(/\.css$/, '.min.css'),
        input,
        result.code
    );
}
