import { mkdtempSync, mkdirSync, writeFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';
const root=mkdtempSync(join(tmpdir(),'servicehub-vite-test-'));
const script=fileURLToPath(new URL('../../scripts/check-vite.mjs',import.meta.url));
try {
 const dir=join(root,'public','build'); mkdirSync(join(dir,'assets'),{recursive:true});
 for(const file of ['app.css','app.js','spa.js','page.js']) writeFileSync(join(dir,'assets',file),'fixture only');
 const manifest={'resources/css/app.css':{file:'assets/app.css',isEntry:true},'resources/js/app.js':{file:'assets/app.js',isEntry:true},'resources/js/inertia.js':{file:'assets/spa.js',isEntry:true,dynamicImports:['page.vue']},'page.vue':{file:'assets/page.js'}};
 const cases=[[manifest,true],[{...manifest,'resources/js/inertia.js':undefined},false],[{...manifest,'page.vue':{file:'assets/missing.js'}},false],[{...manifest,'page.vue':{file:'assets/../../bad.js'}},false],[{...manifest,'page.vue':{file:'assets/page.js',imports:['missing']}},false],[{...manifest,'page.vue':{file:'assets/page.js',css:['assets/missing.css']}},false]];
 for(const [i,[data,expected]] of cases.entries()) {
  writeFileSync(join(dir,'manifest.json'),JSON.stringify(data));
  const result=spawnSync(process.execPath,[script],{cwd:root,encoding:'utf8'});
  if((result.status===0)!==expected) throw Error(`Vite guard case ${i+1} failed: ${result.stderr}`);
 }
 console.log(`${cases.length}/${cases.length} synthetic manifest checks passed (not a Vite production build).`);
} finally {rmSync(root,{recursive:true,force:true});}
