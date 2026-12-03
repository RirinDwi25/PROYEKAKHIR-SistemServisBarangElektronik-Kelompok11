"""Static integrity checks. Not a Laravel router, Blade/Vue compiler or security proof."""
from pathlib import Path
import json, re, sys, xml.etree.ElementTree as ET
root=Path(__file__).resolve().parents[2]
fail=[]
counts={}
def check(name, ok, detail=''):
    counts[name]=counts.get(name,0)+1
    if not ok: fail.append(f'{name}: {detail}')
def view(name): return root/'resources/views'/ (name.replace('.','/')+'.blade.php')
php=[p for d in ['app','routes','database','config','bootstrap','tests'] for p in (root/d).rglob('*.php')]
blade=list((root/'resources/views').rglob('*.blade.php'))
vue=list((root/'resources/js').rglob('*.vue'))
js=list((root/'resources/js').rglob('*.js'))+[root/'vite.config.js',root/'tailwind.config.js',root/'postcss.config.js']
for f in php+blade:
    s=f.read_text(encoding='utf8')
    for n in re.findall(r'(?<![\w])(?:view|extends|include|includeIf|includeWhen)\s*\(\s*[\'\"]([a-zA-Z0-9_.-]+)[\'\"]',s):
        check('literal view reference',view(n).is_file(),f'{f.relative_to(root)} -> {n}')
for f in blade:
    s=f.read_text(encoding='utf8')
    for n in re.findall(r'<x-([a-z][a-z0-9.-]*)\b',s):
        check('Blade component reference',view('components.'+n).is_file(),f'{f.relative_to(root)} -> {n}')
    check('Blade raw echo scan','{!!' not in s,str(f.relative_to(root)))
for f in js+vue:
    s=f.read_text(encoding='utf8')
    for n in re.findall(r'(?:from\s*|import\s*\(?\s*)[\'\"](\.[^\'\"]+)[\'\"]',s):
        dest=f.parent/n
        check('relative JS/Vue import',dest.is_file(),f'{f.relative_to(root)} -> {n}')
    check('frontend dangerous sink pattern',not re.search(r'\bv-html\b|\.innerHTML\s*=|\.outerHTML\s*=|insertAdjacentHTML\s*\(|\beval\s*\(',s),str(f.relative_to(root)))
# Local PSR-4 app classes (all PHP declarations in app/).
for f in (root/'app').rglob('*.php'):
    s=f.read_text(encoding='utf8')
    ns=re.search(r'namespace\s+([\w\\]+)\s*;',s)
    cls=re.search(r'\b(?:class|enum|interface|trait)\s+(\w+)\b',s)
    expected='App\\'+'\\'.join(f.relative_to(root/'app').with_suffix('').parts)
    check('PSR-4 declaration',bool(ns and cls and ns[1]+'\\'+cls[1]==expected),str(f.relative_to(root)))
# Explicit SPA page identifiers; resolver uses import.meta.glob, not a compiled bundle.
for n in ['Monitoring','Kanban','Tracking','OrderDetail']:
    check('SPA page source',(root/'resources/js/Pages'/f'{n}.vue').is_file(),n)
for f in [root/'composer.json',root/'package.json',*sorted((root/'postman').glob('*.json'))]:
    try: json.loads(f.read_text());check('JSON parse',True)
    except Exception as e: check('JSON parse',False,f'{f.name}: {e}')
for f in sorted(root.glob('phpunit*.xml')):
    try:
        xml=ET.parse(f);env={e.attrib['name']:e.attrib for e in xml.findall('.//php/env')}
        expected={'phpunit.xml':'sqlite','phpunit.mysql.xml':'mysql','phpunit.pgsql.xml':'pgsql'}[f.name]
        safe=all(env[k].get('force')=='true' for k in ['APP_ENV','DB_CONNECTION','DB_DATABASE','DB_HOST','DB_URL','DB_USERNAME','DB_SCHEMA'])
        safe=safe and env['APP_ENV']['value']=='testing' and env['DB_CONNECTION']['value']==expected and env['DB_HOST']['value']=='127.0.0.1' and env['DB_URL']['value']=='' and env['DB_DATABASE']['value']==(':memory:' if expected=='sqlite' else 'servicehub_test') and env['DB_USERNAME']['value']=='servicehub_test' and env['DB_SCHEMA']['value']=='public'
        check('PHPUnit XML parse + isolation settings',safe,f.name)
    except Exception as e: check('PHPUnit XML parse + isolation settings',False,f'{f.name}: {e}')
post=json.loads((root/'postman/ServiceHub.postman_collection.json').read_text())
def requests(items):
    for item in items:
        if 'request' in item: yield item
        yield from requests(item.get('item',[]))
req=list(requests(post['item']))
check('Postman collection count',len(req)==32,str(len(req)))
env=json.loads((root/'postman/ServiceHub.postman_environment.json').read_text())
for v in env['values']:
    if re.search(r'password|token',v['key'],re.I): check('Postman credential template',v.get('value','')=='',v['key'])
for name in ['.env','vendor','node_modules','public/hot','bootstrap/cache/config.php','public/build']:
    check('no local/generated file',not(root/name).exists(),name)
print(f'Source inventory: {len(php)} PHP under audited directories; {len(blade)} Blade; {len(vue)} Vue; {len(js)} app/config JS.')
for k,n in counts.items(): print(f'{k}: {n} checks')
print(f'Total: {sum(counts.values())-len(fail)}/{sum(counts.values())} passed.')
for f in fail:print('FAIL',f)
print('Dynamic routes/views, compiled templates, database queries and runtime authorization NOT RUN by this scanner.')
sys.exit(bool(fail))
