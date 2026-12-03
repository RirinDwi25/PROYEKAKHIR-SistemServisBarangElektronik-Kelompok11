import { readFileSync, existsSync } from 'node:fs';
import { resolve, sep } from 'node:path';
const root = resolve('public/build');
const manifest = JSON.parse(readFileSync(resolve(root,'manifest.json'),'utf8'));
for (const entry of ['resources/css/app.css','resources/js/app.js','resources/js/inertia.js']) {
    if (!manifest[entry]?.isEntry) throw new Error(`Missing Vite entry: ${entry}`);
}
function checkAsset(path) {
    if (typeof path !== 'string' || !path.startsWith('assets/') || !resolve(root,path).startsWith(root+sep) || !existsSync(resolve(root,path))) throw new Error(`Missing or unsafe build asset: ${path}`);
}
for (const chunk of Object.values(manifest)) {
    checkAsset(chunk.file);
    for (const asset of [...(chunk.css||[]),...(chunk.assets||[])]) checkAsset(asset);
    for (const dep of [...(chunk.imports||[]),...(chunk.dynamicImports||[])]) if (!manifest[dep]) throw new Error(`Missing Vite chunk: ${dep}`);
}
console.log(`Vite manifest and ${Object.keys(manifest).length} chunks verified.`);
