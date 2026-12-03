<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { useOrders } from '../spa/useOrders.js';
import { dateText } from '../spa/logic.js';
import OrderFilters from '../Components/OrderFilters.vue';
import OrderPagination from '../Components/OrderPagination.vue';
import ApiState from '../Components/ApiState.vue';
import StatusBadge from '../Components/StatusBadge.vue';
const props=defineProps({filters:Object,labels:Object,landing:String});
const {orders,meta,loading,error,load}=useOrders(props);
</script>
<template>
 <Head title="Monitoring transaksi"/>
 <section class="space-y-5"><div class="flex flex-wrap justify-between gap-3 items-end"><div><p class="text-xs tracking-widest font-bold text-royal">PEMANTAUAN SERVIS</p><h1 class="text-2xl md:text-3xl font-bold mt-2">Monitoring transaksi</h1><p class="text-slate-500 mt-1">Pantau tiket servis, teknisi, dan perkembangan perbaikan.</p></div><button :disabled="loading" @click="load" class="rounded-lg border bg-white px-4 py-2 text-sm disabled:opacity-50">Muat ulang</button></div>
 <OrderFilters v-bind="{filters,labels,landing}" :disabled="loading"/>
 <ApiState :loading="loading" :error="error" :empty="orders.length===0" @retry="load">
  <div class="overflow-x-auto rounded-xl border bg-white"><table class="w-full text-left text-sm"><thead class="bg-slate-100 text-slate-600"><tr><th class="p-3">Tiket</th><th class="p-3">Perangkat</th><th class="p-3">Teknisi</th><th class="p-3">Status</th><th class="p-3">Tanggal</th></tr></thead><tbody><tr v-for="order in orders" :key="order.id" class="border-t"><td class="p-3"><Link :href="`/spa/orders/${order.id}`" class="text-royal font-semibold underline">{{ order.ticket_number }}</Link></td><td class="p-3">{{ order.device?.brand }} {{ order.device?.model }}</td><td class="p-3">{{ order.technician || 'Belum ditugaskan' }}</td><td class="p-3"><StatusBadge :status="order.status" :labels="labels"/></td><td class="p-3 whitespace-nowrap">{{ dateText(order.created_at) }}</td></tr></tbody></table></div>
 </ApiState><OrderPagination :meta="meta" :filters="filters" :landing="landing" :busy="loading"/>
 </section>
</template>
