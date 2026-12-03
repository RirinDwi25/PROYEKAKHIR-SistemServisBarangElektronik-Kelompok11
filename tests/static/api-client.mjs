import assert from 'node:assert/strict';
import {requestJson,errorMessage,ApiError} from '../../resources/js/device-api.js';
let count=0;
globalThis.fetch=async (url,options)=>{assert.equal(url,'/api/v1/devices');assert.equal(options.credentials,'same-origin');assert.equal(options.headers['X-CSRF-TOKEN'],'csrf-example');assert.equal(options.headers.Authorization,undefined);assert.equal(options.method,'POST');assert.deepEqual(JSON.parse(options.body),{brand:'Uji'});return new Response(JSON.stringify({data:{id:1}}),{status:201});};
assert.deepEqual(await requestJson('/api/v1','/devices','csrf-example',{method:'POST',body:{brand:'Uji'}}),{data:{id:1}});count++;
for(const code of [401,403,404,419,422,429]){globalThis.fetch=async()=>new Response(JSON.stringify({message:'error',errors:{brand:['required']}}),{status:code,headers:{'Retry-After':'10'}});await assert.rejects(requestJson('/api/v1','/devices','csrf-example'),e=>e instanceof ApiError&&e.status===code&&errorMessage(e).length>10&&(code!==429||errorMessage(e).includes('10')));count++;}
globalThis.fetch=async()=>new Response(null,{status:204});assert.equal(await requestJson('/api/v1','/devices','csrf-example',{method:'DELETE'}),null);count++;
globalThis.fetch=async()=>{throw new TypeError('network');};await assert.rejects(requestJson('/api/v1','/devices','csrf-example'),e=>errorMessage(e).includes('koneksi'));count++;
globalThis.fetch=async()=>new Response('<html>bad</html>',{status:200});await assert.rejects(requestJson('/api/v1','/devices','csrf-example'),/JSON tidak valid/);count++;
// No request carrying CSRF may escape the same-origin /api/v1 prefix.
let sent=0;globalThis.fetch=async()=>{sent++;throw new Error('Unexpected network call');};
for(const [base,path] of [['https://example.test/api/v1','/devices'],['/api/v1','//example.test'],['/api/v1','/../../login'],['/api/v1','/devices#private'],['/api/v1','/..%2f/../../login'],['/api/v1','/devices%2f..%2f..%2flogin']]) {await assert.rejects(requestJson(base,path,'csrf-example'),/Path API tidak valid/);count++;}
assert.equal(sent,0);
console.log(`${count}/${count} Fetch transport and error-handling cases passed (mock HTTP, not Laravel).`);
