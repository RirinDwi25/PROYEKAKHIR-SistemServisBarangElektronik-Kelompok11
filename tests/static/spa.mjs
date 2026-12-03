import assert from 'node:assert/strict';
import { groupOrders, workActions, listPath, dateText, columns } from '../../resources/js/spa/logic.js';
import { api, describeError } from '../../resources/js/spa/api.js';
let checks=0;
const verify=fn=>{fn();checks++;};
const statuses=['pending','received','diagnosing','awaiting_approval','approved','in_progress','completed','delivered','cancelled'];
const orders=statuses.map((status,id)=>({id,status,can_work:true}));
verify(()=>assert.equal(groupOrders(orders).length,5));
verify(()=>assert.equal(groupOrders(orders).flatMap(c=>c.orders).length,9));
for(const status of statuses) verify(()=>assert.equal(groupOrders(orders).filter(c=>c.orders.some(o=>o.status===status)).length,1));
const expected={received:['begin_diagnosis'],approved:['start'],in_progress:['progress','complete']};
for(const status of statuses) {
 verify(()=>assert.deepEqual(workActions({status,can_work:true}).map(a=>a.key),expected[status]||[]));
 verify(()=>assert.deepEqual(workActions({status,can_work:false}),[]));
}
verify(()=>assert.deepEqual(workActions({status:'received'}),[]));
verify(()=>assert.equal(workActions({status:'in_progress',can_work:true})[1].notes,true));
verify(()=>assert.equal(listPath({q:'A&B ?',status:'in_progress',page:2},25),'/service-orders?page=2&per_page=25&q=A%26B+%3F&status=in_progress'));
verify(()=>assert.equal(listPath({},10),'/service-orders?page=1&per_page=10'));
verify(()=>assert.equal(dateText(null),'—'));
verify(()=>assert.equal(dateText('not-a-date'),'—'));
globalThis.document={querySelector:()=>({content:'csrf-fixture'})};
globalThis.window={location:{origin:'http://127.0.0.1:8000'}};
globalThis.fetch=async(url,options)=>{
 assert.equal(url,'/api/v1/service-orders/2/status');assert.equal(options.method,'PATCH');assert.equal(options.credentials,'same-origin');assert.equal(options.referrer,'http://127.0.0.1:8000/');assert.equal(options.referrerPolicy,'same-origin');assert.equal(options.headers.Authorization,undefined);assert.equal(options.headers['X-CSRF-TOKEN'],'csrf-fixture');assert.deepEqual(JSON.parse(options.body),{action:'begin_diagnosis'});return new Response(JSON.stringify({data:{status:'diagnosing'}}),{status:200});};
assert.equal((await api('/service-orders/2/status',{method:'PATCH',body:{action:'begin_diagnosis'}})).data.status,'diagnosing');checks++;
for(const code of [401,403,404,419,422,429]) {
 globalThis.fetch=async()=>new Response(JSON.stringify({message:'invalid',errors:{notes:['Catatan wajib.']}}),{status:code});
 await assert.rejects(api('/service-orders'),err=>err.status===code&&describeError(err).length>5&&(code!==422||describeError(err)==='Catatan wajib.'));checks++;
}
console.log(`${checks}/${checks} SPA grouping, action affordances, filters, and mock API checks passed (not Vue or Laravel runtime).`);
