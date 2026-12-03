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
<template><Head title="Pantau servis saya"/><section class="space-y-5"><div class="flex flex-wrap justify-between items-end gap-3"><div><p class="text-xs font-bold tracking-widest text-royal">PORTAL PELANGGAN</p><h1 class="text-2xl md:text-3xl font-bold mt-2">Pantau servis saya</h1><p class="mt-1 text-slate-500">Pantau perkembangan perangkat milik Anda.</p></div><button @click="load" :disabled="loading" class="border rounded-lg bg-white px-4 py-2 text-sm disabled:opacity-50">Muat ulang</button></div>
 <OrderFilters v-bind="{filters,labels,landing}" :disabled="loading"/>
 <ApiState :loading="loading" :error="error" :empty="orders.length===0" @retry="load"><div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3"><article v-for="order in orders" :key="order.id" class="bg-white border rounded-xl p-5 space-y-3 min-w-0 break-words"><div class="flex flex-wrap items-center justify-between gap-2"><span class="text-sm font-semibold text-royal">{{ order.ticket_number }}</span><StatusBadge :status="order.status" :labels="labels"/></div><h2 class="font-bold text-lg">{{ order.device?.brand }} {{ order.device?.model }}</h2><p class="text-sm text-slate-500">Pengajuan: {{ dateText(order.created_at) }}</p><Link :href="`/spa/orders/${order.id}`" class="inline-flex rounded-lg bg-royal px-4 py-2 text-sm text-white">Lihat riwayat</Link></article></div></ApiState>
 <OrderPagination :meta="meta" :filters="filters" :landing="landing" :busy="loading"/>
 </section></template>
