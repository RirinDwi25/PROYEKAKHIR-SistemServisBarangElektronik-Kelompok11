<script setup>
import { reactive, watch, ref } from 'vue';
import { router } from '@inertiajs/vue3';
const props=defineProps({filters:Object,labels:Object,landing:String,disabled:Boolean});
const form=reactive({q:'',status:''}), visiting=ref(false);
watch(()=>props.filters,f=>{form.q=f.q;form.status=f.status;},{immediate:true,deep:true});
function submit(){if(visiting.value||props.disabled)return; router.get(props.landing,{q:form.q,status:form.status,page:1},{preserveScroll:true,preserveState:true,onStart:()=>visiting.value=true,onFinish:()=>visiting.value=false});}
function reset(){form.q='';form.status='';submit();}
</script>
<template><form @submit.prevent="submit" class="rounded-xl border bg-white p-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_auto] items-end">
 <label class="text-sm font-medium">Pencarian<input v-model="form.q" maxlength="100" placeholder="Tiket, merek, model" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" /></label>
 <label class="text-sm font-medium">Status<select v-model="form.status" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="">Semua status</option><option v-for="(label,key) in labels" :key="key" :value="key">{{ label }}</option></select></label>
 <div class="flex gap-2"><button :disabled="disabled||visiting" class="bg-royal text-white rounded-lg px-4 py-2 text-sm disabled:opacity-50">Cari</button><button type="button" :disabled="disabled||visiting" @click="reset" class="border rounded-lg px-4 py-2 text-sm disabled:opacity-50">Reset</button></div>
</form></template>
