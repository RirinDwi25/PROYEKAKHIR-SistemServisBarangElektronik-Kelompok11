<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, watch, onUnmounted } from 'vue';
import { api, describeError } from '../spa/api.js';
import { dateText } from '../spa/logic.js';
import ApiState from '../Components/ApiState.vue';
import StatusBadge from '../Components/StatusBadge.vue';
const props=defineProps({orderId:Number,labels:Object,landing:String,webDetail:String});
const order=ref(null),timeline=ref([]),loading=ref(false),error=ref('');let seq=0;
async function load(){const ticket=++seq;loading.value=true;error.value='';order.value=null;timeline.value=[];
 try{const result=await api(`/service-orders/${props.orderId}`);if(ticket===seq){order.value=result.data;timeline.value=result.data.timeline||[];}}
 catch(e){if(ticket===seq)error.value=describeError(e);}finally{if(ticket===seq)loading.value=false;}}
watch(()=>props.orderId,load,{immediate:true});onUnmounted(()=>{seq++;});
</script>
<template><Head title="Riwayat servis"/><section class="space-y-5"><Link :href="landing" class="text-sm text-royal underline">← Kembali ke daftar servis</Link><div class="flex flex-wrap justify-between items-center gap-3"><h1 class="text-2xl font-bold">Riwayat servis</h1><button @click="load" :disabled="loading" class="border rounded-lg bg-white px-4 py-2 text-sm disabled:opacity-50">Muat ulang</button></div>
 <ApiState :loading="loading" :error="error" :empty="!order" @retry="load"><div class="grid gap-4 lg:grid-cols-[1fr_2fr]"><article class="rounded-xl border bg-white p-5 space-y-3 self-start break-words"><p class="text-sm text-royal font-semibold">{{ order.ticket_number }}</p><h2 class="text-lg font-bold">{{ order.device?.brand }} {{ order.device?.model }}</h2><StatusBadge :status="order.status" :labels="labels"/><p class="text-sm text-slate-600 whitespace-pre-wrap">{{ order.complaint }}</p><a :href="webDetail" class="inline-flex rounded-lg bg-royal text-white px-4 py-2 text-sm">Buka detail lengkap</a></article><article class="rounded-xl border bg-white p-5"><h2 class="font-semibold mb-5">Riwayat pengerjaan</h2><p v-if="!timeline.length" class="text-slate-500 text-sm">Belum ada histori status.</p><ol v-else class="border-l-2 border-slate-200 ml-2 space-y-5"><li v-for="(item,i) in timeline" :key="i" class="relative pl-5"><span class="absolute -left-2 top-1.5 h-3.5 w-3.5 rounded-full bg-royal border-2 border-white"/><StatusBadge :status="item.status" :labels="labels"/><p class="text-xs text-slate-500 mt-1">{{ dateText(item.at) }}</p><p class="text-sm mt-1 break-words whitespace-pre-wrap">{{ item.notes }}</p></li></ol></article></div></ApiState></section></template>
