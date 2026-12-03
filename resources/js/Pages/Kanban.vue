<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, onUnmounted } from 'vue';
import { useOrders } from '../spa/useOrders.js';
import { groupOrders, workActions } from '../spa/logic.js';
import { api, describeError } from '../spa/api.js';
import OrderFilters from '../Components/OrderFilters.vue';
import OrderPagination from '../Components/OrderPagination.vue';
import ApiState from '../Components/ApiState.vue';
import StatusBadge from '../Components/StatusBadge.vue';
const props=defineProps({filters:Object,labels:Object,landing:String});
const {orders,meta,loading,error,load}=useOrders(props,25);
const board=computed(()=>groupOrders(orders.value));
const selected=ref(null),notes=ref(''),saving=ref(false),actionError=ref(''),success=ref('');
let alive=true; onUnmounted(()=>{alive=false;});
function choose(order,action){selected.value={id:order.id,ticket:order.ticket_number,action};notes.value='';actionError.value='';success.value='';}
async function submit(){
 if(saving.value||!selected.value)return;
 const {id,action}=selected.value;
 saving.value=true;actionError.value='';success.value='';
 try {
  await api(`/service-orders/${id}/status`,{method:'PATCH',body:{action:action.key,...(action.notes?{notes:notes.value.trim()}:{})}});
  if(!alive)return; selected.value=null;success.value='Progres pekerjaan berhasil disimpan.';await load();
 } catch(e){if(alive)actionError.value=describeError(e);}
 finally{if(alive)saving.value=false;}
}
</script>
<template>
 <Head title="Papan pekerjaan"/>
 <section class="space-y-5"><div class="flex flex-wrap justify-between items-end gap-3"><div><p class="text-xs tracking-widest font-bold text-royal">RUANG KERJA TEKNISI</p><h1 class="text-2xl md:text-3xl font-bold mt-2">Papan pekerjaan saya</h1><p class="text-slate-500 mt-1">Kelola pekerjaan yang ditugaskan dan perbarui progres perbaikan.</p></div><button @click="load" :disabled="loading||saving" class="border bg-white rounded-lg px-4 py-2 text-sm disabled:opacity-50">Muat ulang</button></div>
 <OrderFilters v-bind="{filters,labels,landing}" :disabled="loading||saving||!!selected"/>
 <p v-if="success" role="status" class="p-3 rounded-lg bg-emerald-50 text-emerald-800">{{ success }}</p>
 <form v-if="selected" @submit.prevent="submit" class="p-4 bg-white rounded-xl border border-royal space-y-3"><h2 class="font-semibold">{{ selected.action.label }} · {{ selected.ticket }}</h2><label v-if="selected.action.notes" class="block text-sm">Catatan wajib<textarea v-model="notes" required maxlength="2000" rows="3" class="block w-full rounded-lg border border-slate-300 px-3 py-2 mt-1" /></label><p v-if="actionError" role="alert" class="text-red-700 text-sm">{{ actionError }}</p><div class="flex gap-2"><button :disabled="saving||(selected.action.notes&&!notes.trim())" class="bg-royal text-white px-4 py-2 rounded-lg text-sm disabled:opacity-50">{{ saving?'Memproses…':'Konfirmasi tindakan' }}</button><button type="button" :disabled="saving" @click="selected=null" class="border px-4 py-2 rounded-lg text-sm">Batal</button></div></form>
 <ApiState :loading="loading" :error="error" :empty="orders.length===0" @retry="load"><div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5"><section v-for="column in board" :key="column.name" class="min-w-0 rounded-xl bg-slate-100 p-3 border border-slate-200"><h2 class="font-semibold text-sm mb-3">{{ column.name }} <span class="text-slate-500">({{ column.orders.length }})</span></h2><p v-if="!column.orders.length" class="text-xs text-slate-500 p-3">Kosong pada halaman ini.</p><article v-for="order in column.orders" :key="order.id" class="rounded-lg bg-white border p-3 mb-3 space-y-2 break-words"><Link :href="`/spa/orders/${order.id}`" class="font-semibold text-royal text-xs underline">{{ order.ticket_number }}</Link><p class="text-sm font-medium">{{ order.device?.brand }} {{ order.device?.model }}</p><StatusBadge :status="order.status" :labels="labels"/><p class="text-xs text-slate-600 line-clamp-3">{{ order.complaint }}</p><button v-for="action in workActions(order)" :key="action.key" :disabled="saving||!!selected" @click="choose(order,action)" class="block w-full rounded-md bg-royal text-white px-2 py-2 text-xs disabled:opacity-50">{{ action.label }}</button><a :href="`/servis/${order.id}`" class="block text-xs text-royal underline">Detail / diagnosis / estimasi</a></article></section></div></ApiState>
 <p class="text-xs text-slate-500">Jumlah kartu per kolom hanya untuk halaman yang sedang ditampilkan (maksimal 25 pekerjaan).</p><OrderPagination :meta="meta" :filters="filters" :landing="landing" :busy="loading||saving||!!selected"/>
 </section>
</template>
